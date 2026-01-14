<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExistingVisitorsTable extends Migration
{

    public function up()
    {
        Schema::create('existing_visitors', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->date('date');
            $table->text('address');
            $table->string('district');
            $table->string('email');
            $table->string('contact_no');
            $table->string('website_address')->nullable();
            $table->text('products')->nullable();
            $table->text('brands')->nullable();
            $table->string('visiting_card')->nullable();
            $table->timestamps();
        });
    }
    
    

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('existing_visitors');  // Drops the table if it exists
    }
}
