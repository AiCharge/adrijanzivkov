<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Each member's own e-mail, so the certificates can be sent to every participant and not only to the team's address.
     */
    public function up(): void
    {
        Schema::table('competition_participants', function (Blueprint $table) {
            $table->string('email')->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('competition_participants', function (Blueprint $table) {
            $table->dropColumn('email');
        });
    }
};
