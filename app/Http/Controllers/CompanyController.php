<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $company = Company::with(['owner','contact','product'])->get();
        return view('companies',compact('company'));
    }

    public function create()
    {
        $company = Company::with(['owner','contact','category','product'])->get();
        return view('company-create',compact('company'));
    }

    public function store(Request $request)
    {
        $company = $request->validate(['name'=>'required|string','address'=>'required','telephone'=>'required','email'=>'required|email','name_owner'=>'required','email_owner'=>'required','mobile_owner'=>'required','name_contact'=>'required','email_contact'=>'required','mobile_contact'=>'required']);

        $company = Company::create($request->only(['name'=>$request->name,'address'=>$request->address,'telephone'=>$request->telephone,'email'=>$request->email]));
        $company->owner()->create(['name'=>$request->name,'email'=>$request->email,'mobile_number'=>$request->mobile_number]);
        $company->contact()->create(['name'=>$request->name,'email'=>$request->email,'mobile_number'=>$request->mobile_number]);

        return redirect('/company')->with('company berhasil ditambah');
    }

    public function edit($id)
    {
        $company = Company::findOrFail($id);
        return view('',compact('companies'));
    }

    public function update(Request $request, Company $company,$id)
    {
        
        $validate = $request->validate(['name'=>'required|string','address'=>'required','telephone'=>'required','email'=>'required|email','name_owner'=>'required','email_owner'=>'required','mobile_owner'=>'required','name_contact'=>'required','email_contact'=>'required','mobile_contact'=>'required']);
        $company = Company::findOrFail($id);
        $company->update(['name'=>$request->name,'address'=>$request->address,'telephone'=>$request->telephone,'email'=>$request->email]);
        $company->owner()->update(
            [
                'name'=>$request->owner_name,
                'email'=>$request->owner_email,
                'mobile_number'=>$request->owner_mobile]);
        $company->contact()->update(
            [
                'name'=>$request->contact_name,
                'email'=>$request->contact_email,
                'mobile_number'=>$request->contact_mobile]);

        return redirect()->with('company berhasil di');

    }

    public function show()
    {
        $company = Company::with(['contact','owner','category','product']);
        return view('companies-detail',compact('company'));
    }

    public function saklar(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        $company->is_active = !$company->is_active;
        $company->save();

        $status = $company->is_active ? 'diaktifkan':'dinonaktifkan';
        return back();
    }
}
