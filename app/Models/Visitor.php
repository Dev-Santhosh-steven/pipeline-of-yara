<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $table = 'visitors';

    protected $fillable = [
        'customer_name',
        'date',
        'address',
        'district',
        'email',
        'contact_no',
        'requirement_of_demo',
        'website_address',
        'products',
        'brands',
        'visiting_card',
    ];

    public function demoDetail()
    {
        return $this->hasOne(DemoDetail::class, 'visitor_id', 'id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function quotations()
    {
        return $this->hasMany(Quotation::class, 'visitor_id');
    }

    public function latestQuotation()
    {
        return $this->hasOne(Quotation::class, 'visitor_id')->latestOfMany();
    }

}
