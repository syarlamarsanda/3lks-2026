<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $category= Category::with(['products'])->get();
        $total = Category::count();
        return view('categories',compact('category','total'));
    }

    public function create()
    {
        $category = Category::with(['products'])->get();
        $total = Category::count();
        return view('categories', compact('category','total'));
    }
    
    public function store(Request $request)
    {
        $category = $request->validate(['name'=>'required|string|unique:categories']);
        
        $category = Category::create(['name'=>$request->name]);
        return redirect('/categories')->with('success','category berhasil ditambah');
    }
    public function edit(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        return view('categories-edit',compact('category'));
    }
    public function update(Request $request, $id)
    {
        $category = $request->validate(['name'=>'required'. $id]);

        $category = Category::findForFail($id);
        $category = Category::update(['name'=>$request->name]);
        return redirect('/categories')->with('success','category berhasil diubah');
    }
    public function destroy(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        if($category->product()->count > 0)
            {
                return back()->withErrors('gabisa delete karna masih ada produknya');
            }

        $category->delete();
        return back()->with('category berhasil dihapus');
    }


}
