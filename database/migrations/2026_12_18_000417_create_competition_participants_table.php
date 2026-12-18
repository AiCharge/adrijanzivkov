<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One row per team member, so the person calling the teams can correct names and note the year of birth and who comes.
     * Every application already sent gets a row for each name it listed.
     */
    public function up(): void
    {
        Schema::create('competition_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_application_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('position');
            $table->string('submitted_name')->nullable();
            $table->string('name');
            $table->unsignedSmallInteger('birth_year')->nullable();
            $table->boolean('is_minor')->nullable();
            $table->boolean('is_attending')->nullable();
            $table->timestamps();
        });

        $now = now();

        DB::table('competition_applications')->orderBy('id')->each(function (object $application) use ($now): void {
            DB::table('competition_participants')->insert(
                collect(json_decode($application->members, true) ?? [])->values()->map(fn (string $name, int $index): array => [
                    'competition_application_id' => $application->id,
                    'position' => $index + 1,
                    'submitted_name' => $name,
                    'name' => $name,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all()
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competition_participants');
    }
};
