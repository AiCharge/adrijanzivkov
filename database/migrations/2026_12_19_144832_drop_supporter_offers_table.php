<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The supporter form at /poddrska was removed: nobody used it, supporters call us instead.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('supporter_offers');
    }

    public function down(): void
    {
        Schema::create('supporter_offers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact_person')->nullable();
            $table->string('phone');
            $table->string('email')->nullable();
            $table->json('interests');
            $table->text('message')->nullable();
            $table->string('status');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
};
