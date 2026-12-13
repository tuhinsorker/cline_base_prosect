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
        if (Schema::hasTable('thanas')) {
            $existing = array_column(Schema::getForeignKeys('thanas'), 'name');

            Schema::table('thanas', function (Blueprint $table) use ($existing) {
                if (!in_array('thanas_ibfk_1', $existing, true)) {
                    $table->foreign(['district_id'], 'thanas_ibfk_1')->references(['id'])->on('districts')->onUpdate('no action')->onDelete('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('thanas')) {
            Schema::table('thanas', function (Blueprint $table) {
                $table->dropForeign('thanas_ibfk_1');
            });
        }
    }
};
