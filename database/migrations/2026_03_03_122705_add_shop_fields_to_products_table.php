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
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->string('sku')->nullable()->unique()->after('slug');
            $table->enum('type', ['single', 'combo'])->default('single')->after('sku');
            $table->integer('sale_price')->nullable()->after('price');
            $table->boolean('is_active')->default(true)->after('stock');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_slug_unique');
            $table->dropUnique('products_sku_unique');
            $table->dropColumn(['slug', 'sku', 'type', 'sale_price', 'is_active']);
        });
    }
};
