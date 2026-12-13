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
        if (Schema::hasTable('model_has_roles')) {
            $existing = array_column(Schema::getForeignKeys('model_has_roles'), 'name');

            Schema::table('model_has_roles', function (Blueprint $table) use ($existing) {
                if (!in_array('model_has_roles_role_id_foreign', $existing, true)) {
                    $table->foreign(['role_id'])->references(['id'])->on('roles')->onUpdate('no action')->onDelete('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('model_has_roles')) {
            Schema::table('model_has_roles', function (Blueprint $table) {
                $table->dropForeign('model_has_roles_role_id_foreign');
            });
        }
    }
};
