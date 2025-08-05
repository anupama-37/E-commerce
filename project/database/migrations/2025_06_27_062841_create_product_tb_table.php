<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_tb', function (Blueprint $table) {
            $table->id();
            $table->string('sid');
            $table->string('productname');
            $table->integer('price');
            $table->string('description');
            $table->integer('category');
            $table->integer('nos');
            $table->string('cover');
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
        Schema::dropIfExists('product_tb');
    }
};
