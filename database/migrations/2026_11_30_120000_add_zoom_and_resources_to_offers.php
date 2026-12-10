<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->string('zoom_link')->nullable()->after('duration');
            $table->string('campus_place', 120)->default('Bibliothèque du campus')->after('zoom_link');
        });

        Schema::create('offer_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('path')->nullable();   // PDF stocké en privé
            $table->string('url')->nullable();    // lien vers un cours en ligne
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_resources');
        Schema::table('offers', fn (Blueprint $t) => $t->dropColumn(['zoom_link', 'campus_place']));
    }
};