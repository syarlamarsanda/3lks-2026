<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = ['user_id','product_gtin','rating','comment'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Review::class);
    }
}
