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
            $table->id(); // bigint unsigned / PRIMARY KEY
            $table->timestamps(); // created_at, updated_at
            $table->string('name'); // varchar(255) / 商品名
            $table->integer('price'); // int / 商品料金
            $table->string('image'); // varchar(255) / 商品画像
            $table->text('description'); // text / 商品説明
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
