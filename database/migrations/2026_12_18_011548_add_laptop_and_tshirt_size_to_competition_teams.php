<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Two more answers from the call: whether the team brings at least one laptop, and each member's t-shirt size.
     */
    public function up(): void
    {
        Schema::table('competition_applications', function (Blueprint $table) {
            $table->boolean('brings_laptop')->nullable()->after('called_at');
        });

        Schema::table('competition_participants', function (Blueprint $table) {
            $table->string('tshirt_size', 4)->nullable()->after('is_attending');
        });
    }

    public function down(): void
    {
        Schema::table('competition_participants', function (Blueprint $table) {
            $table->dropColumn('tshirt_size');
        });

        Schema::table('competition_applications', function (Blueprint $table) {
            $table->dropColumn('brings_laptop');
        });
    }
};
