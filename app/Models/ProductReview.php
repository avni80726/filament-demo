<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Shop\Product;
use App\Models\Shop\Customer;

class ProductReview extends Model
{
     use HasFactory;

    protected $fillable = ['product_id', 'customer_id', 'rating', 'review'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

   
}
