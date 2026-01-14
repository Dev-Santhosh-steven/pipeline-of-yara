<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class ExistingVisitor extends Model
{
    use HasFactory;

    // Define the table name if it doesn't match the plural of the model name
    protected $table = 'existing_visitors';

    // Specify which fields are mass assignable
    protected $fillable = [
        'customer_name', 'date', 'address', 'district', 'email', 'contact_no',
        'website_address', 'products', 'brands', 'visiting_card',
    ];
}

