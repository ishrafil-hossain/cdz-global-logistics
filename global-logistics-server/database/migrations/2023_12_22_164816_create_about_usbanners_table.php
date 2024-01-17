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
        Schema::create('about_usbanners', function (Blueprint $table) {
            $table->id();
            $table->text('title');
            $table->string('banner');
            $table->text('pageTitle')->nullable();
            $table->text('metaDescription')->nullable();
            $table->text('metaKeywords')->nullable();
            $table->text('metaAuthor')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('about_usbanners');
    }
};
