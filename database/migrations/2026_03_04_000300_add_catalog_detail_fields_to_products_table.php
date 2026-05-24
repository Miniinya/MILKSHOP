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
            $table->foreignId('brand_id')->nullable()->after('type')->constrained()->nullOnDelete();
            $table->text('nutrition_info')->nullable()->after('description');
            $table->text('usage_guide')->nullable()->after('nutrition_info');
            $table->text('contraindications')->nullable()->after('usage_guide');

            $table->index(['brand_id', 'is_active']);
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
            $table->dropConstrainedForeignId('brand_id');
            $table->dropColumn(['nutrition_info', 'usage_guide', 'contraindications']);
        });
    }
};
