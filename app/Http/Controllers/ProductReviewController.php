<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductReviewRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;

class ProductReviewController extends Controller
{
    public function store(StoreProductReviewRequest $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $request->user()->reviews()->updateOrCreate(
            ['product_id' => $product->id],
            [
                ...$request->validated(),
                'is_visible' => true,
            ],
        );

        return back()->with('status', 'Review produk berhasil disimpan.');
    }
}
