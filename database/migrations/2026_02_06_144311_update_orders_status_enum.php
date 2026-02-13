<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // PostgreSQL approach: Drop old constraint and add new one
        // Note: Laravel usually names check constraints as table_column_check
        DB::statement("ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_statut_check");
        DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_statut_check CHECK (statut IN ('en_attente', 'validee', 'en_conception', 'bat_valide', 'en_production', 'production_terminee', 'terminee', 'annulee'))");
        
        // Also update the default value just in case
        DB::statement("ALTER TABLE orders ALTER COLUMN statut SET DEFAULT 'en_attente'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_statut_check");
        DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_statut_check CHECK (statut IN ('en_attente', 'en_cours', 'terminee', 'annulee'))");
        DB::statement("ALTER TABLE orders ALTER COLUMN statut SET DEFAULT 'en_attente'");
    }
};
