<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $product = Product::with(['company','category','review'])->get();
        return view('',compact('product'));
    }
    public function create()
    {
        $product = Product::with(['company','review','category'])->get();
        return view('',compact('product'));
    }
    public function store(Request $request)
    {
        $validate = $request->validate([
            'gtin'=>'required|digits_between:13,14',
            'company_id'=>'required|exists:companies,id',
            'category_id'=>'required|exists:categories, id',
            'name'=>'required|string',
            'description'=>'required|max:200',
            'name_fr'=>'required|string',
            'description_fr'=>'required|max:200',
            'brand'=>'required',
            'country_of_origin'=>'required',
            'gross_weight'=>'required|numeric',
            'net_weight'=>'required|numeric',
            'weight_unit'=>'required|string',
            'image_url'=>'nullable|image',
        ]);
        $path = null;
        if($request->hasFile('image_url'))
            {
                $path = $request->file('image_url')->store('image_url','public');
            }
        
        $product = Product::create([
            'gtin'=>$request->gtin,
            'company_id'=>$request->company_id,
            'category_id'=>$request->category_id,
            'name'=>$request->name,
            'description'=>$request->description,
            'name_fr'=>$request->name_fr,
            'description_fr'=>$request->description_fr,
            'brand'=>$request->brand,
            'country_of_origin'=>$request->country_of_origin,
            'gross_weight'=>$request->gross_weight,
            'net_weight'=>$request->net_weight,
            'weight_unit'=>$request->weight_unit,
            'image_url'=>$path,
        ]);
        return redirect()->with('product berhasil ditambah');
    }

    public function edit($gtin)
    {
        $product = Product::where('gtin',$gtin)->firstOrFail();
        return view('',compact('product'));
    }

    public function update(Request $request, $gtin)
    {
        $product = Product::where('gtin',$gtin);
        $validate = $request->validate([
            'gtin'=>'required|digits_between:13,14',
            'company_id'=>'required|exists:companies,id',
            'category_id'=>'required|exists:categories, id',
            'name'=>'required|string',
            'description'=>'required|max:200',
            'name_fr'=>'required|string',
            'description_fr'=>'required|max:200',
            'brand'=>'required',
            'country_of_origin'=>'required',
            'gross_weight'=>'required|numeric',
            'net_weight'=>'required|numeric',
            'weight_unit'=>'required|string',
            'image_url'=>'nullable|image',
        ]);

        $path = $product->image_url;
        if($request->hasFile('image_url'))
            {
                $path = Storage::put('image_url', $request->store('image_url','public'));
            }
        
        $product->update([
            'gtin'=>$request->gtin,
            'company_id'=>$request->company_id,
            'category_id'=>$request->category_id,
            'name'=>$request->name,
            'description'=>$request->description,
            'name_fr'=>$request->name_fr,
            'description_fr'=>$request->description_fr,
            'brand'=>$request->brand,
            'country_of_origin'=>$request->country_of_origin,
            'gross_weight'=>$request->gross_weight,
            'net_weight'=>$request->net_weight,
            'weight_unit'=>$request->weight_unit,
            'image_url'=>$path,
        ]);
        return redirect()->with('product berhasil diubah');

    }
    public function show()
    {
        $product = Product::with(['company','category','review'])->get();
        return view('',compact('product'));
    }
    public function saklar(Request $request, $gtin)
    {
        $product = Product::where('gtin',$gtin)->firstOrFail();
        $product->is_hidden = !$product->is_hidden;
        $product->save();

        $status = $product->is_hidden ? 'disembunyikan':'tidak disembunyikan';
        return back();
    }
    public function destroy(Request $request, $gtin)
    {
        $product = Product::where('gtin',$gtin);
        
        if(!$product->is_hidden)
            {
                return back()->with('sembunyikan dulu baru dihapus');
            }
        
        $product->delete();
        return back()->with('product berhasil dihapus');
        
    }



}
