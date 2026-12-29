<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $unitPrincipalMap = [
            'tkit' => [
                'photo' => '/images/principals/kepsek-tkit-robbani.webp?v=2',
                'match_name' => 'ani oktar',
            ],
            'sdit' => [
                'photo' => '/images/principals/kepsek-sdit-robbani.webp?v=2',
                'match_name' => 'nur amalia',
            ],
            'smpit' => [
                'photo' => '/images/principals/kepsek-smpit-robbani.webp?v=2',
                'match_name' => 'tia wulandari',
            ],
            'smait' => [
                'photo' => '/images/principals/kepsek-smait-gray.svg?v=2',
                'match_name' => '',
            ],
        ];

        if (Schema::hasTable('site_settings')) {
            foreach ($unitPrincipalMap as $code => $cfg) {
                $key = "unit_profile_{$code}";
                $row = DB::table('site_settings')->where('key', $key)->first();
                $data = [];
                if ($row && !empty($row->value)) {
                    $decoded = SiteSetting::decodeCleanJson((string) $row->value);
                    if (is_array($decoded)) {
                        $data = $decoded;
                    }
                }

                $existingPhoto = (string) ($data['principal_photo'] ?? '');
                if (!str_contains($existingPhoto, 'kepsek_custom_')) {
                    $data['principal_photo'] = $cfg['photo'];
                }

                if ($code !== 'smait' && !empty($data['teachers']) && is_array($data['teachers']) && $cfg['match_name'] !== '') {
                    foreach ($data['teachers'] as &$teacher) {
                        $tName = strtolower(trim((string) ($teacher['name'] ?? '')));
                        if (str_contains($tName, $cfg['match_name']) && !str_contains((string) ($teacher['photo'] ?? ''), 'kepsek_custom_')) {
                            $teacher['photo'] = $cfg['photo'];
                        }
                    }
                    unset($teacher);
                }

                $encoded = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                if ($row) {
                    DB::table('site_settings')->where('key', $key)->update([
                        'value' => $encoded,
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('site_settings')->insert([
                        'key' => $key,
                        'value' => $encoded,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        try {
            Cache::flush();
        } catch (\Throwable $e) {
            // Ignore cache errors during CLI migration
        }
    }

    public function down(): void
    {
        // Data sync migration
    }
};
