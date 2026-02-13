<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('statut')->default('en_attente')->after('sous_total');
        });

        // Synchronize existing order_items status with their parent order status
        $orders = DB::table('orders')->get();
        foreach ($orders as $order) {
            DB::table('order_items')
                ->where('order_id', $order->id)
                ->update(['statut' => $order->statut]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('statut');
        });
    }
};
