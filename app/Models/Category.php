<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Category extends Model
{
        use Searchable;
    protected $fillable = [
        'category_name',
        'user_id',
    ];


    public function products(){

        return $this->hasMany(Product::class);
    }

     public function toSearchableArray()
   {
       return [
           'category_name' => $this->category_name,
       ];
   }
}
