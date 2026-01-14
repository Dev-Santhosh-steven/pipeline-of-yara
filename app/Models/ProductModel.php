<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'model_name','price'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
