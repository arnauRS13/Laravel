<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * run the migrations
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // afegeix el telefon despres del correu
            $table->string('phone_number')->nullable()->after('email');
        });
    }

    /**
     * reverse the migrations
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // elimina el camp si fem rollback
            $table->dropColumn('phone_number');
        });
    }
};