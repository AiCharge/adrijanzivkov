<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competition_applications', function (Blueprint $table) {
            $table->id();
            $table->text('idea');
            $table->string('team_name');
            $table->json('members');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('school')->nullable();
            $table->boolean('has_minors');
            $table->string('status');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competition_applications');
    }
};
