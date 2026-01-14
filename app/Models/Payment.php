<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'visitor_id',
        'quotation_id',
        'payment_date',
        'payment_mode',
        'amount',
        'utr_no',
        'clearance_date',
        'comments',
    ];


    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }
    
    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }
}
