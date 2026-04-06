<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['gtin','company_id','category_id','name','description','name_fr','description_fr','brand','country_of_origin','gross_weight','net_weight','weight_unit','is_hidden','image_url'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public $incrementing = false;
    protected $casts = ['is_hidden'=>'boolean'];
    protected $keyType = 'string';
    protected $primaryKey = 'gtin';
}
