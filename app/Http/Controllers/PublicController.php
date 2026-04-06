<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function show($gtin)
    {
        $product = Product::with(['review','company','category'])->where('gtin',$gtin)->where('is_hidden',false)->whereHas('company', function($q){$q->where('is_active',true);})->firstOrFail();

        $avg_rating = $product->reviews->avg('rating') ?? 0;

        $total_review= $product->review->count();

        return view('',compact('product','avg_rating','total_review'));

    }
}
