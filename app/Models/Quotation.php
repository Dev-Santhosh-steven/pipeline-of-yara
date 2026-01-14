<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

    protected $table = 'quotations';

    protected $fillable = [
        'visitor_id',
        'serial_no',
        'customer_name',
        'address',
        'date',
        'district',
        'all_products_total_price',
        'is_removed',  
        'status',
        'warranty',
        'freight',
        'payment',
        'delivery',
        'installation',
        'training',
        'asm_name',
        'asm_phone_no',
    ];

    public function products()
    {
        return $this->hasMany(QuotationProduct::class, 'quotation_serial_no', 'serial_no');
    }

    public function visitor()
    {
        return $this->belongsTo(Visitor::class, 'visitor_id', 'id');
    }
}
