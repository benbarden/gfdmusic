<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Corrects a typo in the track's address. The old address redirects, see routes/web.php.
     */
    public function up(): void
    {
        DB::table('tracks')->where('url', 'down-wiith-it')->update(['url' => 'down-with-it']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('tracks')->where('url', 'down-with-it')->update(['url' => 'down-wiith-it']);
    }
};
