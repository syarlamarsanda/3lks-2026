<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = ['name','address','telephone','email','is_active'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function oweners()
    {
        return $this->hasMany(Owner::class);
    }
    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
}
