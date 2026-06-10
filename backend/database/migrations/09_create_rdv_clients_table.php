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
        Schema::create('rdv_clients', function (Blueprint $table) {
            $table->id();

            // identifiant unique métier
            $table->string('uid')->unique()->index();

            // infos client
            $table->string('nom')->index();
            $table->string('contact')->index();
            $table->string('email')->nullable()->index();

            // infos rendez-vous
            $table->date('date_rdv')->index();     // date
            $table->time('heure_rdv')->index();    // heure

            $table->text('motif')->nullable();   // note du client

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rdv_clients');
    }
};
