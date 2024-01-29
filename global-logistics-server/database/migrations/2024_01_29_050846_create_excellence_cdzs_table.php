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
        Schema::create('excellence_cdzs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('banner');
            $table->string('banner_title');
            $table->string('top_image');
            $table->text('main_title');
            
            $table->string('info_one');
            $table->string('info_two');
            $table->string('info_three');
            $table->string('info_four');
            $table->string('info_five');
            $table->string('info_six')->nullable();
            $table->string('info_seven')->nullable();
            $table->string('info_eight')->nullable();
            $table->string('info_nine')->nullable();
            $table->string('info_ten')->nullable();

            $table->string('pageTitle')->nullable();
            $table->string('metaDescription')->nullable();
            $table->string('metaKeywords')->nullable();
            $table->string('metaAuthor')->nullable();
         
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
        Schema::dropIfExists('excellence_cdzs');
    }
};
