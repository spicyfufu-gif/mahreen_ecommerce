<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function toggle(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = Product::query()
            ->whereKey($validated['product_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $wishlist = $request->user()
            ->wishlists()
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();

            return back()->with('status', 'Produk dihapus dari wishlist.');
        }

        $request->user()->wishlists()->firstOrCreate([
            'product_id' => $product->id,
        ]);

        return back()->with('status', 'Produk berhasil ditambahkan ke wishlist.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $wishlist = Wishlist::query()
            ->where('user_id', $request->user()->id)
            ->whereKey($id)
            ->firstOrFail();

        $wishlist->delete();

        return back()->with('status', 'Produk dihapus dari wishlist.');
    }
}
