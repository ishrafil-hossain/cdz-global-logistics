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
        Schema::create('corporate_offices', function (Blueprint $table) {
            $table->id();
            $table->string('location');
            $table->string('phone');
            $table->string('phone_two')->nullable();
            $table->string('movile_one');
            $table->string('movile_two')->nullable();
            $table->string('email');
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
        Schema::dropIfExists('corporate_offices');
    }
};
