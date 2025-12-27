<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 0); // Harga
            $table->string('image')->nullable(); // URL Gambar
            
            // Kategori Utama: apparel, bag, footwear
            $table->enum('category', ['apparel', 'bag', 'footwear']); 
            
            // Jenis Manufaktur: sublime, dtf, bordir, waistbag, dll
            $table->string('manufacture_type'); 
            
            // Jenis Order: PO atau Ready
            $table->enum('order_type', ['pre_order', 'ready_stock']); 
            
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
        Schema::dropIfExists('products');
    }
}
