<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            // Rename existing CMS content as well as the defaults for new installations.
            foreach ([
                'portfolio_items' => ['title', 'description', 'url'],
                'about_sections' => ['description'],
                'footer_sections' => ['content'],
            ] as $table => $columns) {
                foreach (DB::table($table)->get(['id', ...$columns]) as $record) {
                    $updates = [];

                    foreach ($columns as $column) {
                        $value = $record->{$column};
                        $renamed = $this->renameProducts($value);

                        if ($renamed !== $value) {
                            $updates[$column] = $renamed;
                        }
                    }

                    if ($updates !== []) {
                        DB::table($table)->where('id', $record->id)->update($updates);
                    }
                }
            }

            foreach (DB::table('site_settings')->whereIn('key', ['meta_description', 'footer_description'])->get() as $setting) {
                $renamed = $this->renameProducts($setting->value);

                if ($renamed !== $setting->value) {
                    DB::table('site_settings')->where('id', $setting->id)->update(['value' => $renamed]);
                }
            }
        });
    }

    private function renameProducts(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = str_ireplace(
            ['#product-simrs', '#product-kasmeids', '#product-kasmedis'],
            ['#product-nusamedika', '#product-kasmedis', '#product-kasmedis'],
            $value,
        );

        return preg_replace_callback('/(?<!#product-)\b(SIMRS|KASMEIDS|KASMEDIS)\b/i', static fn (array $match): string => match (strtoupper($match[0])) {
            'SIMRS' => 'NusaMedika',
            default => 'KasMedis',
        }, $value);
    }

    public function down(): void
    {
        // Retain editorial changes so rollback does not overwrite later CMS edits.
    }
};
