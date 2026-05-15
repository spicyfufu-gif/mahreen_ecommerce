<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $request->merge([
            'size' => array_filter((array) $request->query('size', [])),
            'color' => array_filter((array) $request->query('color', [])),
        ]);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:120'],
            'size' => ['nullable', 'array'],
            'size.*' => ['string', 'max:40'],
            'color' => ['nullable', 'array'],
            'color.*' => ['string', 'max:80'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', Rule::in(['newest', 'price_low', 'price_high', 'best_seller'])],
            'collection' => ['nullable', Rule::in(['new-arrival', 'best-seller', 'sale'])],
        ]);

        $filters['size'] = array_values(array_filter($filters['size'] ?? []));
        $filters['color'] = array_values(array_filter($filters['color'] ?? []));
        $filters['sort'] = $filters['sort'] ?? 'newest';

        $products = Product::query()
            ->with(['category', 'variants'])
            ->withSum('orderItems as sold_quantity', 'quantity')
            ->when($request->user(), function (Builder $query) use ($request): void {
                $query->withExists([
                    'wishlists as is_wishlisted' => fn (Builder $query) => $query->where('user_id', $request->user()->id),
                ]);
            })
            ->where('is_active', true)
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where('name', 'like', '%'.$search.'%');
            })
            ->when($filters['category'] ?? null, function (Builder $query, string $category): void {
                $query->whereHas('category', function (Builder $query) use ($category): void {
                    $query->where('slug', $category)->where('is_active', true);
                });
            })
            ->when($filters['size'], function (Builder $query, array $sizes): void {
                $query->whereHas('variants', function (Builder $query) use ($sizes): void {
                    $query->whereIn('size', $sizes);
                });
            })
            ->when($filters['color'], function (Builder $query, array $colors): void {
                $query->whereHas('variants', function (Builder $query) use ($colors): void {
                    $query->whereIn('color', $colors);
                });
            })
            ->when(isset($filters['min_price']), function (Builder $query) use ($filters): void {
                $query->where(function (Builder $query) use ($filters): void {
                    $query
                        ->where(fn (Builder $query) => $query
                            ->whereNotNull('discount_price')
                            ->where('discount_price', '>=', $filters['min_price']))
                        ->orWhere(fn (Builder $query) => $query
                            ->whereNull('discount_price')
                            ->where('price', '>=', $filters['min_price']));
                });
            })
            ->when(isset($filters['max_price']), function (Builder $query) use ($filters): void {
                $query->where(function (Builder $query) use ($filters): void {
                    $query
                        ->where(fn (Builder $query) => $query
                            ->whereNotNull('discount_price')
                            ->where('discount_price', '<=', $filters['max_price']))
                        ->orWhere(fn (Builder $query) => $query
                            ->whereNull('discount_price')
                            ->where('price', '<=', $filters['max_price']));
                });
            })
            ->when($filters['collection'] ?? null, function (Builder $query, string $collection): void {
                match ($collection) {
                    'new-arrival' => $query->where('is_new_arrival', true),
                    'best-seller' => $query->where('is_best_seller', true),
                    'sale' => $query->whereNotNull('discount_price'),
                };
            })
            ->when($filters['sort'] === 'price_low', function (Builder $query): void {
                $query->orderByRaw('COALESCE(discount_price, price) asc')->orderByDesc('created_at');
            })
            ->when($filters['sort'] === 'price_high', function (Builder $query): void {
                $query->orderByRaw('COALESCE(discount_price, price) desc')->orderByDesc('created_at');
            })
            ->when($filters['sort'] === 'best_seller', function (Builder $query): void {
                $query->orderByDesc('is_best_seller')->orderByDesc('sold_quantity')->orderByDesc('created_at');
            })
            ->when($filters['sort'] === 'newest', function (Builder $query): void {
                $query->latest();
            })
            ->paginate(12)
            ->withQueryString();

        $categories = Cache::remember('shop.active_categories', now()->addHour(), fn () => Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['name', 'slug'])
            ->map(fn (Category $category): array => [
                'name' => $category->name,
                'slug' => $category->slug,
            ])
            ->all());

        $sizes = Cache::remember('shop.active_sizes', now()->addHour(), fn () => ProductVariant::query()
            ->whereHas('product', fn (Builder $query) => $query->where('is_active', true))
            ->select('size')
            ->distinct()
            ->orderBy('size')
            ->pluck('size')
            ->all());

        $colors = Cache::remember('shop.active_colors', now()->addHour(), fn () => ProductVariant::query()
            ->whereHas('product', fn (Builder $query) => $query->where('is_active', true))
            ->select('color')
            ->distinct()
            ->orderBy('color')
            ->pluck('color')
            ->all());

        return view('shop.index', compact('products', 'categories', 'sizes', 'colors', 'filters'));
    }

    public function show(Request $request, string $slug): View
    {
        $product = Product::query()
            ->with([
                'category',
                'variants' => fn ($query) => $query->orderBy('size')->orderBy('color'),
                'reviews' => fn ($query) => $query->where('is_visible', true)->with('user')->latest(),
            ])
            ->when($request->user(), function (Builder $query) use ($request): void {
                $query->withExists([
                    'wishlists as is_wishlisted' => fn (Builder $query) => $query->where('user_id', $request->user()->id),
                ]);
            })
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::query()
            ->with('category')
            ->when($request->user(), function (Builder $query) use ($request): void {
                $query->withExists([
                    'wishlists as is_wishlisted' => fn (Builder $query) => $query->where('user_id', $request->user()->id),
                ]);
            })
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->latest()
            ->take(4)
            ->get();

        $variantOptions = $product->variants
            ->map(fn (ProductVariant $variant): array => [
                'id' => $variant->id,
                'size' => $variant->size,
                'color' => $variant->color,
                'stock' => $variant->stock,
            ])
            ->values();

        $sizes = $product->variants->pluck('size')->unique()->values();
        $colors = $product->variants->pluck('color')->unique()->values();

        return view('products.show', compact('product', 'relatedProducts', 'variantOptions', 'sizes', 'colors'));
    }
}
