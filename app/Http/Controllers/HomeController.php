<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        [$featuredProducts, $bestSellerProducts, $newArrivalProducts, $banners] = $this->homepageData();

        $categories = collect([
            ['name' => 'Heels', 'slug' => 'heels', 'description' => 'Elevated silhouettes for polished days and special nights.'],
            ['name' => 'Sandals', 'slug' => 'sandals', 'description' => 'Easy, refined pairs for effortless weekend styling.'],
            ['name' => 'Flats', 'slug' => 'flats', 'description' => 'Soft everyday comfort with a feminine finish.'],
            ['name' => 'Wedges', 'slug' => 'wedges', 'description' => 'Stable height with graceful proportions.'],
            ['name' => 'Sneakers', 'slug' => 'sneakers', 'description' => 'Clean casual footwear for active routines.'],
            ['name' => 'Slip On', 'slug' => 'slip-on', 'description' => 'Quick-to-wear pairs for modern daily movement.'],
        ]);

        return view('home', compact(
            'featuredProducts',
            'bestSellerProducts',
            'newArrivalProducts',
            'banners',
            'categories',
        ));
    }

    /**
     * @return array{0: Collection<int, Product>, 1: Collection<int, Product>, 2: Collection<int, Product>, 3: Collection<int, Banner>}
     */
    private function homepageData(): array
    {
        try {
            $baseProductQuery = Product::query()
                ->with('category')
                ->when(auth()->user(), function (Builder $query, $user): void {
                    $query->withExists([
                        'wishlists as is_wishlisted' => fn (Builder $query) => $query->where('user_id', $user->id),
                    ]);
                })
                ->where('is_active', true)
                ->latest();

            return [
                (clone $baseProductQuery)->where('is_featured', true)->take(4)->get(),
                (clone $baseProductQuery)->where('is_best_seller', true)->take(4)->get(),
                (clone $baseProductQuery)->where('is_new_arrival', true)->take(4)->get(),
                Banner::query()->where('is_active', true)->latest()->take(2)->get(),
            ];
        } catch (QueryException) {
            return [collect(), collect(), collect(), collect()];
        }
    }
}
