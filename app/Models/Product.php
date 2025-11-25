<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Product extends Model
{

    use Searchable;
protected $fillable = [
        'product_name',
        'description',
        'price',
        'stock_quantity',
        'category_id',
        'user_id',
    ];
// * defining relationship with category

   public function category(){
       return $this->belongsTo(Category::class);
   }

//* making an stock status function


   public function stockStatus(){
     if($this->stock_quantity<=5){
        return "low quantity";
     }
     elseif($this->stock_quantity>20){
        return "medium quantity";
     }else{
        return "high quantity";
     }
   }

   /**
    * Get the indexable data array for the model.
    */
   public function toSearchableArray()
   {
       return [
           'product_name' => $this->product_name,
           'description' => $this->description,
       ];
   }

}
