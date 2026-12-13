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
        if (!Schema::hasTable('per_menus')) {
            Schema::create('per_menus', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('uuid');
                $table->bigInteger('parentmenu_id')->nullable();
                $table->bigInteger('lable');
                $table->string('menu_name');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('per_menus');
    }
};
