<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DemoDetail;
use App\Models\Quotation;

class DemoDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'visitor_id',
        'customer_name',
        'demo_given_at',
        'dealer_name',
        'place_of_demo',
        'district',
        'product',
        'attendees',
        'requirement',
        'category',
        'status',
        'remarks'
    ];


    public function visitor()
    {
        return $this->belongsTo(Visitor::class, 'visitor_id', 'id'); 
    }


    public function quotation()
    {
        return $this->hasOne(Quotation::class, 'visitor_id');
    }
    
}

