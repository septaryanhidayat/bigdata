<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $smaitTeachers = [
            [
                'name' => 'Fulan',
                'role' => 'Kepala SMA IT Plus Robbani',
                'photo' => '/images/principals/kepsek-smait-gray.svg',
                'bio' => 'Pimpinan satuan pendidikan SMA IT Plus Robbani.',
            ],
            [
                'name' => 'Fulanah',
                'role' => 'Wakil Kepala Sekolah Bidang Kurikulum',
                'photo' => '/images/principals/kepsek-smait-gray.svg',
                'bio' => 'Koordinator pengembangan kurikulum terpadu JSIT & persiapan PTN.',
            ],
            [
                'name' => 'Fulan',
                'role' => 'Koordinator Al-Qur\'an & Tahfidz',
                'photo' => '/images/principals/kepsek-smait-gray.svg',
                'bio' => 'Pembina program tahsin dan tahfidzul Qur\'an mutqin.',
            ],
            [
                'name' => 'Fulanah',
                'role' => 'Guru Matematika & Sains',
                'photo' => '/images/principals/kepsek-smait-gray.svg',
                'bio' => 'Pendidik bidang sains, riset ilmiah, dan penalaran kuantitatif.',
            ],
            [
                'name' => 'Fulan',
                'role' => 'Guru Informatika & Teknologi Digital',
                'photo' => '/images/principals/kepsek-smait-gray.svg',
                'bio' => 'Pendidik bidang informatika, pemrograman, dan literasi digital.',
            ],
            [
                'name' => 'Fulanah',
                'role' => 'Guru Bahasa Inggris & Literasi',
                'photo' => '/images/principals/kepsek-smait-gray.svg',
                'bio' => 'Pendidik kecakapan bahasa asing dan literasi akademik.',
            ],
            [
                'name' => 'Fulan',
                'role' => 'Guru PAI & Pembina BPI',
                'photo' => '/images/principals/kepsek-smait-gray.svg',
                'bio' => 'Pembina karakter Bina Pribadi Islami dan adab siswa.',
            ],
            [
                'name' => 'Fulanah',
                'role' => 'Staf Administrasi & Tata Usaha',
                'photo' => '/images/principals/kepsek-smait-gray.svg',
                'bio' => 'Pelayanan administrasi akademik dan kesekretariatan SMA IT Plus Robbani.',
            ],
        ];

        $unitPrincipalMap = [
            'tkit' => [
                'photo' => '/images/principals/kepsek-tkit-robbani.webp',
                'match_name' => 'ani oktar',
            ],
            'sdit' => [
                'photo' => '/images/principals/kepsek-sdit-robbani.webp',
                'match_name' => 'nur amalia',
            ],
            'smpit' => [
                'photo' => '/images/principals/kepsek-smpit-robbani.webp',
                'match_name' => 'tia wulandari',
            ],
            'smait' => [
                'photo' => '/images/principals/kepsek-smait-gray.svg',
                'match_name' => '',
            ],
        ];

        if (Schema::hasTable('site_settings')) {
            foreach ($unitPrincipalMap as $code => $cfg) {
                $key = "unit_profile_{$code}";
                $row = DB::table('site_settings')->where('key', $key)->first();
                $data = [];
                if ($row && !empty($row->value)) {
                    $decoded = json_decode((string) $row->value, true);
                    if (is_array($decoded)) {
                        $data = $decoded;
                    }
                }

                $data['principal_photo'] = $cfg['photo'];

                if ($code === 'smait') {
                    $data['principal_name'] = 'Fulan';
                    $data['principal_title'] = $data['principal_title'] ?? 'Kepala SMA IT Plus Robbani';
                    $data['teachers'] = $smaitTeachers;
                    $data['employees_count'] = count($smaitTeachers);
                } elseif (!empty($data['teachers']) && is_array($data['teachers']) && $cfg['match_name'] !== '') {
                    foreach ($data['teachers'] as &$teacher) {
                        $tName = strtolower(trim((string) ($teacher['name'] ?? '')));
                        $tRole = strtolower(trim((string) ($teacher['role'] ?? '')));
                        if (str_contains($tName, $cfg['match_name']) || str_contains($tRole, 'kepala')) {
                            if ($cfg['match_name'] === '' || str_contains($tName, $cfg['match_name'])) {
                                $teacher['photo'] = $cfg['photo'];
                            }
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

        if (Schema::hasTable('schools')) {
            $smaitSchool = DB::table('schools')->whereRaw('UPPER(code) = ?', ['SMAIT'])->first();
            if ($smaitSchool) {
                DB::table('schools')->where('id', $smaitSchool->id)->update([
                    'principal_name' => 'Fulan',
                    'updated_at' => now(),
                ]);

                if (Schema::hasTable('employees')) {
                    $smaEmployees = DB::table('employees')->where('school_id', $smaitSchool->id)->get();
                    foreach ($smaEmployees as $idx => $emp) {
                        $gender = strtoupper((string) ($emp->gender ?? ''));
                        $placeholderName = ($gender === 'F' || ($gender === '' && $idx % 2 === 1)) ? 'Fulanah' : 'Fulan';
                        $updatePayload = [
                            'full_name' => $placeholderName,
                            'updated_at' => now(),
                        ];
                        if (Schema::hasColumn('employees', 'face_photo_url')) {
                            $updatePayload['face_photo_url'] = null;
                        }
                        DB::table('employees')->where('id', $emp->id)->update($updatePayload);
                    }
                }
            }
        }

        try {
            Cache::flush();
        } catch (\Throwable $e) {
            // Ignore cache flush errors if cache table/driver is not initialized yet
        }
    }

    public function down(): void
    {
        // Data normalization migration
    }
};
