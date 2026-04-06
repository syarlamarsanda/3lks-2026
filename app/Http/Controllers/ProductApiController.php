<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function ApiIndex(Request $request)
    {
        $query = Product::where('is_hidden',false)->whereHas('company', function($q)
        {
            $q->where('is_active',true);
        })->with(['company.owner','company.contact','category']);

        if($search = $request->query('query'))
            {
                $query->where(function($q)use($search)
                {
                    $q->where('name','like',"%$search%")->orWhere('description','like',"%$search%")->orWhere('name_fr','like',"%$search%")->orWhere('description_fr','like',"%$search%")->orwhere('gtin', $search);
                });
            }
        $product = $query->pagination(10);
        return response()->json(
            [
                'data'=> $product->getCollection()->map(function($q)
                {
                    return[
                        'product' => [
                            'name'=>[
                                'en'=>$q->name,
                                'fr'=>$q->name_fr,
                            ],
                            'description'=>[
                                'en'=>$q->description,
                                'fr'=>$q->description_fr,
                            ],
                            'gtin'=>$q->gtin,
                            'brand'=>$q->brand,
                            'category'=>$q->category->name,
                            'weight'=>[
                                'gross'=>$q->gross_weight,
                                'net'=>$q->net_weight,
                                'unit'=>$q->weight_unit,
                            ]
                        ],
                        'company'=> [
                            'company_name'=>$q->company->name,
                            'company_address'=>$q->company->address,
                            'company_telephone'=>$q->company->telephone,
                            'company_email'=>$q->company->email,
                            'owner'=>[
                                'name'=>$q->company->owner->name,
                                'mobileNumber'=>$q->company->owner->mobile_number,
                                'email'=>$q->company->owner->email,
                            ],
                            'contact'=>[
                                'name'=>$q->company->contact->name,
                                'mobileNumber'=>$q->company->contact->mobile_number,
                                'email'=>$q->company->contact->email]
                        ],
                    ];
                   
                }),

                 'pagination'=> [
                        'current_page'=>$product->currentPage(),
                        'total_page'=>$product->totalPage(),
                        'per_page'=>$product->perPage(),
                        'next_page_url'=>$product->nextPageUrl(),
                        'prev_page_url'=>$product->previousPageUrl(),
                    ]
            ]);
    }

    public function gtin(Request $request, $gtin)
    {
        $q = Product::with(['company.owner','company.contact','category'])->where('gtin',$gtin)->where('is_hidden',false)->orWhere('company', function($p)
        {$p->where('is_active',true);})->firstOrFail();

        if(!$q)
            {
                return response()->json(['not found']);
            }

        return response()->json([
            'product' => [
                            'name'=>[
                                'en'=>$q->name,
                                'fr'=>$q->name_fr,
                            ],
                            'description'=>[
                                'en'=>$q->description,
                                'fr'=>$q->description_fr,
                            ],
                            'gtin'=>$q->gtin,
                            'brand'=>$q->brand,
                            'category'=>$q->category->name,
                            'weight'=>[
                                'gross'=>$q->gross_weight,
                                'net'=>$q->net_weight,
                                'unit'=>$q->weight_unit,
                            ]
                        ],
                        'company'=> [
                            'company_name'=>$q->company->name,
                            'company_address'=>$q->company->address,
                            'company_telephone'=>$q->company->telephone,
                            'company_email'=>$q->company->email,
                            'owner'=>[
                                'name'=>$q->company->owner->name,
                                'mobileNumber'=>$q->company->owner->mobile_number,
                                'email'=>$q->company->owner->email,
                            ],
                            'contact'=>[
                                'name'=>$q->company->contact->name,
                                'mobileNumber'=>$q->company->contact->mobile_number,
                                'email'=>$q->company->contact->email]
                        ]
        ]);

    
    }
}
