<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('field_of_study', 100)->nullable()->after('email');
            $table->text('bio')->nullable()->after('field_of_study');
            $table->string('status', 20)->default('active')->after('bio');      // active | suspended
            $table->unsignedInteger('credits')->default(0)->after('status');    // solde en heures
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['field_of_study', 'bio', 'status', 'credits']);
        });
    }
};
