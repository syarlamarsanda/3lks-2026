<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
    {
        $review = Review::with(['product','user']);
        return view('',compact('review'));
    }
    public function create()
    {
        $review = Review::with(['product','user']);
        return view('',compact('review'));
    }
    public function store(Request $request)
    {
        $validate = $request->validate(['product_gtin'=>'required|exists:gtin, product','comment'=>'required','rating'=>'required|integer|min:1|max:5']);

        $review = Review::create(['product_gtin'=>$request->product_gtin,'user'=>Auth::id(),'rating'=>$request->rating,'comment'=>$request->comment]);
        return redirect()->with('Terimakasih ulasannya');
    }
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();
        return back()->with('ulasan berhasil dihapus');
    }
}
