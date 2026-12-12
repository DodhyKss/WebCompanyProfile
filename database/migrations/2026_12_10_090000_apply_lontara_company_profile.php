<?php

use Database\Seeders\LontaraProfileSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Apply the content update to existing installations without resetting their data.
        DB::transaction(function (): void {
            $profile = new LontaraProfileSeeder;
            $profile->retireDemoContent();
            $profile->run();
        });
    }

    public function down(): void
    {
        // Editorial changes are retained on rollback to preserve subsequent CMS edits.
    }
};
