<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDemoDetailsTable extends Migration
{
    public function up()
    {
        Schema::create('demo_details', function (Blueprint $table) {
            $table->id(); // Primary key for demo_details table
          
            $table->string('dealer_name');
            $table->string('place_of_demo');
            $table->string('district');
            $table->string('product');
            $table->text('attendees')->nullable();
            $table->text('requirement')->nullable();
            $table->string('category')->nullable();
            $table->string('status')->nullable();
            $table->date('demo_given_at');
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('visitor_id')->references('id')->on('visitors')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('demo_details');
    }
}
