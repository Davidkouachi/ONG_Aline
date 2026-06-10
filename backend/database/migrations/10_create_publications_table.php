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
        Schema::create('publications', function (Blueprint $table) {
            $table->id();

            $table->string('uid')->unique()->index();

            $table->string('image')->nullable();

            $table->string('titre');

            $table->string('lieu')->nullable();

            $table->foreignId('type_id')
                ->nullable()
                ->references('id')
                ->on('type_publications')
                ->nullOnDelete();

            $table->dateTime('date_debut')->nullable();
            $table->dateTime('date_fin')->nullable();

            $table->boolean('inscrit_ligne')->default(false);
            $table->boolean('formulaire')->default(true);
            $table->boolean('gratuit')->default(true);

            $table->text('url_inscription')->nullable();

            $table->bigInteger('prix')->default(0);

            $table->boolean('afficher_public')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
