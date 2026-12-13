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
        if (!Schema::hasTable('applications')) {
            Schema::create('applications', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('language_id')->nullable();
                $table->integer('currency_id');
                $table->unsignedBigInteger('country_id')->nullable();
                $table->string('title');
                $table->string('phone');
                $table->string('email');
                $table->string('website');
                $table->string('timezone')->nullable()->default('UTC');
                $table->text('address');
                $table->string('tax_no')->nullable();
                $table->string('prefix')->nullable();
                $table->date('fixed_date')->nullable();
                $table->tinyInteger('rtl_ltr')->default(1)->comment('1=LTR,2=RTL');
                $table->tinyInteger('return_type')->default(1);
                $table->tinyInteger('floating_number')->default(3)->comment('1 = 0, 2 = 0.0 ,3= 0.00, 4= 0.000 ');
                $table->tinyInteger('negative_amount_symbol')->default(1)->comment('1 = -,2 = ( )');
                $table->string('footer_text');
                $table->string('logo');
                $table->string('sidebar_logo')->nullable();
                $table->string('sidebar_collapsed_logo')->nullable();
                $table->string('login_image')->nullable();
                $table->string('favicon', 255)->nullable();
                $table->boolean('vat_setting')->default(true);
                $table->integer('vat_calculation')->nullable()->default(1);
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
        Schema::dropIfExists('applications');
    }
};
