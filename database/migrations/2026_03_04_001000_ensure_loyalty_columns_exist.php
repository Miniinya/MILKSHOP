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
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'loyalty_points')) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer('loyalty_points')->default(0)->after('role');
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'points_used')) {
                    $table->integer('points_used')->default(0)->after('shipping_fee');
                }
                if (!Schema::hasColumn('orders', 'points_discount')) {
                    $table->integer('points_discount')->default(0)->after('points_used');
                }
                if (!Schema::hasColumn('orders', 'points_earned')) {
                    $table->integer('points_earned')->default(0)->after('points_discount');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Keep safe: this migration only repairs inconsistent databases.
    }
};
