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
        Schema::create('configs', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->text('adresse1');
            $table->text('adresse2');
            $table->text('gps');
            $table->text('gpsIframe');
            $table->string('jours_horaire');
            $table->timestamps();
        });

        Schema::create('config_tels', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('libelle');
            $table->timestamps();
        });

        Schema::create('config_socials', function (Blueprint $table) {
            $table->id();
            $table->text('lien');
            $table->string('libelle');
            $table->string('icon');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configs');
    }
};
