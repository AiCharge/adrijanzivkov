<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competition_applications', function (Blueprint $table) {
            $table->string('call_status')->default('not_called')->after('status');
            $table->timestamp('called_at')->nullable()->after('call_status');
        });
    }

    public function down(): void
    {
        Schema::table('competition_applications', function (Blueprint $table) {
            $table->dropColumn(['call_status', 'called_at']);
        });
    }
};
