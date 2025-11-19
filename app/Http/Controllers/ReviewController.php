<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Simpan ulasan dari customer.
     */
    public function store(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        $data = $request->validate([
            'nama_customer' => ['required', 'string', 'max:100'],
            'rating'        => ['required', 'integer', 'min:1', 'max:5'],
            'komentar'      => ['required', 'string'],
        ]);

        $data['product_id']  = $product->id;
        $data['is_approved'] = true;

        Review::create($data);

        return redirect()
            ->back()
            ->with('success', 'Terima kasih, ulasan kamu sudah terkirim.');
    }
}
