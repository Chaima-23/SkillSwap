<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Les offres redeviennent simples (pas de mode, pas de Zoom, pas de PDF).
    // Le lien Zoom et le PDF de révision sont envoyés par l'enseignant quand il accepte une demande.
    public function up(): void
    {
        Schema::dropIfExists('offer_resources');

        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn(['zoom_link', 'campus_place']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->string('zoom_link')->nullable()->after('mode');          // seulement si mode = online
            $table->string('document_title', 150)->nullable()->after('zoom_link');
            $table->string('document_path')->nullable()->after('document_title'); // PDF de révision (stockage privé)
        });
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn(['zoom_link', 'document_title', 'document_path']));

        Schema::table('offers', function (Blueprint $table) {
            $table->string('zoom_link')->nullable()->after('duration');
            $table->string('campus_place', 120)->default('Bibliothèque du campus')->after('zoom_link');
        });

        Schema::create('offer_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('path')->nullable();
            $table->string('url')->nullable();
            $table->timestamps();
        });
    }
};
