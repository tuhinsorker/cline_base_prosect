<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('districts')) {
            $existing = array_column(Schema::getForeignKeys('districts'), 'name');

            Schema::table('districts', function (Blueprint $table) use ($existing) {
                if (!in_array('districts_ibfk_1', $existing, true)) {
                    $table->foreign(['division_id'], 'districts_ibfk_1')->references(['id'])->on('divisions')->onUpdate('no action')->onDelete('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('districts')) {
            Schema::table('districts', function (Blueprint $table) {
                $table->dropForeign('districts_ibfk_1');
            });
        }
    }
};
