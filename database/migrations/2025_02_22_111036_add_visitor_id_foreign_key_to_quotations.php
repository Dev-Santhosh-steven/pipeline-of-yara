<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVisitorIdForeignKeyToQuotations extends Migration
{
    public function up()
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->foreign('visitor_id')->references('id')->on('visitors')->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->dropForeign(['visitor_id']);
        });
    }
    
    
}
