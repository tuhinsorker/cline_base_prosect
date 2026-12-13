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
        if (Schema::hasTable('model_has_permissions')) {
            $existing = array_column(Schema::getForeignKeys('model_has_permissions'), 'name');

            Schema::table('model_has_permissions', function (Blueprint $table) use ($existing) {
                if (!in_array('model_has_permissions_permission_id_foreign', $existing, true)) {
                    $table->foreign(['permission_id'])->references(['id'])->on('permissions')->onUpdate('no action')->onDelete('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('model_has_permissions')) {
            Schema::table('model_has_permissions', function (Blueprint $table) {
                $table->dropForeign('model_has_permissions_permission_id_foreign');
            });
        }
    }
};
