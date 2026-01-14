<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationProduct extends Model
{
    use HasFactory;

    protected $table = 'quotation_products';


    protected $fillable = [
        'quotation_id','quotation_serial_no', 'sno', 'product_name', 'model_type', 'ram', 'rom', 'other_details', 'qty', 'unit_price', 
        'total_price', 'gst_value', 'unit_price_gst_value', 'total_price_incl_gst', 'all_products_total_price'
    ];


    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_serial_no', 'serial_no');
    }
    
}
