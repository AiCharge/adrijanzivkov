<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Two news articles kept „fondacija“ in their address after their titles were changed to „Здружение“.
 * Their new addresses are the slugs of the current titles; routes/web.php forwards the old ones.
 */
return new class extends Migration
{
    /**
     * The old address of each article and its new one.
     *
     * @var array<string, string>
     */
    private array $slugs = [
        'fondacijata-adrijan-zivkov-so-veligdenska-akcija-xrana-podaroci-i-poddrska-za-semejstva-vo-potreba' => 'zdruzenieto-adrijan-zivkov-so-veligdenska-akcija-xrana-podaroci-i-poddrska-za-semejstva-vo-potreba',
        'so-srce-za-badnik-fondacija-adrijan-zivkov' => 'so-srce-za-badnik-zdruzenie-adrijan-zivkov',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->slugs as $old => $new) {
            DB::table('news')->where('slug', $old)->update(['slug' => $new]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->slugs as $old => $new) {
            DB::table('news')->where('slug', $new)->update(['slug' => $old]);
        }
    }
};
