<?php

use App\Models\TeamMember;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            foreach ([
                'Chief Executive Officer' => 'Andi Muh Fais Farid',
                'Chief Technology Officer' => 'Abdul Mohd. Ghani',
                'Chief Operating Officer' => 'Dodhy Kurniawan. Ss',
                'Chief Financial Officer' => 'Afian Febrianto',
            ] as $position => $name) {
                TeamMember::updateOrCreate(['position' => $position], [
                    'name' => $name,
                    'is_active' => true,
                ]);
            }
        });
    }

    public function down(): void
    {
        // Preserve leadership names and subsequent CMS edits on rollback.
    }
};
