<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id(); // Auto-increment primary key
            $table->string('serial_no')->nullable();

            $table->unsignedBigInteger('visitor_id')->nullable(); // Foreign key column for the visitors table
            
            // Customer Details
            $table->string('customer_name');
            $table->text('address')->nullable();
            $table->date('date')->nullable();
            $table->string('district')->nullable();

            // Product Details
            $table->integer('sno')->nullable();
            $table->string('product');
            $table->string('model_type')->nullable();
            $table->string('ram')->nullable();
            $table->string('rom')->nullable();
            $table->text('other_details')->nullable();
            $table->integer('qty')->nullable();
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->decimal('price_incl_gst', 10, 2)->nullable();
            $table->decimal('total', 10, 2)->nullable();

            // Terms and Conditions
            $table->string('tax')->nullable();
            $table->string('validity')->nullable();
            $table->string('order')->nullable();
            $table->string('warranty')->nullable();
            $table->string('freight')->nullable();
            $table->string('payment')->nullable();
            $table->string('delivery')->nullable();
            $table->string('installation')->nullable();
            $table->string('training')->nullable();

            // ASM Details
            $table->string('asm_name')->nullable();
            $table->string('asm_phone_no')->nullable();

            $table->timestamps(); // Created_at & Updated_at
        });
    }

    public function down() {
        Schema::dropIfExists('quotations');
    }
};
