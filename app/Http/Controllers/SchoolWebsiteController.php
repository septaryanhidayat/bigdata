<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\School;
use App\Models\Student;
use App\Models\Employee;
use App\Models\Classroom;
use Illuminate\Http\Request;

class SchoolWebsiteController extends Controller
{
    public function resolvePublicImage(?string $path, string $fallback = '/images/logo-robbani-official.png'): string
    {
        if (empty($path)) {
            return $fallback;
        }
        if (str_contains($path, 'uploads/dewan') || str_contains($path, 'press-release-employee-10') || str_contains($path, 'principal_photo_6a7f525a6292e')) {
            return $fallback;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        $cleanPath = ltrim((string) parse_url($path, PHP_URL_PATH), '/');
        if ($cleanPath !== '' && file_exists(public_path($cleanPath))) {
            return $path;
        }
        return $fallback;
    }

    public function resolveUnifiedPrincipalPhoto(string $unitCode, ?string $savedPhoto): string
    {
        $code = strtolower(trim($unitCode));
        if ($code === 'kbtkit') {
            $code = 'tkit';
        }
        $unifiedMap = [
            'tkit' => '/images/principals/kepsek-tkit-robbani.webp?v=2',
            'sdit' => '/images/principals/kepsek-sdit-robbani.webp?v=2',
            'smpit' => '/images/principals/kepsek-smpit-robbani.webp?v=2',
            'smait' => '/images/principals/kepsek-smait-gray.svg?v=2',
        ];
        $unifiedDefault = $unifiedMap[$code] ?? '/images/principals/kepsek-smait-gray.svg?v=2';

        $raw = trim((string) $savedPhoto);
        if ($raw !== '' && str_contains($raw, 'kepsek_custom_')) {
            return $this->resolvePublicImage($raw, $unifiedDefault);
        }

        return $unifiedDefault;
    }

    public function index()
    {
        $settings = $this->getSettings();

        $schools = School::withCount(['students', 'employees', 'classrooms'])->where('is_active', true)->get();
        $allSchoolsList = School::withCount(['students', 'employees', 'classrooms'])->get();
        $schoolsKeyed = $allSchoolsList->keyBy(fn($s) => strtoupper($s->code));
        $totalStudents = Student::count();
        $totalEmployees = Employee::count();
        $totalClassrooms = Classroom::count();

        $newsList = $this->getNewsData();
        $articleList = $this->getArticleData();
        $facilityList = $this->getFacilityData();
        $testimonialList = $this->getTestimonialData();
        $quickMenus = $this->getQuickMenus();
        $homePillars = $this->getHomePillars();
        $homeSpmbSteps = $this->getHomeSpmbSteps();

        $digitalApps = [
            [
                'name' => 'ARSI (E-SPP)',
                'desc' => 'Aplikasi Robbani Student Information untuk kemudahan cek tagihan dan pembayaran SPP online.',
                'url' => route('school.espp'),
                'icon' => 'fa-solid fa-credit-card'
            ],
            [
                'name' => 'E-Learning (LMS)',
                'desc' => 'Portal Beranda Digital LMS untuk materi pelajaran, tugas online, dan kelas interaktif.',
                'url' => route('home'),
                'icon' => 'fa-solid fa-laptop-code'
            ],
            [
                'name' => 'E-Library',
                'desc' => 'Perpustakaan digital resmi SIT Robbani untuk membaca buku online.',
                'url' => route('school.fasilitas'),
                'icon' => 'fa-solid fa-book-open-reader'
            ],
            [
                'name' => 'SIM SIT Robbani',
                'desc' => 'Sistem Informasi Manajemen Terpadu untuk manajemen operasional dan akademik.',
                'url' => route('admin.dashboard'),
                'icon' => 'fa-solid fa-server'
            ],
            [
                'name' => 'SPMB Online',
                'desc' => 'Portal Sistem Penerimaan Murid Baru SIT Robbani Ogan Ilir.',
                'url' => route('school.spmb'),
                'icon' => 'fa-solid fa-graduation-cap'
            ]
        ];

        $integratedServices = [
            [
                'title' => 'Izin Kunjungan Sekolah',
                'desc' => 'Form permohonan izin kunjungan studi banding atau silaturahmi ke SIT Robbani Ogan Ilir.',
                'url' => route('school.layanan.kunjungan'),
                'icon' => 'fa-solid fa-bus'
            ],
            [
                'title' => 'Permohonan Kerjasama',
                'desc' => 'Layanan kemitraan dan sinergi program pendidikan, sosial, dan dakwah.',
                'url' => route('school.layanan.kerjasama'),
                'icon' => 'fa-solid fa-handshake'
            ],
            [
                'title' => 'Permohonan Sewa Fasilitas',
                'desc' => 'Layanan permohonan pemanfaatan aula, fasilitas lapangan, dan sarana sekolah.',
                'url' => route('school.layanan.sewa'),
                'icon' => 'fa-solid fa-building-user'
            ]
        ];

        $videoList = $this->getVideoData();
        $agendaList = $this->getAgendaData();
        $announcementList = $this->getAnnouncementData();
        $galleryList = $this->getGalleryData();
        $headerMenus = $this->getHeaderMenus();
        $unitProfiles = $this->getUnitProfilesSummary();

        return view('school.home', compact(
            'settings',
            'schools',
            'totalStudents',
            'totalEmployees',
            'totalClassrooms',
            'newsList',
            'articleList',
            'facilityList',
            'testimonialList',
            'quickMenus',
            'homePillars',
            'homeSpmbSteps',
            'digitalApps',
            'integratedServices',
            'videoList',
            'agendaList',
            'announcementList',
            'galleryList',
            'headerMenus',
            'unitProfiles',
            'schoolsKeyed'
        ));
    }

    public function getFoundationProfile()
    {
        $cmsJson = SiteSetting::get('foundation_profile_data');
        $data = $cmsJson ? json_decode($cmsJson, true) : [];
        if (!is_array($data)) {
            $data = [];
        }

        $rawPhoto = SiteSetting::get('principal_photo');
        $defaultPhoto = (!empty($rawPhoto) && !str_contains($rawPhoto, 'principal_photo_6a7f525a6292e') && !str_contains($rawPhoto, 'SmartEdu') && !str_contains($rawPhoto, 'logo-robbani')) 
            ? $rawPhoto 
            : '/images/sughesti_wulandari.webp';
        
        $chairmanPhoto = !empty($data['chairman_photo']) && !str_contains($data['chairman_photo'], 'logo-robbani') && !str_contains($data['chairman_photo'], 'principal_photo_6a7f525a6292e') && !str_contains($data['chairman_photo'], 'SmartEdu')
            ? $data['chairman_photo'] 
            : $defaultPhoto;

        $defaults = [
            'name' => 'Yayasan Generasi Robbani Sumatera Selatan',
            'tagline' => 'Penyelenggara Pendidikan Islam Terpadu (KB/TKIT, SD IT, SMP IT, & SMA IT Plus Robbani Ogan Ilir)',
            'founded_year' => '2014',
            'chairman_name' => 'Sughesti Wulandari, S.Pd',
            'chairman_title' => 'Ketua Yayasan Generasi Robbani Sumatera Selatan',
            'chairman_photo' => $chairmanPhoto,
            'chairman_greeting' => 'Assalamu\'alaikum Warahmatullahi Wabarakatuh.<br><br>Alhamdulillah, puji dan syukur senantiasa kita panjatkan ke hadirat Allah SWT yang telah melimpahkan rahmat, hidayah, dan inayah-Nya kepada kita semua. Sholawat serta salam semoga senantiasa tercurah kepada junjungan kita Nabi Besar Muhammad SAW, keluarga, sahabat, dan para pengikutnya hingga akhir zaman.<br><br>Yayasan Generasi Robbani Sumatera Selatan berkomitmen penuh menghadirkan ekosistem pendidikan Islam Terpadu yang unggul, berkarakter Qur\'ani, dan adaptif terhadap perkembangan sains teknologi digital di Kabupaten Ogan Ilir.',
            'vision' => 'Menjadi Lembaga Pendidikan Islam Terpadu Pilihan Utama di Sumatera Selatan yang Mencetak Generasi Robbani Beriman, Hafidz Al-Qur\'an, Berakhlak Karimah, Unggul Akademik, dan Siap Memimpin di Era Digital.',
            'missions' => [
                'Menyelenggarakan pendidikan Islam Terpadu berstandar JSIT dari usia dini (TK) hingga jenjang menengah atas (SMA).',
                'Membina kecintaan terhadap Al-Qur\'an melalui target hafalan bertahap dan pendampingan adab islami.',
                'Mengembangkan kecerdasan digital, kepemimpinan, dan kemandirian berprestasi secara berkelanjutan.',
                'Membangun sinergi kokoh antara sekolah, wali murid, dan masyarakat dalam membentuk karakter anak.'
            ],
            'pillars' => [
                ['title' => 'Pembiasaan & Tahfidz Al-Qur\'an', 'desc' => 'Target hafalan mutqin Juz 30 & Juz 1–5 dengan bimbingan dewan guru teruji.', 'icon' => ''],
                ['title' => 'Bina Pribadi Islami (BPI)', 'desc' => 'Pembinaan akhlak, adab harian, mabit, dan mutabaah yaumiyah secara terukur.', 'icon' => ''],
                ['title' => 'Integrasi Kurikulum JSIT & Merdeka', 'desc' => 'Perpaduan standar akademis nasional Kurikulum Merdeka dengan kekhasan JSIT.', 'icon' => ''],
                ['title' => 'Ekosistem Digital SmartEdu', 'desc' => 'Presensi RFID gate, E-SPP cashless, dan portal belajar digital modern.', 'icon' => ''],
                ['title' => 'Sinergi Orang Tua & Sekolah', 'desc' => 'Komunikasi intensif melalui Parenting Session dan POMG berkala.', 'icon' => '']
            ],
            'executives' => [
                ['name' => 'Sughesti Wulandari, S.Pd', 'role' => 'Ketua Yayasan', 'photo' => $chairmanPhoto]
            ]
        ];

        $merged = array_merge($defaults, $data);
        if (empty($merged['chairman_photo']) || str_contains($merged['chairman_photo'], 'logo-robbani')) {
            $merged['chairman_photo'] = $chairmanPhoto;
        }
        return $merged;
    }

    public function profil()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $schools = School::withCount(['students', 'employees', 'classrooms'])->where('is_active', true)->get();
        $foundationProfile = $this->getFoundationProfile();
        $unitProfiles = $this->getUnitProfilesSummary();
        $recentNews = array_slice($this->getNewsData(), 0, 4);
        return view('school.profil', compact('settings', 'headerMenus', 'schools', 'foundationProfile', 'unitProfiles', 'recentNews'));
    }

    public function getQuickMenus(bool $includeInactive = false): array
    {
        $cmsJson = SiteSetting::get('cms_quick_menus');
        $items = [];
        if ($cmsJson) {
            $decoded = json_decode($cmsJson, true);
            if (is_array($decoded) && count($decoded) >0) {
                $items = $decoded;
            }
        }

        if (empty($items)) {
            $items = [
                ['title' => 'SPMB Online', 'subtitle' => 'Daftar Murid Baru', 'icon' => 'fa-solid fa-graduation-cap', 'url' => '/spmb', 'color' => 'amber', 'order' => 1, 'is_active' => true],
                ['title' => 'Profil Yayasan', 'subtitle' => 'Visi, Misi & Sejarah', 'icon' => 'fa-solid fa-landmark-dome', 'url' => '/profil', 'color' => 'emerald', 'order' => 2, 'is_active' => true],
                ['title' => 'Unit Pendidikan', 'subtitle' => 'TK, SD IT, SMP IT, SMA IT', 'icon' => 'fa-solid fa-school', 'url' => '/unit', 'color' => 'emerald', 'order' => 3, 'is_active' => true],
                ['title' => 'Fasilitas', 'subtitle' => 'Sarana Pembelajaran', 'icon' => 'fa-solid fa-building-columns', 'url' => '/fasilitas', 'color' => 'teal', 'order' => 4, 'is_active' => true],
                ['title' => 'Berita & Artikel', 'subtitle' => 'Kabar Kegiatan Unit', 'icon' => 'fa-solid fa-newspaper', 'url' => '/berita', 'color' => 'blue', 'order' => 5, 'is_active' => true],
                ['title' => 'Galeri Foto', 'subtitle' => 'Dokumentasi Visual', 'icon' => 'fa-regular fa-images', 'url' => '/galeri', 'color' => 'emerald', 'order' => 6, 'is_active' => true],
                ['title' => 'Galeri Video', 'subtitle' => 'Liputan & Profil', 'icon' => 'fa-brands fa-youtube', 'url' => '/video', 'color' => 'rose', 'order' => 7, 'is_active' => true],
                ['title' => 'E-SPP (ARSI)', 'subtitle' => 'Cek Tagihan Murid', 'icon' => 'fa-solid fa-credit-card', 'url' => '/e-spp', 'color' => 'purple', 'order' => 8, 'is_active' => true],
            ];
        }

        foreach ($items as $idx => &$qmItem) {
            $resolvedTitle = trim($qmItem['title'] ?? ($qmItem['name'] ?? 'Menu Cepat'));
            $qmItem['title'] = $resolvedTitle;
            $qmItem['name'] = $resolvedTitle;
            $qmItem['subtitle'] = $qmItem['subtitle'] ?? '';
            $qmItem['icon'] = $qmItem['icon'] ?? 'fa-solid fa-compass';
            $qmItem['url'] = $qmItem['url'] ?? '/';
            $qmItem['color'] = $qmItem['color'] ?? 'emerald';
            $qmItem['order'] = isset($qmItem['order']) ? (int) $qmItem['order'] : ($idx + 1);
            $qmItem['is_active'] = !isset($qmItem['is_active']) || (bool) $qmItem['is_active'];
        }
        unset($qmItem);

        usort($items, fn($a, $b) => ((int) ($a['order'] ?? 99)) <=> ((int) ($b['order'] ?? 99)));

        if (!$includeInactive) {
            $items = array_values(array_filter($items, fn($i) => !empty($i['is_active'])));
        }

        return array_values($items);
    }

    public function getHomePillars(): array
    {
        $defaultItems = [
            [
                'badge' => 'Pilar I • Sains & Digital',
                'title' => 'Jago IT',
                'desc' => 'Integrasi teknologi pendidikan digital (E-Learning, E-Library, E-SPP, Presensi RFID), laboratorium komputer modern, literasi digital, serta pembinaan prestasi sains dan teknologi.',
                'footer' => 'Ekosistem Digital Terpadu',
                'icon' => 'fa-solid fa-laptop-code',
                'theme' => 'sky',
            ],
            [
                'badge' => 'Pilar II • Karakter & Adab',
                'title' => 'Mandiri',
                'desc' => 'Penguatan karakter melalui Bina Pribadi Islami (BPI), pembiasaan sholat berjamaah, adab harian, kepanduan JSIT, dan program mabit untuk membentuk kemandirian murid.',
                'footer' => 'BPI & Pembiasaan Harian',
                'icon' => 'fa-solid fa-hand-holding-heart',
                'theme' => 'emerald',
            ],
            [
                'badge' => 'Pilar III • Tahfidz & Al-Qur\'an',
                'title' => 'Pinter Ngaji',
                'desc' => 'Pembinaan tahsin dan tahfidzul Qur\'an terstruktur dengan metode talaqqi, target hafalan bertahap dari Juz 30 hingga Juz 1–5, serta pendampingan guru Qur\'an bersertifikat.',
                'footer' => 'Hafalan Mutqin & Tartil',
                'icon' => 'fa-solid fa-book-quran',
                'theme' => 'amber',
            ],
        ];

        $raw = SiteSetting::get('cms_home_pillars');
        if ($raw) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $list = isset($decoded['items']) && is_array($decoded['items']) ? $decoded['items'] : $decoded;
                if (is_array($list) && count($list) >0 && isset($list[0]['title'])) {
                    $normalized = [];
                    foreach (array_values($list) as $idx => $p) {
                        $def = $defaultItems[$idx] ?? $defaultItems[0];
                        $normalized[] = array_merge($def, array_filter($p, fn($v) => !is_null($v) && $v !== ''));
                    }
                    return $normalized;
                }
            }
        }
        return $defaultItems;
    }

    public function getHomeSpmbSteps(): array
    {
        $defaults = [
            ['title' => 'Isi Formulir Online', 'desc' => 'Lengkapi biodata calon murid dan orang tua serta unggah berkas persyaratan melalui portal SPMB.'],
            ['title' => 'Observasi & Wawancara', 'desc' => 'Mengikuti jadwal observasi kesiapan belajar, pengenalan Al-Qur\'an, dan wawancara orang tua.'],
            ['title' => 'Pengumuman & Daftar Ulang', 'desc' => 'Cek status kelulusan secara online, unduh kartu bukti pendaftaran, dan lakukan daftar ulang.'],
        ];
        $raw = SiteSetting::get('cms_home_spmb_steps');
        if ($raw) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && count($decoded) >0) {
                return array_values($decoded);
            }
        }
        return $defaults;
    }

    public function getSejarahData(): array
    {
        $defaults = [
            'badge' => 'Rekam Jejak',
            'title' => 'Perjalanan & Perkembangan SIT Robbani',
            'subtitle' => 'Jejak pengabdian Yayasan Generasi Robbani Sumatera Selatan dalam menghadirkan pendidikan Islam terpadu unggulan di Ogan Ilir.',
            'items' => [
                [
                    'year' => '2014 • Pendirian Yayasan',
                    'badge' => '2014 • Pendirian Yayasan',
                    'title' => 'Lahirnya Yayasan Generasi Robbani Sumatera Selatan',
                    'desc' => 'Berawal dari tekad kuat untuk menghadirkan pendidikan Islam terpadu berkualitas di Kabupaten Ogan Ilir, Yayasan Generasi Robbani Sumatera Selatan didirikan sebagai wadah pembinaan generasi Qur\'ani, mandiri, dan berdaya saing.',
                    'icon' => 'fa-solid fa-landmark',
                ],
                [
                    'year' => 'Pengembangan Jenjang',
                    'badge' => 'Pengembangan Jenjang',
                    'title' => 'Pertumbuhan Unit KB/TKIT, SD IT, SMP IT & SMA IT Plus Robbani',
                    'desc' => 'Secara bertahap yayasan mengembangkan layanan pendidikan berkesinambungan mulai dari jenjang KB/TKIT Robbani (Terakreditasi A), SD IT Robbani (Terakreditasi B), SMP IT Robbani (Terakreditasi B), hingga tahap pengembangan SMA IT Plus Robbani.',
                    'icon' => 'fa-solid fa-school',
                ],
                [
                    'year' => 'Era Transformasi Digital',
                    'badge' => 'Era Transformasi Digital',
                    'title' => 'Digitalisasi Ekosistem Sekolah Terpadu',
                    'desc' => 'SIT Robbani Ogan Ilir mengintegrasikan sistem akademik, keuangan E-SPP (ARSI), penerimaan murid baru online (SPMB), E-Library, dan portal informasi resmi guna memberikan layanan prima kepada wali murid dan masyarakat.',
                    'icon' => 'fa-solid fa-laptop-code',
                ],
            ],
        ];
        $raw = SiteSetting::get('cms_sejarah_data');
        if ($raw) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $merged = array_merge($defaults, array_filter($decoded, fn($v) => !is_null($v) && $v !== ''));
                if (!empty($merged['items']) && is_array($merged['items'])) {
                    foreach ($merged['items'] as &$sItem) {
                        $yr = $sItem['year'] ?? ($sItem['badge'] ?? '2014');
                        $sItem['year'] = $yr;
                        $sItem['badge'] = $yr;
                        $sItem['icon'] = $sItem['icon'] ?? 'fa-solid fa-landmark';
                    }
                    unset($sItem);
                }
                return $merged;
            }
        }
        return $defaults;
    }

    public function getTestimonialData()
    {
        $cmsJson = SiteSetting::get('cms_testimonial_data');
        $items = [];
        if ($cmsJson) {
            $data = json_decode($cmsJson, true);
            if (is_array($data) && count($data) > 0) {
                $items = array_values($data);
            }
        }

        if (empty($items)) {
            $items = [
                [
                    'name' => 'ECILIA OKTARINA, SE., MM.',
                    'title' => 'Bapenda Provinsi Sumsel',
                    'text' => 'Tenaga pendidik profesional dan berkompeten sangat menunjang pembelajaran. Terjalinnya kedekatan antara guru, anak, dan orang tua. Pelajaran ilmu agama serta sopan santun yang diajarkan sangat menonjol. Sekolah Robbani adalah pilihan tepat di masa globalisasi.',
                    'avatar' => '/images/avatar-gray-person.svg'
                ],
                [
                    'name' => 'RENNI SUSANTI, A.Md. Kep.',
                    'title' => 'Perawat RSUD Ogan Ilir',
                    'text' => 'Sekolah Robbani merupakan sekolah pilihan terbaik saat ini. Pembelajarannya sangat bagus, gurunya muda dan berkompeten, serta fondasi agamanya sangat kuat. Hubungan silaturahmi antara guru, siswa, dan ortu sangat erat.',
                    'avatar' => '/images/avatar-gray-person.svg'
                ],
                [
                    'name' => 'Bunda Mazaya',
                    'title' => 'Wali Murid Alumni SD IT Robbani',
                    'text' => 'Alhamdulillah selama anak saya Mazaya bersekolah di sini, banyak ilmu yang didapat terutama pengetahuan Agama, hafalan Al-Qur\'an bertambah, dan sering ikut perlombaan sehingga bertambah percaya dirinya.',
                    'avatar' => '/images/avatar-gray-person.svg'
                ],
                [
                    'name' => 'Calvin',
                    'title' => 'Murid SD IT Robbani',
                    'text' => 'Sekolah di Robbani enak, punya banyak teman, sekolahnya nyaman, fasilitasnya bagus, gurunya baik dan ramah, ada satpam yang stay terus jadi sekolahnya aman.',
                    'avatar' => '/images/avatar-gray-person.svg'
                ],
                [
                    'name' => 'Faiz',
                    'title' => 'Murid SD IT Robbani',
                    'text' => 'Sekolahnya menyenangkan, gurunya ramah, ruang kelas ber-AC jadi sangat nyaman saat belajar.',
                    'avatar' => '/images/avatar-gray-person.svg'
                ],
                [
                    'name' => 'Anaya Tahta',
                    'title' => 'Alumni SIT Robbani TA 2020/2021',
                    'text' => 'Selama sekolah di ROBBANI saya mendapatkan banyak ilmu bermanfaat, dapat menyelesaikan hafalan beberapa juz, serta diajarkan disiplin dan bertanggung jawab. Terimakasih ustadz dan bunda atas bimbingannya.',
                    'avatar' => '/images/avatar-gray-person.svg'
                ]
            ];
        }

        foreach ($items as &$tm) {
            $role = $tm['role'] ?? ($tm['title'] ?? 'Wali Murid SIT Robbani');
            $quote = $tm['quote'] ?? ($tm['text'] ?? '');
            $tm['role'] = $role;
            $tm['title'] = $role;
            $tm['quote'] = $quote;
            $tm['text'] = $quote;
            $tm['rating'] = (int) ($tm['rating'] ?? 5);
            $tm['avatar'] = $this->resolvePublicImage($tm['avatar'] ?? '', '/images/avatar-gray-person.svg');
        }
        unset($tm);

        return $items;
    }

    public function getUnitProfilesSummary()
    {
        $unitCodes = ['tkit', 'sdit', 'smpit', 'smait'];
        $unitProfiles = [];
        $schoolsMap = School::withCount(['students', 'employees', 'classrooms'])->get()->keyBy(fn($s) => strtolower($s->code));

        $unitDefaults = [
            'tkit' => [
                'code' => 'tkit',
                'name' => 'KB/TKIT Robbani',
                'level' => 'PAUD / TK',
                'badge' => 'Terakreditasi A',
                'category_type' => 'Sentra & Bermain',
                'logo' => '/images/logo_tkit.png',
                'principal_name' => 'Ani Oktar Yansi, S.Pd.I',
                'principal_title' => 'Kepala KB/TKIT Robbani',
                'principal_photo' => '/images/principals/kepsek-tkit-robbani.webp',
                'desc' => 'Kelompok Bermain & TK Islam Terpadu Terakreditasi A berbasis sentra dan pembiasaan adab islami.'
            ],
            'sdit' => [
                'code' => 'sdit',
                'name' => 'SD IT Robbani',
                'level' => 'Sekolah Dasar',
                'badge' => 'Terakreditasi B',
                'category_type' => 'Fullday School',
                'logo' => '/images/logo_sdit.png',
                'principal_name' => 'Nur Amalia, S.Pd., Gr.',
                'principal_title' => 'Kepala SD IT Robbani',
                'principal_photo' => '/images/principals/kepsek-sdit-robbani.webp',
                'desc' => 'Sekolah Dasar Islam Terpadu Terakreditasi B dengan penguatan Tahfidz Al-Qur\'an, sains, dan karakter.'
            ],
            'smpit' => [
                'code' => 'smpit',
                'name' => 'SMP IT Robbani',
                'level' => 'SMP',
                'badge' => 'Terakreditasi B',
                'category_type' => 'Fullday School',
                'logo' => '/images/logo_smpit.png',
                'principal_name' => 'Tia Wulandari, S.Pd., Gr.',
                'principal_title' => 'Kepala SMP IT Robbani',
                'principal_photo' => '/images/principals/kepsek-smpit-robbani.webp',
                'desc' => 'Sekolah Menengah Pertama Islam Terpadu berstandar JSIT dengan fokus kepemimpinan, tahfidz, dan digital.'
            ],
            'smait' => [
                'code' => 'smait',
                'name' => 'SMA IT Plus Robbani',
                'level' => 'SMA',
                'badge' => 'Tahap Persiapan',
                'category_type' => 'Boarding & Fullday',
                'logo' => '/images/logo_smait.png',
                'principal_name' => 'Fulan',
                'principal_title' => 'Kepala SMA IT Plus Robbani',
                'principal_photo' => '/images/principals/kepsek-smait-gray.svg',
                'desc' => 'Sekolah Menengah Atas Islam Terpadu Plus dengan program unggulan sains, IT, tahfidz, dan persiapan PTN favorit.'
            ],
        ];

        foreach ($unitCodes as $c) {
            $json = SiteSetting::get("unit_profile_{$c}");
            $parsed = $json ? (SiteSetting::decodeCleanJson($json) ?: []) : [];
            $filtered = array_filter($parsed ?? [], fn($v) => !is_null($v) && $v !== '');
            $defaultRow = $unitDefaults[$c];
            $schoolRow = $schoolsMap[$c] ?? null;

            $merged = array_merge($defaultRow, $filtered);

            if (!empty($filtered['description']) && empty($filtered['desc'])) {
                $merged['desc'] = $filtered['description'];
            }
            if (!empty($filtered['akreditasi'])) {
                $merged['badge'] = $filtered['akreditasi'];
            }
            if (empty($filtered['principal_name']) && $schoolRow && !empty($schoolRow->principal_name) && strtolower($schoolRow->principal_name) !== 'coming soon') {
                $merged['principal_name'] = $schoolRow->principal_name;
            }
            if ($c === 'smait') {
                $pNameLower = strtolower(trim((string) ($merged['principal_name'] ?? '')));
                if ($pNameLower === '' || str_contains($pNameLower, 'segera hadir') || str_contains($pNameLower, 'tahap persiapan') || str_contains($pNameLower, 'coming soon') || str_contains($pNameLower, 'ridwan')) {
                    $merged['principal_name'] = 'Fulan';
                }
            }

            $merged['akreditasi'] = $merged['akreditasi'] ?? ($merged['badge'] ?? 'Terakreditasi');
            $merged['badge'] = $merged['akreditasi'];
            $merged['npsn'] = $merged['npsn'] ?? ($schoolRow->npsn ?? '-');
            $merged['students_count'] = $schoolRow ? (int) ($schoolRow->students_count ?? 0) : (int) ($merged['students_count'] ?? 0);
            $merged['employees_count'] = $schoolRow && (int) ($schoolRow->employees_count ?? 0) > 0 ? (int) $schoolRow->employees_count : (int) ($merged['employees_count'] ?? ($c === 'smait' ? 8 : 0));
            $merged['classrooms_count'] = $schoolRow ? (int) ($schoolRow->classrooms_count ?? 0) : (int) ($merged['classrooms_count'] ?? 0);

            $merged['logo'] = $this->resolvePublicImage($merged['logo'] ?? '', $defaultRow['logo']);
            $merged['principal_photo'] = $this->resolveUnifiedPrincipalPhoto($c, $merged['principal_photo'] ?? '');

            $unitProfiles[$c] = $merged;
        }

        return $unitProfiles;
    }

    public function sambutan()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $foundationProfile = $this->getFoundationProfile();
        $recentNews = array_slice($this->getNewsData(), 0, 4);
        return view('school.sambutan', compact('settings', 'headerMenus', 'foundationProfile', 'recentNews'));
    }

    public function visiMisi()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $foundationProfile = $this->getFoundationProfile();
        $recentNews = array_slice($this->getNewsData(), 0, 4);
        return view('school.visi-misi', compact('settings', 'headerMenus', 'foundationProfile', 'recentNews'));
    }

    public function sejarah()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $foundationProfile = $this->getFoundationProfile();
        $sejarahData = $this->getSejarahData();
        $recentNews = array_slice($this->getNewsData(), 0, 4);
        return view('school.sejarah', compact('settings', 'headerMenus', 'foundationProfile', 'sejarahData', 'recentNews'));
    }

    public function pimpinan()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $foundationProfile = $this->getFoundationProfile();
        $unitProfiles = $this->getUnitProfilesSummary();
        $schools = School::withCount(['students', 'employees', 'classrooms'])->where('is_active', true)->get();
        return view('school.pimpinan', compact('settings', 'headerMenus', 'foundationProfile', 'unitProfiles', 'schools'));
    }

    public function unitIndex()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $unitProfiles = $this->getUnitProfilesSummary();
        $allSchoolsList = School::withCount(['students', 'employees', 'classrooms'])->get();
        $schoolsKeyed = $allSchoolsList->keyBy(fn($s) => strtoupper($s->code));
        return view('school.unit-index', compact('settings', 'headerMenus', 'unitProfiles', 'schoolsKeyed'));
    }

    public function galeri(Request $request)
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $galleryList = $this->getGalleryData();
        $activeCategory = $request->query('category', 'all');
        $categories = collect($galleryList)->pluck('category')->filter()->unique()->values()->all();
        return view('school.galeri', compact('settings', 'headerMenus', 'galleryList', 'categories', 'activeCategory'));
    }

    public function video(Request $request)
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $videoList = $this->getVideoData();
        $activeCategory = $request->query('category', 'all');
        $categories = collect($videoList)->pluck('category')->filter()->unique()->values()->all();
        return view('school.video', compact('settings', 'headerMenus', 'videoList', 'categories', 'activeCategory'));
    }

    public function agenda()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $agendaList = $this->getAgendaData();
        $announcementList = $this->getAnnouncementData();
        return view('school.agenda', compact('settings', 'headerMenus', 'agendaList', 'announcementList'));
    }

    public function pengumuman()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $announcementList = $this->getAnnouncementData();
        $agendaList = $this->getAgendaData();
        return view('school.pengumuman', compact('settings', 'headerMenus', 'announcementList', 'agendaList'));
    }

    public function testimoni()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $testimonialList = $this->getTestimonialData();
        return view('school.testimoni', compact('settings', 'headerMenus', 'testimonialList'));
    }

    public function kontak()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $schools = School::where('is_active', true)->get();
        return view('school.kontak', compact('settings', 'headerMenus', 'schools'));
    }

    public function getUnitData($code)
    {
        $cleanCode = strtolower(trim($code));
        if ($cleanCode === 'kbtkit') {
            $cleanCode = 'tkit';
        }
        $schoolCode = $cleanCode;
        $school = School::withCount(['students', 'employees', 'classrooms'])
            ->where('code', strtoupper($cleanCode))
            ->first();

        // Get dynamic unit profile override from SiteSetting if available
        $dynamicUnitSetting = SiteSetting::get("unit_profile_{$cleanCode}");
        $customUnit = $dynamicUnitSetting ? SiteSetting::decodeCleanJson($dynamicUnitSetting) : null;

        if (!$customUnit) {
            $cachePath = database_path('authentic_unit_data.json');
            if (!file_exists($cachePath)) {
                $cachePath = storage_path('app/authentic_unit_data.json');
            }
            if (file_exists($cachePath)) {
                $cachedAll = json_decode(file_get_contents($cachePath), true);
                if (!empty($cachedAll[$cleanCode])) {
                    $customUnit = $cachedAll[$cleanCode];
                }
            }
        }

        $themeTokens = [
            'smpit' => [
                'primary' => '#4338ca',
                'primary_dark' => '#312e81',
                'primary_light' => '#6366f1',
                'electric_blue' => '#2563eb',
                'gold' => '#f59e0b',
                'gold_light' => '#fbbf24',
                'dark' => '#0f172a',
                'dark_container' => '#1e1b4b',
                'nav_gradient' => 'from-indigo-950 via-indigo-900 to-blue-950',
                'hero_gradient' => 'from-indigo-950 via-indigo-900 to-blue-950',
                'badge_bg' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                'badge_pill' => 'bg-indigo-50 text-indigo-700 border border-indigo-200',
                'accent_text' => 'text-indigo-600',
                'btn_primary' => 'bg-indigo-600 hover:bg-indigo-700 text-white',
                'btn_gold' => 'bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 text-slate-950',
                'border_accent' => 'border-indigo-600',
                'bg_light' => 'bg-indigo-50/70',
                'top_bar' => '#0f172a',
            ],
            'tkit' => [
                'primary' => '#f97316',
                'primary_dark' => '#ea580c',
                'primary_light' => '#fb923c',
                'electric_blue' => '#0284c7',
                'secondary' => '#0f766e',
                'gold' => '#f59e0b',
                'gold_light' => '#fde047',
                'dark' => '#0f172a',
                'dark_container' => '#1e293b',
                'nav_gradient' => 'from-orange-600 via-amber-600 to-orange-700',
                'hero_gradient' => 'from-orange-600 via-amber-600 to-orange-700',
                'badge_bg' => 'bg-teal-50 text-teal-800 border-teal-200',
                'badge_pill' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                'accent_text' => 'text-teal-700',
                'btn_primary' => 'bg-orange-600 hover:bg-orange-700 text-white',
                'btn_secondary' => 'bg-teal-700 hover:bg-teal-800 text-white',
                'btn_gold' => 'bg-slate-950 hover:bg-slate-900 text-amber-300 border border-amber-400/40',
                'border_accent' => 'border-teal-500',
                'bg_light' => 'bg-orange-50/60',
                'top_bar' => '#0f172a',
            ],
            'sdit' => [
                'primary' => '#065f46',
                'primary_dark' => '#003828',
                'primary_light' => '#10b981',
                'electric_blue' => '#059669',
                'gold' => '#f59e0b',
                'gold_light' => '#fbbf24',
                'dark' => '#0f172a',
                'dark_container' => '#022c22',
                'nav_gradient' => 'from-stone-950 via-emerald-950 to-teal-950',
                'hero_gradient' => 'from-[#003828] via-[#065f46] to-[#047857]',
                'badge_bg' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'badge_pill' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                'accent_text' => 'text-emerald-600',
                'btn_primary' => 'bg-emerald-700 hover:bg-emerald-800 text-white',
                'btn_gold' => 'bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 text-slate-950',
                'border_accent' => 'border-emerald-600',
                'bg_light' => 'bg-emerald-50/70',
                'top_bar' => '#0f172a',
            ],
            'smait' => [
                'primary' => '#6d28d9',
                'primary_dark' => '#1e1b4b',
                'primary_light' => '#8b5cf6',
                'electric_blue' => '#7c3aed',
                'gold' => '#f59e0b',
                'gold_light' => '#fbbf24',
                'dark' => '#0f172a',
                'dark_container' => '#2e1065',
                'nav_gradient' => 'from-stone-950 via-purple-950 to-indigo-950',
                'hero_gradient' => 'from-[#1e1b4b] via-[#4c1d95] to-[#6d28d9]',
                'badge_bg' => 'bg-purple-100 text-purple-800 border-purple-200',
                'badge_pill' => 'bg-purple-50 text-purple-700 border border-purple-200',
                'accent_text' => 'text-purple-600',
                'btn_primary' => 'bg-purple-700 hover:bg-purple-800 text-white',
                'btn_gold' => 'bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 text-slate-950',
                'border_accent' => 'border-purple-600',
                'bg_light' => 'bg-purple-50/70',
                'top_bar' => '#0f172a',
            ],
        ];

        $unitMap = $this->getDefaultUnitMap($themeTokens);

        $uKey = isset($unitMap[$cleanCode]) ? $cleanCode : 'sdit';
        $defaultInfo = $unitMap[$uKey];

        // Merge custom setting if present
        $info = array_merge($defaultInfo, array_filter($customUnit ?? []));

        $unitStatus = $info['status'] ?? ($cleanCode === 'smait' ? 'BELUM_DIBUKA' : 'AKTIF');
        $hasCustomContent = !empty($customUnit['teachers']) || !empty($customUnit['programs']) || !empty($customUnit['facilities']);

        if ($cleanCode === 'smait' && $unitStatus === 'BELUM_DIBUKA' && !$hasCustomContent) {
            $info['teachers'] = !empty($info['teachers']) ? $info['teachers'] : ($defaultInfo['teachers'] ?? []);
            $info['facilities'] = [];
            $info['ekskul'] = [];
            $info['programs'] = [];
            $info['gallery'] = [];
            $info['videos'] = [];
            $info['agenda'] = [];
            $info['announcements'] = [];
            $info['alumni'] = [];
            $info['prestasi'] = [];
            $info['students_count'] = 0;
            $info['employees_count'] = count($info['teachers']);
            $info['classrooms_count'] = 0;
            $info['status'] = 'BELUM_DIBUKA';
            $info['tagline'] = $info['tagline'] ?? 'Sekolah Menengah Atas Islam Terpadu - Segera Dibuka';
            $pNameCheck = strtolower(trim((string) ($info['principal_name'] ?? '')));
            if ($pNameCheck === '' || str_contains($pNameCheck, 'tahap persiapan') || str_contains($pNameCheck, 'segera hadir') || str_contains($pNameCheck, 'ridwan')) {
                $info['principal_name'] = 'Fulan';
            }
            if (empty($info['principal_photo']) || str_contains($info['principal_photo'], 'logo-robbani') || str_contains($info['principal_photo'], 'avatar-gray-person')) {
                $info['principal_photo'] = '/images/principals/kepsek-smait-gray.svg';
            }
            $info['principal_title'] = $info['principal_title'] ?? 'Kepala SMA IT Plus Robbani';
            $info['principal_greeting'] = $info['principal_greeting'] ?? 'Pendidikan jenjang SMA IT Plus Robbani saat ini sedang dalam tahap persiapan sarana prasarana dan perizinan operasional resmi. Insya Allah segera hadir untuk melahirkan generasi pemimpin bangsa yang Qur\'ani dan berwawasan teknologi global.';
            $info['description'] = $info['description'] ?? 'SMA IT Plus Robbani saat ini dalam tahap persiapan pembukaan dan perizinan operasional. Program pendidikan dirancang untuk mempersiapkan siswa menuju perguruan tinggi unggulan dan penguasaan ilmu syar\'i serta sains teknologi modern.';

            $students = collect([]);
            $teachers = collect([]);
            $classrooms = collect([]);
            $unitNews = collect([]);
            $unitArticles = collect([]);
            $unitFacilities = [];
            $unitEkskul = [];
            $unitGallery = [];
            $unitPrestasi = [];
            $unitVideos = [];
            $unitAgendas = [];
            $unitAnnouncements = [];
            $unitPrograms = [];
            $unitAlumni = [];
        } else {
            foreach (['programs', 'facilities', 'ekskul'] as $key) {
                $userItems = !empty($info[$key]) && is_array($info[$key]) ? $info[$key] : [];
                $defaultItems = $defaultInfo[$key] ?? [];
                if (empty($userItems)) {
                    $info[$key] = $defaultItems;
                    continue;
                }
                foreach ($userItems as $idx => &$uItem) {
                    if (empty($uItem['image']) || str_contains($uItem['image'], 'mockup_desktop')) {
                        $matchedDefault = null;
                        foreach ($defaultItems as $dItem) {
                            if (strtolower(trim($dItem['title'] ?? '')) === strtolower(trim($uItem['title'] ?? ''))) {
                                $matchedDefault = $dItem;
                                break;
                            }
                        }
                        if (!$matchedDefault && isset($defaultItems[$idx])) {
                            $matchedDefault = $defaultItems[$idx];
                        }
                        if ($matchedDefault && !empty($matchedDefault['image'])) {
                            $uItem['image'] = $matchedDefault['image'];
                        }
                    }
                }
                unset($uItem);
                $info[$key] = $userItems;
            }

            // Sanitasi dan validasi foto kepala sekolah & banner (hanya fallback jika file tidak ada di server)
            $defaultKepsekFallback = $defaultInfo['principal_photo'] ?? ($cleanCode === 'smpit' ? '/images/principals/kepsek-smpit-robbani.webp' : '/images/avatar-gray-person.svg');
            $info['principal_photo'] = $this->resolvePublicImage($info['principal_photo'] ?? '', $defaultKepsekFallback);
            $info['hero_bg_image'] = $this->resolvePublicImage($info['hero_bg_image'] ?? '', $defaultInfo['hero_bg_image'] ?? '/uploads/cms/banner-hero.webp');
            $info['hero_image'] = $this->resolvePublicImage($info['hero_image'] ?? '', $defaultInfo['hero_image'] ?? $info['hero_bg_image']);
            $info['campus_photo'] = $this->resolvePublicImage($info['campus_photo'] ?? '', $defaultInfo['campus_photo'] ?? $info['hero_bg_image']);

            if (empty($info['teachers'])) {
                $info['teachers'] = $defaultInfo['teachers'] ?? [];
            } else {
                foreach ($info['teachers'] as &$tcItem) {
                    $p = $tcItem['photo'] ?? '';
                    $resolvedP = $this->resolvePublicImage($p, '');
                    if (empty($resolvedP) || $p === '/images/avatar-gray-person.svg') {
                        $matchedPhoto = null;
                        foreach ($defaultInfo['teachers'] ?? [] as $dTeach) {
                            $cleanD = preg_replace('/[^a-zA-Z]/', '', strtolower($dTeach['name'] ?? ''));
                            $cleanT = preg_replace('/[^a-zA-Z]/', '', strtolower($tcItem['name'] ?? ''));
                            if (!empty($cleanD) && !empty($cleanT) && ($cleanD === $cleanT || str_contains($cleanD, $cleanT) || str_contains($cleanT, $cleanD))) {
                                $matchedPhoto = $dTeach['photo'] ?? null;
                                break;
                            }
                        }
                        if ($matchedPhoto) {
                            $tcItem['photo'] = $matchedPhoto;
                        }
                    }
                }
                unset($tcItem);
            }

            // Sanitasi seluruh referensi /uploads/dewan yang tersisa pada seluruh data info unit (alumni, fasilitas, ekskul, dll)
            array_walk_recursive($info, function (&$val, $key) {
                if (is_string($val) && str_contains($val, 'uploads/dewan')) {
                    $val = '/images/avatar-gray-person.svg';
                }
            });

            $students = Student::where('school_id', $school->id ?? 1)->where(function($q) { $q->where('status', 'aktif')->orWhere('status', 'ACTIVE'); })->take(10)->get();
            $teachers = Employee::where('school_id', $school->id ?? 1)->where('is_active', true)->take(8)->get();
            $classrooms = Classroom::where('school_id', $school->id ?? 1)->with('level')->get();

            // Filter unit news strictly relevant to this unit (Strict Unit Isolation: ZERO LEAK to other units)
            $allUnits = ['tkit', 'sdit', 'smpit', 'smait'];
            $otherUnits = array_values(array_diff($allUnits, [$cleanCode]));

            $isPostForUnit = function($item, $isArticle = false) use ($cleanCode, $otherUnits) {
                $itemUnit = strtolower(trim($item['unit'] ?? ''));
                $itemCat = strtolower(trim($item['category'] ?? ''));
                $itemTitle = strtolower(trim($item['title'] ?? ''));

                // 1. STRICT EXCLUSION: If explicitly belonging to another unit, REJECT!
                foreach ($otherUnits as $ou) {
                    if ($itemUnit === $ou) {
                        return false;
                    }
                    if (str_contains($itemCat, $ou)) {
                        return false;
                    }
                    if (str_contains($itemTitle, $ou) && !str_contains($itemTitle, $cleanCode)) {
                        return false;
                    }
                }

                // 2. STRICT INCLUSION: Matches current unit
                if ($itemUnit === $cleanCode) {
                    return true;
                }
                if ($cleanCode === 'tkit' && ($itemUnit === 'kbtkit' || $itemUnit === 'paud')) {
                    return true;
                }
                if (str_contains($itemCat, $cleanCode) || str_contains($itemCat, 'khusus ' . $cleanCode)) {
                    return true;
                }
                if ($cleanCode === 'tkit' && (str_contains($itemCat, 'kbtkit') || str_contains($itemCat, 'paud'))) {
                    return true;
                }
                if (str_contains($itemTitle, $cleanCode)) {
                    return true;
                }

                // 3. For Articles: General yayasan articles (not belonging to any other unit) can also enrich the collection
                if ($isArticle && ($itemUnit === 'yayasan' || empty($itemUnit))) {
                    return true;
                }

                return false;
            };

            // Filter unit news strictly relevant to this unit (No leakage to other units)
            $allNews = $this->getNewsData();
            $unitNews = collect($allNews)->filter(fn($item) => $isPostForUnit($item, false))->values()->take(24);

            // Filter unit articles strictly relevant to this unit (No leakage to other units)
            $allArticles = $this->getArticleData();
            $unitArticles = collect($allArticles)->filter(fn($item) => $isPostForUnit($item, true))->values();
            // Sort unit-specific articles to the top
            $unitArticles = $unitArticles->sort(function($a, $b) use ($cleanCode) {
                $aIsUnit = strtolower($a['unit'] ?? '') === $cleanCode;
                $bIsUnit = strtolower($b['unit'] ?? '') === $cleanCode;
                if ($aIsUnit && !$bIsUnit) return -1;
                if (!$aIsUnit && $bIsUnit) return 1;
                $tA = isset($a['timestamp']) ? (int)$a['timestamp'] : strtotime($a['date'] ?? 'now');
                $tB = isset($b['timestamp']) ? (int)$b['timestamp'] : strtotime($b['date'] ?? 'now');
                return $tB <=> $tA;
            })->values()->take(24);

            $unitFacilities = !empty($info['facilities']) ? $info['facilities'] : ($defaultInfo['facilities'] ?? $this->getFacilityData());
            $unitEkskul = !empty($info['ekskul']) ? $info['ekskul'] : ($defaultInfo['ekskul'] ?? []);
            $unitGallery = !empty($info['gallery']) ? $info['gallery'] : $this->getGalleryData();

            // Auto-sanitize and map all gallery images (resolve old domain / wp-content to authentic local files)
            if (!empty($unitGallery) && is_array($unitGallery)) {
                foreach ($unitGallery as &$gItem) {
                    $img = $gItem['image'] ?? '';
                    if (str_contains($img, 'smp.sitrobbani.sch.id') || str_contains($img, 'wp-content')) {
                        if (str_contains($img, 'IMG20240709')) $img = '/uploads/media/galeri_smp_img20240709083223-1-scaled_18e51f78.jpg';
                        elseif (str_contains($img, 'IMG20240819')) $img = '/uploads/media/galeri_smp_img20240819131517-1-scaled_6693d6a7.jpg';
                        elseif (str_contains($img, 'IMG20240830')) $img = '/uploads/media/galeri_smp_img20240830115113-scaled_4b8bbb17.jpg';
                        elseif (str_contains($img, 'IMG20240913')) $img = '/uploads/media/galeri_smp_img20240913142927-scaled_6d212e97.jpg';
                        elseif (str_contains($img, 'IMG20241024')) $img = '/uploads/media/galeri_smp_img20241024073409-scaled_360d42b0.jpg';
                        elseif (str_contains($img, 'IMG20241119')) $img = '/uploads/media/galeri_smp_img20241119102223-scaled_788f1986.jpg';
                        elseif (str_contains($img, 'IMG20250226')) $img = '/uploads/media/galeri_smp_img20250226092613-scaled_86fe2c73.jpg';
                        elseif (str_contains($img, 'IMG20250712')) $img = '/uploads/media/galeri_smp_img-20250712-wa0025-scaled_a6d2e632.jpg';
                        elseif (str_contains($img, 'IMG20250714')) $img = '/uploads/media/galeri_smp_img20250714090512-scaled_70a95c33.jpg';
                        elseif (str_contains($img, 'IMG20250814')) $img = '/uploads/media/galeri_smp_img20250814080012-scaled_eb376144.jpg';
                        elseif (str_contains($img, 'IMG20250910')) $img = '/uploads/media/galeri_smp_img20250910081523-scaled_38c36439.jpg';
                        elseif (str_contains($img, 'IMG20251030')) $img = '/uploads/media/galeri_smp_img20251030093609-scaled_d6c0aa6f.jpg';
                        elseif (str_contains($img, 'IMG20251101') || str_contains($img, 'IMG_20251031')) $img = '/uploads/media/galeri_smp_img-20251101-wa0001_f6624ecd.jpg';
                        elseif (str_contains($img, 'IMG20251119')) $img = '/uploads/media/galeri_smp_img-20251119-wa0023-scaled_c470b004.jpg';
                        elseif (str_contains($img, 'IMG20251212')) $img = '/uploads/media/galeri_smp_img20251212085127-1-scaled_6c7e442e.jpg';
                        elseif (str_contains($img, 'IMG20260128') || str_contains($img, 'Genius-IPS')) $img = '/uploads/media/galeri_smp_img-20260128-wa0008_89754da8.jpg';
                        elseif (str_contains($img, 'IMG20260212') || str_contains($img, 'IMG20260213')) $img = '/uploads/media/galeri_smp_img20260212201615-scaled_715417cd.jpg';
                        elseif (str_contains($img, 'IMG20260312') || str_contains($img, 'IMG20260313')) $img = '/uploads/media/galeri_smp_img-20260312-wa0029-scaled_052d1bbb.jpg';
                        elseif (str_contains($img, 'IMG20260415')) $img = '/uploads/media/galeri_smp_img20260415095059-scaled_939caba2.jpg';
                        elseif (str_contains($img, 'IMG20260713') || str_contains($img, 'IMG20260717')) $img = '/uploads/media/galeri_smp_img-20260713-wa0032-scaled_b6afa939.jpg';
                        elseif (str_contains($img, 'whatsapp')) $img = '/uploads/media/galeri_smp_whatsapp-image-2024-12-16-at-102821-2-scaled_61034194.jpeg';
                        else $img = '/uploads/media/galeri_smp_img20240709083223-1-scaled_18e51f78.jpg';
                        $gItem['image'] = $img;
                    }
                }
                unset($gItem);
                $info['gallery'] = $unitGallery;
            }
            $unitPrestasi = !empty($info['prestasi']) ? $info['prestasi'] : ($defaultInfo['prestasi'] ?? []);

            $unitVideos = $info['videos'] ?? [];
            if (empty($unitVideos)) {
                $globalVideos = $this->getVideoData();
                $unitVideos = array_map(function($v) {
                    $ytId = $v['youtube_id'] ?? $v['embed_id'] ?? '';
                    if (empty($ytId) && !empty($v['url'])) {
                        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $v['url'], $match)) {
                            $ytId = $match[1];
                        }
                    }
                    $thumb = !empty($ytId) ? "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg" : ($v['thumbnail'] ?? $v['image'] ?? '/images/mockup_desktop_4.png');
                    return [
                        'title' => $v['title'],
                        'url' => !empty($ytId) ? 'https://www.youtube.com/watch?v=' . $ytId : ($v['url'] ?? 'https://youtube.com'),
                        'embed_id' => $ytId,
                        'thumbnail' => $thumb,
                        'image' => $thumb,
                        'date' => $v['date'] ?? 'Dokumentasi Video Resmi',
                        'desc' => $v['desc'] ?? $v['title']
                    ];
                }, $globalVideos);
            } else {
                $unitVideos = array_map(function($v) {
                    $ytId = $v['embed_id'] ?? $v['youtube_id'] ?? '';
                    if (empty($ytId) && !empty($v['url'])) {
                        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $v['url'], $match)) {
                            $ytId = $match[1];
                        }
                    }
                    $thumb = !empty($ytId) ? "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg" : ($v['thumbnail'] ?? $v['image'] ?? '/images/mockup_desktop_4.png');
                    $v['embed_id'] = $ytId;
                    $v['thumbnail'] = $thumb;
                    $v['image'] = $thumb;
                    return $v;
                }, $unitVideos);
            }

            $xmlData = $this->getXmlUnitEventsAndAnnouncements($cleanCode);
            
            $unitAgendas = !empty($info['agenda']) ? $info['agenda'] : $xmlData['agenda'];
            if (empty($unitAgendas)) {
                $allAgendas = $this->getAgendaData();
                $unitAgendas = array_map(function($ag) {
                    return [
                        'title' => $ag['title'],
                        'date_day' => $ag['date_day'] ?? '25',
                        'date_month' => $ag['date_month'] ?? 'AGU',
                        'date' => ($ag['date_day'] ?? '25') . ' ' . ($ag['date_month'] ?? 'AGU') . ' ' . ($ag['year'] ?? '2026'),
                        'time' => $ag['time'] ?? '08:00 WIB',
                        'location' => $ag['location'] ?? 'Kampus Sekolah',
                        'desc' => $ag['category'] ?? 'Kegiatan Terjadwal Unit'
                    ];
                }, $allAgendas);
            } else {
                foreach ($unitAgendas as &$agItem) {
                    if (empty($agItem['date_day'])) {
                        $agItem['date_day'] = '15';
                    }
                    if (empty($agItem['date_month'])) {
                        $agItem['date_month'] = 'AGU';
                    }
                }
                unset($agItem);
            }

            $unitAnnouncements = !empty($info['announcements']) ? $info['announcements'] : $xmlData['announcements'];
            if (empty($unitAnnouncements)) {
                $allAnnouncements = $this->getAnnouncementData();
                $unitAnnouncements = array_map(function($an) {
                    return [
                        'title' => $an['title'],
                        'date' => $an['date'] ?? '17 Agustus 2026',
                        'category' => $an['category'] ?? 'Pengumuman Resmi',
                        'summary' => $an['summary'] ?? '',
                        'link' => $an['link'] ?? route('school.berita')
                    ];
                }, $allAnnouncements);
            }

            $unitPrograms = !empty($info['programs']) ? $info['programs'] : ($defaultInfo['programs'] ?? $defaultInfo['ekskul'] ?? $unitEkskul);
            $unitAlumni = !empty($info['alumni']) ? $info['alumni'] : [];
        }

        // Sanitasi global seluruh referensi /uploads/dewan yang tersisa pada seluruh data info unit (termasuk SMA IT Plus)
        array_walk_recursive($info, function (&$val, $key) {
            if (is_string($val) && str_contains($val, 'uploads/dewan')) {
                $val = '/images/avatar-gray-person.svg';
            }
        });
        if ($cleanCode === 'smait') {
            $pNameNorm = strtolower(trim((string) ($info['principal_name'] ?? '')));
            if ($pNameNorm === '' || str_contains($pNameNorm, 'tahap persiapan') || str_contains($pNameNorm, 'segera hadir') || str_contains($pNameNorm, 'ridwan')) {
                $info['principal_name'] = 'Fulan';
            }
            if (empty($info['teachers']) || !is_array($info['teachers'])) {
                $info['teachers'] = $defaultInfo['teachers'] ?? [];
            } else {
                foreach ($info['teachers'] as &$smaTc) {
                    $smaTcName = strtolower(trim((string) ($smaTc['name'] ?? '')));
                    if ($smaTcName === '' || str_contains($smaTcName, 'ridwan') || str_contains($smaTcName, 'abdullah') || str_contains($smaTcName, 'farhan')) {
                        $smaTc['name'] = 'Fulan';
                    }
                    if (empty($smaTc['photo']) || !str_contains((string) $smaTc['photo'], 'kepsek_custom_')) {
                        $smaTc['photo'] = '/images/principals/kepsek-smait-gray.svg?v=2';
                    }
                }
                unset($smaTc);
            }
        }
        $info['principal_photo'] = $this->resolveUnifiedPrincipalPhoto($cleanCode, $info['principal_photo'] ?? '');

        $principalNameMatchMap = [
            'tkit' => 'ani oktar',
            'sdit' => 'nur amalia',
            'smpit' => 'tia wulandari',
        ];
        if (isset($principalNameMatchMap[$cleanCode]) && !empty($info['teachers']) && is_array($info['teachers'])) {
            $needle = $principalNameMatchMap[$cleanCode];
            foreach ($info['teachers'] as &$uTc) {
                $tcLower = strtolower(trim((string) ($uTc['name'] ?? '')));
                if (str_contains($tcLower, $needle)) {
                    $uTc['photo'] = $this->resolveUnifiedPrincipalPhoto($cleanCode, $uTc['photo'] ?? '');
                }
            }
            unset($uTc);
        }

        if ($school) {
            $school->name = $info['name'];
            $school->npsn = $info['npsn'];
            $school->principal_name = $info['principal_name'];
            $school->description = $info['description'];
            $school->phone = $info['phone'];
        } else {
            $school = (object) [
                'id' => 1,
                'name' => $info['name'],
                'code' => $info['code'],
                'npsn' => $info['npsn'],
                'principal_name' => $info['principal_name'],
                'description' => $info['description'],
                'phone' => $info['phone'],
                'students_count' => $info['students_count'],
                'employees_count' => $info['employees_count'],
                'classrooms_count' => $info['classrooms_count'],
                'programs' => $info['programs'],
            ];
        }

        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();

        $currentHost = request()->getHost();
        $subdomains = ['tk', 'tkit', 'sd', 'sdit', 'smp', 'smpit', 'sma', 'smait', 'spmb'];
        $parts = explode('.', $currentHost);
        if (count($parts) >= 3 && in_array(strtolower($parts[0]), $subdomains)) {
            array_shift($parts);
            $portalUrl = request()->getScheme() . '://' . implode('.', $parts);
        } elseif (str_contains($currentHost, 'sitrobbani.sch.id')) {
            $portalUrl = 'https://sitrobbani.sch.id';
        } else {
            $portalUrl = config('app.url') ?: route('home');
        }

        $unitPrograms = !empty($info['programs']) ? $info['programs'] : ($defaultInfo['programs'] ?? $defaultInfo['ekskul'] ?? $unitEkskul);
        $unitAlumni = !empty($info['alumni']) ? $info['alumni'] : [];
        $unitDownloads = !empty($info['downloads']) && is_array($info['downloads']) ? $info['downloads'] : ($defaultInfo['downloads'] ?? $this->getDefaultDownloads());
        $unitEbooks = !empty($info['ebooks']) && is_array($info['ebooks']) ? $info['ebooks'] : ($defaultInfo['ebooks'] ?? $this->getDefaultEbooks($cleanCode));
        $spmbSettings = $this->getSpmbSettings();

        return compact(
            'school', 'info', 'students', 'teachers', 'classrooms', 'settings', 'headerMenus',
            'unitNews', 'unitArticles', 'unitFacilities', 'unitEkskul', 'unitGallery', 'unitVideos', 'unitAgendas', 'unitAnnouncements', 'unitPrestasi',
            'unitPrograms', 'unitAlumni', 'unitDownloads', 'unitEbooks',
            'schoolCode', 'portalUrl', 'spmbSettings'
        );
    }

    public function unitProfile($code)
    {
        $page = request()->query('page');
        if ($page === 'visi-misi' || $page === 'visi_misi' || $page === 'visi-dan-misi') {
            return $this->unitVisiMisiPage($code);
        }
        if ($page === 'sambutan' || $page === 'sambutan-kepala-sekolah') {
            return $this->unitSambutanPage($code);
        }
        if ($page === 'sejarah') {
            return $this->unitSejarahPage($code);
        }
        if ($page === 'profil' || $page === 'tentang-kami') {
            return $this->unitProfilPage($code);
        }
        if ($page === 'dewan-guru' || $page === 'guru') {
            return $this->unitDewanGuruPage($code);
        }
        if ($page === 'fasilitas') {
            return $this->unitFasilitasPage($code);
        }
        if ($page === 'program-unggulan' || $page === 'program') {
            return $this->unitProgramUnggulanPage($code);
        }
        if ($page === 'struktur-organisasi' || $page === 'struktur') {
            return $this->unitStrukturOrganisasiPage($code);
        }
        if ($page === 'agenda') {
            return $this->unitAgendaPage($code);
        }
        if ($page === 'pengumuman') {
            return $this->unitPengumumanPage($code);
        }
        if ($page === 'galeri') {
            return $this->unitGaleriPage($code);
        }
        if ($page === 'video') {
            return $this->unitVideoPage($code);
        }
        if ($page === 'download') {
            return $this->unitDownloadPage($code);
        }
        if ($page === 'e-book' || $page === 'ebook') {
            return $this->unitEbookPage($code);
        }
        if ($page === 'hymne-mars' || $page === 'mars') {
            return $this->unitHymneMarsPage($code);
        }
        if ($page === 'logo') {
            return $this->unitLogoPage($code);
        }
        if ($page === 'layanan' || $page === 'layanan-terpadu') {
            return $this->unitLayananPage($code);
        }
        if ($page === 'izin-sekolah' || $page === 'layanan/kunjungan' || $page === 'kunjungan') {
            return $this->unitLayananKunjunganPage($code);
        }
        if ($page === 'permohonan-kerja-sama' || $page === 'layanan/kerjasama' || $page === 'kerjasama') {
            return $this->unitLayananKerjasamaPage($code);
        }
        if ($page === 'sewa-barang' || $page === 'layanan/sewa' || $page === 'sewa') {
            return $this->unitLayananSewaPage($code);
        }
        if ($page === 'hubungi' || $page === 'kontak') {
            return $this->unitHubungiPage($code);
        }
        if ($page === 'testimoni' || $page === 'testimonial') {
            return $this->unitTestimoniPage($code);
        }
        if ($page === 'artikel' || $page === 'berita') {
            return $this->unitArtikelPage($code);
        }

        $data = $this->getUnitData($code);
        return view('school.unit.home', $data);
    }

    public function unitProfilPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.profil', $data);
    }

    public function unitVisiMisiPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.visi-misi', $data);
    }

    public function unitSambutanPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.sambutan', $data);
    }

    public function unitSejarahPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.sejarah', $data);
    }

    public function unitDewanGuruPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.dewan-guru', $data);
    }

    public function unitFasilitasPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.fasilitas', $data);
    }

    public function unitProgramUnggulanPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.program-unggulan', $data);
    }

    public function unitStrukturOrganisasiPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.struktur-organisasi', $data);
    }

    public function unitAgendaPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.agenda', $data);
    }

    public function unitPengumumanPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.pengumuman', $data);
    }

    public function unitGaleriPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.galeri', $data);
    }

    public function unitVideoPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.video', $data);
    }

    public function unitDownloadPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.download', $data);
    }

    public function unitEbookPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.e-book', $data);
    }

    public function unitHymneMarsPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.hymne-mars', $data);
    }

    public function unitLogoPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.logo', $data);
    }

    public function unitLayananPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.layanan', $data);
    }

    public function unitLayananKunjunganPage($code)
    {
        $data = $this->getUnitData($code);
        $activeTab = 'kunjungan';
        return view('school.unit.layanan.kunjungan', array_merge($data, compact('activeTab')));
    }

    public function unitLayananKerjasamaPage($code)
    {
        $data = $this->getUnitData($code);
        $activeTab = 'kerjasama';
        return view('school.unit.layanan.kerjasama', array_merge($data, compact('activeTab')));
    }

    public function unitLayananSewaPage($code)
    {
        $data = $this->getUnitData($code);
        $activeTab = 'sewa';
        return view('school.unit.layanan.sewa', array_merge($data, compact('activeTab')));
    }

    public function unitHubungiPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.hubungi', $data);
    }

    public function unitTestimoniPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.testimoni', $data);
    }

    public function unitArtikelPage($code)
    {
        $data = $this->getUnitData($code);
        return view('school.unit.artikel', $data);
    }

    public function beritaIndex(\Illuminate\Http\Request $request)
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $newsList = $this->getNewsData();
        $activeCategory = strtolower($request->query('category') ?? $request->query('unit') ?? 'all');
        return view('school.berita.index', compact('settings', 'headerMenus', 'newsList', 'activeCategory'));
    }

    public function beritaShow($slug)
    {
        $settings = $this->getSettings();
        $newsList = $this->getNewsData();
        $news = collect($newsList)->firstWhere('slug', $slug);

        if (!$news) {
            $news = collect($newsList)->first(function($item) use ($slug) {
                return \Illuminate\Support\Str::slug($item['title'] ?? '') === $slug;
            });
        }

        if (!$news) {
            $articleList = $this->getArticleData();
            $news = collect($articleList)->firstWhere('slug', $slug)
                ?? collect($articleList)->first(fn($item) => \Illuminate\Support\Str::slug($item['title'] ?? '') === $slug);
        }

        if (!$news) {
            abort(404, 'Berita tidak ditemukan.');
        }

        $recentNews = collect($newsList)->where('slug', '!=', $news['slug'])->take(4);
        $announcementList = $this->getAnnouncementData();
        $agendaList = $this->getAgendaData();
        $headerMenus = $this->getHeaderMenus();

        $canonicalSlug = $news['slug'] ?? \Illuminate\Support\Str::slug($news['title'] ?? $slug);
        $comments = collect();
        $commentsCount = 0;
        if (\Illuminate\Support\Facades\Schema::hasTable('post_comments')) {
            $comments = \App\Models\PostComment::with(['replies' => fn($q) => $q->where('is_approved', true)])
                ->where('post_slug', $canonicalSlug)
                ->whereNull('parent_id')
                ->where('is_approved', true)
                ->latest()
                ->get();
            $commentsCount = \App\Models\PostComment::where('post_slug', $canonicalSlug)
                ->where('is_approved', true)
                ->count();
        }

        return view('school.berita.show', compact('settings', 'news', 'recentNews', 'announcementList', 'agendaList', 'headerMenus', 'comments', 'commentsCount', 'canonicalSlug'));
    }

    /**
     * Dynamic XML Sitemap Generator for Googlebot & Search Engine Crawlers
     */
    public function sitemapXml()
    {
        $baseUrl = rtrim(config('app.url', url('/')), '/');
        $newsList = $this->getNewsData();
        $articleList = $this->getArticleData();
        $schools = School::where('is_active', true)->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        // Static core routes
        $staticRoutes = [
            ['loc' => $baseUrl . '/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => $baseUrl . '/profil', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl . '/berita', 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => $baseUrl . '/artikel', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl . '/fasilitas', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl . '/spmb', 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => $baseUrl . '/ppdb', 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl . '/e-spp', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl . '/sales', 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        // Unit profile routes
        foreach (['tkit', 'sdit', 'smpit', 'smait'] as $u) {
            $staticRoutes[] = [
                'loc' => $baseUrl . '/unit/' . $u,
                'priority' => '0.85',
                'changefreq' => 'weekly'
            ];
        }

        foreach ($staticRoutes as $r) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($r['loc'], ENT_XML1) . "</loc>\n";
            $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
            $xml .= "    <changefreq>" . $r['changefreq'] . "</changefreq>\n";
            $xml .= "    <priority>" . $r['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        // Dynamic News URLs
        foreach ($newsList as $item) {
            $slug = $item['slug'] ?? \Illuminate\Support\Str::slug($item['title'] ?? '');
            if (!$slug) continue;
            
            $url = $baseUrl . '/berita/' . $slug;
            $rawDate = $item['date'] ?? null;
            $lastmod = date('Y-m-d');
            if ($rawDate && strtotime($rawDate)) {
                $lastmod = date('Y-m-d', strtotime($rawDate));
            }

            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($url, ENT_XML1) . "</loc>\n";
            $xml .= "    <lastmod>" . $lastmod . "</lastmod>\n";
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.80</priority>\n";
            if (!empty($item['image'])) {
                $imgUrl = str_starts_with($item['image'], 'http') ? $item['image'] : $baseUrl . $item['image'];
                $xml .= "    <image:image>\n";
                $xml .= "      <image:loc>" . htmlspecialchars($imgUrl, ENT_XML1) . "</image:loc>\n";
                $xml .= "      <image:title>" . htmlspecialchars($item['title'] ?? '', ENT_XML1) . "</image:title>\n";
                $xml .= "    </image:image>\n";
            }
            $xml .= "  </url>\n";
        }

        // Dynamic Islamic Article URLs
        foreach ($articleList as $art) {
            $slug = $art['slug'] ?? \Illuminate\Support\Str::slug($art['title'] ?? '');
            if (!$slug) continue;
            
            $url = $baseUrl . '/artikel/' . $slug;
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($url, ENT_XML1) . "</loc>\n";
            $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.70</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'X-Robots-Tag' => 'noindex'
        ]);
    }

    /**
     * Dynamic Robots.txt Handler
     */
    public function robotsTxt()
    {
        $baseUrl = rtrim(config('app.url', url('/')), '/');
        
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /login\n";
        $content .= "Disallow: /up\n";
        $content .= "Disallow: /scratch/\n";
        $content .= "\n";
        $content .= "Sitemap: {$baseUrl}/sitemap.xml\n";

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=utf-8'
        ]);
    }

    /**
     * WordPress Legacy 301 Permanent Redirect Handler to Preserve SEO Traffic
     */
    public function handleWordPressLegacyRedirect(Request $request, $p1 = null, $p2 = null, $p3 = null, $p4 = null)
    {
        $newsList = $this->getNewsData();
        
        // Match slug from any parameter
        $possibleSlugs = array_filter([$p4, $p3, $p2, $p1]);
        $slugToMatch = end($possibleSlugs);

        // 1. Check legacy query string `?p=123` or `?page_id=123`
        if ($request->has('p') || $request->has('page_id')) {
            $postParam = $request->query('p') ?? $request->query('page_id');
            // If post matches by ID or title keyword
            return redirect()->route('school.berita', [], 301);
        }

        // 2. Check legacy category route `/category/{cat}`
        if ($p1 === 'category' && $p2) {
            return redirect()->route('school.berita', ['category' => $p2], 301);
        }

        // 3. Check legacy tag route `/tag/{tag}`
        if ($p1 === 'tag' && $p2) {
            return redirect()->route('school.berita', ['tag' => $p2], 301);
        }

        // 4. Try matching slug against imported news items
        if ($slugToMatch) {
            $cleanSlug = \Illuminate\Support\Str::slug(rtrim($slugToMatch, '/'));
            $matched = collect($newsList)->first(function($item) use ($cleanSlug) {
                return ($item['slug'] ?? '') === $cleanSlug || \Illuminate\Support\Str::slug($item['title'] ?? '') === $cleanSlug;
            });

            if ($matched) {
                return redirect()->route('school.berita.show', $matched['slug'], 301);
            }
        }

        // Fallback to berita index with 301 permanent redirect
        return redirect()->route('school.berita', [], 301);
    }

    public function artikelIndex(Request $request)
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $articleList = $this->getArticleData();
        $activeCategory = strtolower($request->query('category') ?? $request->query('unit') ?? 'all');
        return view('school.artikel.index', compact('settings', 'headerMenus', 'articleList', 'activeCategory'));
    }

    public function artikelShow($slug)
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $articleList = $this->getArticleData();
        $article = collect($articleList)->firstWhere('slug', $slug)
            ?? collect($articleList)->first(fn($item) => \Illuminate\Support\Str::slug($item['title'] ?? '') === $slug);

        if (!$article) {
            $newsList = $this->getNewsData();
            $article = collect($newsList)->firstWhere('slug', $slug)
                ?? collect($newsList)->first(fn($item) => \Illuminate\Support\Str::slug($item['title'] ?? '') === $slug);
        }

        if (!$article) {
            abort(404, 'Artikel tidak ditemukan.');
        }

        $recentArticles = collect($articleList)->where('slug', '!=', $article['slug'])->take(3);

        $canonicalSlug = $article['slug'] ?? \Illuminate\Support\Str::slug($article['title'] ?? $slug);
        $comments = collect();
        $commentsCount = 0;
        if (\Illuminate\Support\Facades\Schema::hasTable('post_comments')) {
            $comments = \App\Models\PostComment::with(['replies' => fn($q) => $q->where('is_approved', true)])
                ->where('post_slug', $canonicalSlug)
                ->whereNull('parent_id')
                ->where('is_approved', true)
                ->latest()
                ->get();
            $commentsCount = \App\Models\PostComment::where('post_slug', $canonicalSlug)
                ->where('is_approved', true)
                ->count();
        }

        return view('school.artikel.show', compact('settings', 'headerMenus', 'article', 'recentArticles', 'comments', 'commentsCount', 'canonicalSlug'));
    }

    public function storePostComment(Request $request, string $slug)
    {
        // Honeypot check against automated spam bots
        if ($request->filled('website_hp')) {
            return redirect()->back()->with('comment_success', 'Terima kasih, komentar Anda telah diterima.');
        }

        $rateKey = 'post-comment:' . $request->ip();
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($rateKey, 6)) {
            return redirect()->to(url()->previous() . '#komentar')
                ->with('comment_error', 'Terlalu banyak pengiriman komentar dalam waktu singkat. Silakan tunggu 1 menit.');
        }
        \Illuminate\Support\Facades\RateLimiter::hit($rateKey, 60);

        $validated = $request->validate([
            'author_name' => 'required|string|min:2|max:80',
            'author_email' => 'nullable|email|max:120',
            'author_role' => 'nullable|string|in:Wali Murid,Murid,Alumni,Pendidik,Masyarakat Umum',
            'parent_id' => 'nullable|integer',
            'body' => 'required|string|min:3|max:1200',
        ]);

        // Verify the post slug actually exists in News or Articles
        $allPosts = array_merge($this->getNewsData(), $this->getArticleData());
        $matchedPost = collect($allPosts)->first(function ($item) use ($slug) {
            $itemSlug = $item['slug'] ?? \Illuminate\Support\Str::slug($item['title'] ?? '');
            return $itemSlug === $slug;
        });

        if (!$matchedPost) {
            abort(404, 'Konten berita atau artikel tidak ditemukan.');
        }

        $canonicalSlug = $matchedPost['slug'] ?? \Illuminate\Support\Str::slug($matchedPost['title'] ?? $slug);
        $cleanName = trim(preg_replace('/\s+/', ' ', strip_tags($validated['author_name'])) ?? '');
        $cleanBody = trim(strip_tags($validated['body']));
        if ($cleanName === '' || mb_strlen($cleanBody) < 3) {
            return redirect()->to(url()->previous() . '#komentar')
                ->with('comment_error', 'Nama dan isi komentar wajib diisi dengan benar.');
        }

        $parentId = null;
        if (!empty($validated['parent_id'])) {
            $parentComment = \App\Models\PostComment::where('id', (int) $validated['parent_id'])
                ->where('post_slug', $canonicalSlug)
                ->whereNull('parent_id')
                ->where('is_approved', true)
                ->first();
            if ($parentComment) {
                $parentId = $parentComment->id;
            }
        }

        // Hold suspicious link-heavy spam for admin moderation
        $lowerBody = strtolower($cleanBody);
        $linkCount = substr_count($lowerBody, 'http://') + substr_count($lowerBody, 'https://') + substr_count($lowerBody, 'www.');
        $spamPatterns = ['slot', 'gacor', 'casino', 'poker', 'togel', 'viagra', 'crypto airdrop'];
        $hasSpamWord = false;
        foreach ($spamPatterns as $sp) {
            if (str_contains($lowerBody, $sp)) {
                $hasSpamWord = true;
                break;
            }
        }
        $isApproved = ($linkCount <= 1) && !$hasSpamWord;

        $isArticle = str_contains($request->path(), 'artikel/');
        \App\Models\PostComment::create([
            'post_slug' => $canonicalSlug,
            'post_title' => $matchedPost['title'] ?? $canonicalSlug,
            'post_type' => $isArticle ? 'artikel' : 'berita',
            'unit_code' => strtolower($matchedPost['unit'] ?? 'yayasan'),
            'parent_id' => $parentId,
            'author_name' => $cleanName,
            'author_email' => $validated['author_email'] ?? null,
            'author_role' => $validated['author_role'] ?? 'Masyarakat Umum',
            'body' => $cleanBody,
            'is_approved' => $isApproved,
            'is_admin_reply' => false,
            'ip_hash' => hash_hmac('sha256', (string) $request->ip(), (string) config('app.key')),
        ]);

        $msg = $isApproved
            ? 'Terima kasih, komentar Anda berhasil dipublikasikan.'
            : 'Terima kasih, komentar Anda telah dikirim dan sedang menunggu peninjauan admin.';

        return redirect()->to(url()->previous() . '#komentar')->with('comment_success', $msg);
    }

    public function fasilitas()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $facilityList = $this->getFacilityData();
        return view('school.fasilitas', compact('settings', 'headerMenus', 'facilityList'));
    }

    public function layanan(Request $request)
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $facilityList = $this->getFacilityData();
        $activeTab = $request->query('tab', 'portal');
        return view('school.layanan.index', compact('settings', 'headerMenus', 'facilityList', 'activeTab'));
    }

    public function layananKunjungan()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $facilityList = $this->getFacilityData();
        $activeTab = 'kunjungan';
        return view('school.layanan.index', compact('settings', 'headerMenus', 'facilityList', 'activeTab'));
    }

    public function storeLayananKunjungan(Request $request, $code = null)
    {
        $rateKey = 'public-service:' . $request->ip();
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($rateKey, 10)) {
            return redirect()->back()->with('error', 'Terlalu banyak pengiriman permohonan. Silakan tunggu 1 menit.');
        }
        \Illuminate\Support\Facades\RateLimiter::hit($rateKey, 60);

        $request->validate([
            'instansi' => 'required|string|max:255',
            'nama_pemohon' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:50',
            'tgl_kunjungan' => 'required|date',
            'jumlah_peserta' => 'required|integer|min:1',
            'tujuan' => 'required|string|max:2000',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $docPath = null;
        if ($request->hasFile('file_dokumen')) {
            $docPath = $request->file('file_dokumen')->store('layanan_kunjungan', 'public');
        }

        \App\Models\PublicServiceRequest::create([
            'request_type' => 'kunjungan',
            'institution_name' => $request->instansi,
            'applicant_name' => $request->nama_pemohon,
            'email' => $request->email,
            'phone_number' => $request->no_hp,
            'event_date' => $request->tgl_kunjungan,
            'participants_count' => $request->jumlah_peserta,
            'facility_or_type' => 'Kunjungan & Studi Banding' . ($code ? ' - Unit ' . strtoupper($code) : ''),
            'purpose_description' => $request->tujuan,
            'document_path' => $docPath,
            'status' => 'PENDING',
        ]);

        return redirect()->back()->with('success', 'Permohonan Izin Kunjungan Sekolah berhasil dikirim! Tim Humas akan menghubungi Anda melalui WhatsApp/Email.');
    }

    public function layananKerjasama()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $facilityList = $this->getFacilityData();
        $activeTab = 'kerjasama';
        return view('school.layanan.index', compact('settings', 'headerMenus', 'facilityList', 'activeTab'));
    }

    public function storeLayananKerjasama(Request $request, $code = null)
    {
        $rateKey = 'public-service:' . $request->ip();
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($rateKey, 10)) {
            return redirect()->back()->with('error', 'Terlalu banyak pengiriman permohonan. Silakan tunggu 1 menit.');
        }
        \Illuminate\Support\Facades\RateLimiter::hit($rateKey, 60);

        $request->validate([
            'nama_lembaga' => 'required|string|max:255',
            'nama_kontak' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:50',
            'jenis_kerjasama' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:3000',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $docPath = null;
        if ($request->hasFile('file_dokumen')) {
            $docPath = $request->file('file_dokumen')->store('layanan_kerjasama', 'public');
        }

        \App\Models\PublicServiceRequest::create([
            'request_type' => 'kerjasama',
            'institution_name' => $request->nama_lembaga,
            'applicant_name' => $request->nama_kontak,
            'email' => $request->email,
            'phone_number' => $request->no_hp,
            'facility_or_type' => $request->jenis_kerjasama . ($code ? ' - Unit ' . strtoupper($code) : ''),
            'purpose_description' => $request->deskripsi,
            'document_path' => $docPath,
            'status' => 'PENDING',
        ]);

        return redirect()->back()->with('success', 'Permohonan Kerjasama & Kemitraan telah diterima! Tim Kemitraan SIT Robbani akan memproses proposal Anda.');
    }

    public function layananSewa()
    {
        $settings = $this->getSettings();
        $headerMenus = $this->getHeaderMenus();
        $facilityList = $this->getFacilityData();
        $activeTab = 'sewa';
        return view('school.layanan.index', compact('settings', 'headerMenus', 'facilityList', 'activeTab'));
    }

    public function storeLayananSewa(Request $request, $code = null)
    {
        $rateKey = 'public-service:' . $request->ip();
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($rateKey, 10)) {
            return redirect()->back()->with('error', 'Terlalu banyak pengiriman permohonan. Silakan tunggu 1 menit.');
        }
        \Illuminate\Support\Facades\RateLimiter::hit($rateKey, 60);

        $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'no_hp' => 'required|string|max:50',
            'fasilitas_disewa' => 'required|string|max:255',
            'tgl_sewa' => 'required|date',
            'keperluan' => 'required|string|max:2000',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $docPath = null;
        if ($request->hasFile('file_dokumen')) {
            $docPath = $request->file('file_dokumen')->store('layanan_sewa', 'public');
        }

        \App\Models\PublicServiceRequest::create([
            'request_type' => 'sewa',
            'institution_name' => $request->nama_penyewa,
            'applicant_name' => $request->nama_penyewa,
            'phone_number' => $request->no_hp,
            'event_date' => $request->tgl_sewa,
            'facility_or_type' => $request->fasilitas_disewa,
            'purpose_description' => $request->keperluan,
            'document_path' => $docPath,
            'status' => 'PENDING',
        ]);

        return redirect()->back()->with('success', 'Permohonan Sewa Fasilitas Sekolah telah diajukan! Pengelola sarana prasarana akan mengonfirmasi jadwal & ketersediaan.');
    }

    public function spmbLanding(Request $request)
    {
        $settings = $this->getSettings();
        $spmb = $this->getSpmbSettings();
        $schools = School::where('is_active', true)->get();
        return view('school.spmb_landing', compact('settings', 'spmb', 'schools'));
    }

    public static function generateSpmbAccessToken(int $id, string $regNumber): string
    {
        return hash_hmac('sha256', $id . '|' . $regNumber, (string) config('app.key'));
    }

    protected function authorizeSpmbAccess(\App\Models\PpdbRegistration $reg, Request $request): bool
    {
        if (auth()->check()) {
            return true;
        }
        $authorizedIds = (array) session('authorized_spmb_ids', []);
        if (in_array((int) $reg->id, array_map('intval', $authorizedIds), true)) {
            return true;
        }
        $providedToken = (string) ($request->query('token') ?: $request->input('spmb_token', ''));
        if (!empty($providedToken) && hash_equals(self::generateSpmbAccessToken((int) $reg->id, (string) $reg->registration_number), $providedToken)) {
            return true;
        }
        $providedReg = trim((string) ($request->query('reg') ?: ''));
        if (!empty($providedReg) && hash_equals((string) $reg->registration_number, $providedReg)) {
            return true;
        }
        return false;
    }

    public function ppdbForm(Request $request)
    {
        if ($request->has('new') || $request->has('fresh')) {
            session()->forget('spmb_success_data');
        }

        $editRegistration = null;
        if ($request->has('edit')) {
            $regId = $request->query('edit');
            $reg = \App\Models\PpdbRegistration::find($regId);
            if ($reg) {
                if (!$this->authorizeSpmbAccess($reg, $request)) {
                    return redirect()->route('school.spmb')->with('error', 'Akses edit ditolak: Silakan verifikasi melalui Cek Status SPMB dengan Nomor Registrasi atau WhatsApp Anda.');
                }
                if ($reg->status === 'PENDING') {
                    $editRegistration = $reg;
                    session()->forget('spmb_success_data');
                } else {
                    return redirect()->back()->with('error', 'Data pendaftaran nomor ' . $reg->registration_number . ' telah diproses/diverifikasi panitia dan tidak dapat diedit secara mandiri.');
                }
            }
        }

        $settings = $this->getSettings();
        $spmb = $this->getSpmbSettings();
        $schools = School::where('is_active', true)->get();
        $selectedUnit = strtoupper($request->query('jenjang', $request->query('unit', $request->query('school_code', ''))));
        if ($editRegistration && empty($selectedUnit)) {
            $selectedUnit = $editRegistration->target_level;
        }

        return view('school.ppdb', compact('settings', 'spmb', 'schools', 'selectedUnit', 'editRegistration'));
    }

    public function getSpmbSettings()
    {
        $defaultUnits = [
            'TPA' => [
                'code' => 'TPA',
                'name' => 'TPA ROBBANI',
                'level' => 'Taman Pendidikan Anak',
                'age_badge' => 'Usia 0 – 3 Tahun',
                'address' => 'Jl. Sarjana, Blok C Nomor 17, Kelurahan Timbangan, Kecamatan Indralaya Utara, Kab Ogan Ilir & Perum Griya Sejahtera Lr. Sejahtera 7 A4 No.5, Kel. Timbangan, Kec. Indralaya Utara, Ogan Ilir',
                'image' => '/images/spmb/tpa.webp',
                'fee' => 200000,
                'color' => 'purple',
                'is_active' => true,
            ],
            'KB' => [
                'code' => 'KB',
                'name' => 'KB ROBBANI',
                'level' => 'Kelompok Bermain',
                'age_badge' => 'Usia 3 – 4 Tahun',
                'address' => 'Jalan Sarjana Blok C Nomor 14, Kelurahan Timbangan, Kecamatan Indralaya Utara, Ogan Ilir',
                'image' => '/images/spmb/kb.webp',
                'fee' => 350000,
                'color' => 'pink',
                'is_active' => true,
            ],
            'TKIT' => [
                'code' => 'TKIT',
                'name' => 'TK IT ROBBANI',
                'level' => 'TK Islam Terpadu',
                'age_badge' => 'Usia 4 – 6 Tahun',
                'address' => 'Jalan Sarjana Blok C Nomor 14, Kelurahan Timbangan, Kecamatan Indralaya Utara, Ogan Ilir',
                'image' => '/images/spmb/tk.webp',
                'fee' => 350000,
                'color' => 'amber',
                'is_active' => true,
            ],
            'SDIT' => [
                'code' => 'SDIT',
                'name' => 'SD IT ROBBANI',
                'level' => 'SD Islam Terpadu',
                'age_badge' => 'Usia Min. 6 Tahun',
                'address' => 'Jalan Sarjana Blok A , Kelurahan Timbangan, Kecamatan Indralaya Utara, Ogan Ilir',
                'image' => '/images/spmb/sd.webp',
                'fee' => 450000,
                'color' => 'emerald',
                'is_active' => true,
            ],
            'SMPIT' => [
                'code' => 'SMPIT',
                'name' => 'SMP IT ROBBANI',
                'level' => 'SMP Islam Terpadu',
                'age_badge' => 'Lulusan SD / MI',
                'address' => 'Jalan Sarjana Blok A , Kelurahan Timbangan, Kecamatan Indralaya Utara, Ogan Ilir',
                'image' => '/images/spmb/smp.png',
                'fee' => 550000,
                'color' => 'cyan',
                'is_active' => true,
            ],
            'SMAIT' => [
                'code' => 'SMAIT',
                'name' => 'SMA IT Plus Robbani',
                'level' => 'SMA Islam Terpadu',
                'age_badge' => 'Lulusan SMP / MTs',
                'address' => 'Jalan Sarjana Blok A , Kelurahan Timbangan, Kecamatan Indralaya Utara, Ogan Ilir',
                'image' => '/images/spmb/sma.webp',
                'fee' => 550000,
                'color' => 'indigo',
                'is_active' => true,
            ],
        ];

        $unitsJson = SiteSetting::get('spmb_units_data');
        $units = $unitsJson ? json_decode($unitsJson, true) : $defaultUnits;
        if (!is_array($units) || empty($units)) {
            $units = $defaultUnits;
        }

        // Auto update addresses & legacy naming to user requested unified format
        $fixedAddresses = [
            'TPA' => 'Jl. Sarjana, Blok C Nomor 17, Kelurahan Timbangan, Kecamatan Indralaya Utara, Kab Ogan Ilir & Perum Griya Sejahtera Lr. Sejahtera 7 A4 No.5, Kel. Timbangan, Kec. Indralaya Utara, Ogan Ilir',
            'KB' => 'Jalan Sarjana Blok C Nomor 14, Kelurahan Timbangan, Kecamatan Indralaya Utara, Ogan Ilir',
            'TKIT' => 'Jalan Sarjana Blok C Nomor 14, Kelurahan Timbangan, Kecamatan Indralaya Utara, Ogan Ilir',
            'SDIT' => 'Jalan Sarjana Blok A , Kelurahan Timbangan, Kecamatan Indralaya Utara, Ogan Ilir',
            'SMPIT' => 'Jalan Sarjana Blok A , Kelurahan Timbangan, Kecamatan Indralaya Utara, Ogan Ilir',
            'SMAIT' => 'Jalan Sarjana Blok A , Kelurahan Timbangan, Kecamatan Indralaya Utara, Ogan Ilir',
        ];
        $unifiedNames = [
            'TPA' => 'TPA ROBBANI',
            'KB' => 'KB ROBBANI',
            'TKIT' => 'TK IT ROBBANI',
            'SDIT' => 'SD IT ROBBANI',
            'SMPIT' => 'SMP IT ROBBANI',
            'SMAIT' => 'SMA IT Plus Robbani',
        ];

        // Biaya Pendidikan Resmi Tiap Unit (Sesuai Brosur Resmi & Instruksi)
        $tuitionFees = [
            'TPA' => [
                'registration' => 200000,
                'promo' => null,
                'type' => 'single',
                'items' => [
                    ['label' => 'SPP / Bulan', 'amount' => 1100000],
                ],
                'total' => 1300000,
            ],
            'KB' => [
                'registration' => 350000,
                'promo' => 'Potongan Rp 500.000*',
                'type' => 'single',
                'items' => [
                    ['label' => 'BPPS', 'amount' => 2000000],
                    ['label' => 'Uang Pendidikan', 'amount' => 4498000],
                    ['label' => 'SPP / Bulan', 'amount' => 350000],
                ],
                'total' => 6848000,
            ],
            'TKIT' => [
                'registration' => 350000,
                'promo' => 'Potongan Rp 500.000*',
                'type' => 'single',
                'items' => [
                    ['label' => 'BPPS', 'amount' => 2000000],
                    ['label' => 'Uang Pendidikan', 'amount' => 4498000],
                    ['label' => 'SPP / Bulan', 'amount' => 350000],
                ],
                'total' => 6848000,
            ],
            'SDIT' => [
                'registration' => 450000,
                'promo' => 'Potongan Rp 1.000.000*',
                'type' => 'single',
                'items' => [
                    ['label' => 'BPPS', 'amount' => 3900000],
                    ['label' => 'Uang Pendidikan', 'amount' => 6688000],
                    ['label' => 'SPP / Bulan', 'amount' => 400000],
                ],
                'total' => 10988000,
            ],
            'SMPIT' => [
                'registration' => 550000,
                'promo' => 'Potongan Rp 1.000.000*',
                'type' => 'single',
                'items' => [
                    ['label' => 'BPPS', 'amount' => 6500000],
                    ['label' => 'Uang Pendidikan', 'amount' => 7943000],
                    ['label' => 'SPP / Bulan', 'amount' => 450000],
                ],
                'total' => 14893000,
            ],
            'SMAIT' => [
                'registration' => 550000,
                'promo' => 'Potongan Rp 1.000.000*',
                'type' => 'variants',
                'variants' => [
                    'non_boarding' => [
                        'name' => 'Non Boarding',
                        'items' => [
                            ['label' => 'BPPS', 'amount' => 6000000],
                            ['label' => 'Uang Pendidikan', 'amount' => 10800000],
                            ['label' => 'SPP / Bulan', 'amount' => 550000],
                        ],
                        'total' => 17350000,
                    ],
                    'boarding' => [
                        'name' => 'Boarding (Asrama)',
                        'items' => [
                            ['label' => 'BPPS', 'amount' => 6000000],
                            ['label' => 'Uang Pendidikan', 'amount' => 10800000],
                            ['label' => 'SPP / Bulan', 'amount' => 550000],
                            ['label' => 'Asrama', 'amount' => 1200000],
                        ],
                        'total' => 18550000,
                    ],
                ],
            ],
        ];

        $unitWaNumbers = [
            'TPA' => [
                'formatted' => '0858-3286-1271',
                'clean' => '6285832861271',
            ],
            'KB' => [
                'formatted' => '0858-3286-1271',
                'clean' => '6285832861271',
            ],
            'TKIT' => [
                'formatted' => '0858-3286-1271',
                'clean' => '6285832861271',
            ],
            'SDIT' => [
                'formatted' => '0853-7719-3922',
                'clean' => '6285377193922',
            ],
            'SMPIT' => [
                'formatted' => '0853-7719-3977',
                'clean' => '6285377193977',
            ],
            'SMAIT' => [
                'formatted' => '0853-7719-3977',
                'clean' => '6285377193977',
            ],
        ];

        foreach ($units as $uKey => &$uItem) {
            if (isset($fixedAddresses[$uKey])) {
                $uItem['address'] = $fixedAddresses[$uKey];
            }
            if (isset($unifiedNames[$uKey])) {
                $uItem['name'] = $unifiedNames[$uKey];
            }
            if (isset($tuitionFees[$uKey])) {
                $uItem['tuition'] = $tuitionFees[$uKey];
                $uItem['fee'] = $tuitionFees[$uKey]['registration'];
            }
            if (isset($unitWaNumbers[$uKey])) {
                $uItem['wa_number'] = $unitWaNumbers[$uKey]['formatted'];
                $uItem['wa_link'] = 'https://wa.me/' . $unitWaNumbers[$uKey]['clean'];
            }
        }
        unset($uItem);

        $defaultPrograms = [
            [
                'title' => 'Kurikulum Terpadu',
                'desc' => 'Kurikulum Nasional dan Kekhasan JSIT',
                'image' => '/images/spmb/kurikulum.png',
            ],
            [
                'title' => 'Program Life Skill',
                'desc' => 'Pembelajaran adab dan karakter mandiri',
                'image' => '/images/spmb/lifeskill.png',
            ],
            [
                'title' => 'Tahsin & Tahfidz',
                'desc' => 'Metode Wafa intensif & bersanad',
                'image' => '/images/spmb/tahsin.png',
            ],
            [
                'title' => 'Digital SmartEdu',
                'desc' => 'Manajemen modern berbasis aplikasi HP',
                'image' => '/images/spmb/digital.png',
            ],
            [
                'title' => 'Ekskul Berkelas',
                'desc' => 'Panahan, beladiri, dan sains kreatif',
                'image' => '/images/spmb/ekskul.png',
            ],
            [
                'title' => 'AI Learning & Smart Tech',
                'desc' => 'Edukasi koding & teknologi AI Islami',
                'image' => '/images/spmb/ai_learning.png',
            ],
        ];
        $programsJson = SiteSetting::get('spmb_programs_data');
        $programs = $programsJson ? json_decode($programsJson, true) : $defaultPrograms;
        if (!is_array($programs) || empty($programs)) {
            $programs = $defaultPrograms;
        }

        $defaultTestimonials = [
            [
                'name' => 'ECILIA OKTARINA, SE, MM',
                'role' => 'Bapenda Provinsi Sumsel',
                'quote' => 'Sekolah Robbani pilihan yang sangat tepat bagi anak. Guru yang profesional dan berkompeten sangat menunjang pembelajaran. Yang paling penting pelajaran ilmu agamanya serta sopan santun yang diajarkan kepada murid.',
                'initials' => 'EO',
            ],
            [
                'name' => 'RENNI SUSANTI, A.Md. Kep',
                'role' => 'Perawat RSUD Ogan Ilir',
                'quote' => 'Sekolah pilihan terbaik masa sekarang ini. Gurunya ramah, muda, dan berkompeten. Nilai agamanya sangat kuat, dan tidak ada batasan antara guru, siswa, serta ortu - semua saling mendukung dalam satu ikatan silaturahmi.',
                'initials' => 'RS',
            ],
            [
                'name' => 'Bunda Mazaya',
                'role' => 'Wali Murid Alumni SD IT Robbani',
                'quote' => 'Alhamdulillah selama anak saya bersekolah di sini banyak ilmu yang didapat, terutama hafalan Al-Qur\'an dan adab ibadah. Anak semakin percaya diri dalam mengikuti perlombaan. Terima kasih Ustadz dan Bunda!',
                'initials' => 'BM',
            ],
        ];
        $testimonialsJson = SiteSetting::get('spmb_testimonials_data');
        $testimonials = $testimonialsJson ? json_decode($testimonialsJson, true) : $defaultTestimonials;
        if (!is_array($testimonials) || empty($testimonials)) {
            $testimonials = $defaultTestimonials;
        }

        $defaultSyaratItems = [
            [
                'title' => 'Akta Kelahiran Calon Siswa (Wajib)',
                'desc' => 'Foto asli atau fotokopi 1 lembar yang terbaca jelas.',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Kartu Keluarga (KK)',
                'desc' => 'Foto Kartu Keluarga yang masih berlaku.',
                'is_mandatory' => true,
            ],
            [
                'title' => 'KTP Orang Tua (Ayah / Ibu)',
                'desc' => 'Foto KTP Ayah atau Ibu kandung.',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Pas Foto Berwarna Anak',
                'desc' => 'Foto wajah setengah badan terbaru yang sopan dan jelas.',
                'is_mandatory' => false,
            ],
            [
                'title' => 'Bukti Transfer Formulir',
                'desc' => 'Struk ATM atau screenshot m-banking bukti pembayaran biaya pendaftaran.',
                'is_mandatory' => false,
            ],
        ];
        $syaratJson = SiteSetting::get('spmb_syarat_items');
        $syaratItems = $syaratJson ? json_decode($syaratJson, true) : $defaultSyaratItems;
        if (!is_array($syaratItems) || empty($syaratItems)) {
            $syaratItems = $defaultSyaratItems;
        }

        $defaultBanks = [
            [
                'bank_name' => SiteSetting::get('spmb_bank1_name', 'Bank Syariah Indonesia (BSI)'),
                'account_number' => SiteSetting::get('spmb_bank1_number', '7206858502'),
                'account_holder' => SiteSetting::get('spmb_bank1_holder', 'YAYASAN GENERASI ROBBANI'),
            ],
            [
                'bank_name' => SiteSetting::get('spmb_bank2_name', 'Bank Muamalat'),
                'account_number' => SiteSetting::get('spmb_bank2_number', '3610061740'),
                'account_holder' => SiteSetting::get('spmb_bank2_holder', 'YAYASAN GENERASI ROBBANI SUMSEL'),
            ],
        ];
        $banksJson = SiteSetting::get('spmb_banks_data');
        $banks = $banksJson ? json_decode($banksJson, true) : $defaultBanks;
        if (!is_array($banks) || empty($banks)) {
            $banks = $defaultBanks;
        }

        return [
            // Top Bar
            'announcement_badge' => SiteSetting::get('spmb_announcement_badge', 'Gelombang 1'),
            'announcement_date' => SiteSetting::get('spmb_announcement_date', '12 Sept – 31 Des 2026'),
            'wa_number' => SiteSetting::get('spmb_wa_number', '0811-747-472'),
            'wa_link' => SiteSetting::get('spmb_wa_link', 'https://wa.me/62811747472'),
            'brand_title' => SiteSetting::get('spmb_brand_title', 'SPMB ROBBANI'),

            // Hero Section
            'hero_badge' => SiteSetting::get('spmb_hero_badge', 'SPMB Online SIT Robbani T.A. 2026/2027'),
            'hero_title' => SiteSetting::get('spmb_hero_title', 'Sekolah Berbasis Digital Pertama dengan Pendidikan Karakter di Ogan Ilir'),
            'hero_desc' => SiteSetting::get('spmb_hero_desc', '"Mewujudkan Generasi Cerdas dan Berakhlak Mulia di Era Digital". Pendaftaran mudah dari HP Anda, tanpa repot antre panjang.'),
            'hero_image' => SiteSetting::get('spmb_hero_image', '/images/spmb/hero-kid.webp'),
            'hero_point1' => SiteSetting::get('spmb_hero_point1', '✓ Bisa Daftar dari HP'),
            'hero_point2' => SiteSetting::get('spmb_hero_point2', '✓ Berkas Cukup Difoto'),
            'hero_point3' => SiteSetting::get('spmb_hero_point3', '✓ Bantuan Panitia 24 Jam'),

            // Banner Promo & Flyer Resmi SPMB (Sesuai Brosur Resmi 3 Siswa)
            'banner_badge' => SiteSetting::get('spmb_banner_badge', 'Pendaftaran Tahun Ajaran 2026/2027'),
            'banner_title' => SiteSetting::get('spmb_banner_title', 'SPMB Gelombang Exclusive & Class Meeting Semester Genap'),
            'banner_desc' => SiteSetting::get('spmb_banner_desc', 'Wujudkan impian pendidikan ananda bersama Sekolah Islam Terpadu (SIT) Robbani Ogan Ilir. Pembelajaran terintegrasi tahfidz mutqin, penguatan sains-teknologi, dan pembentukan karakter kepemimpinan islami.'),
            'banner_flyer' => SiteSetting::get('spmb_banner_flyer', '/images/spmb/banner_spmb_official.jpg'),
            'banner_benefit1_title' => SiteSetting::get('spmb_banner_benefit1_title', 'Kuota Terbatas'),
            'banner_benefit1_sub' => SiteSetting::get('spmb_banner_benefit1_sub', '24 Siswa / Kelas'),
            'banner_benefit2_title' => SiteSetting::get('spmb_banner_benefit2_title', 'Cashback SPMB'),
            'banner_benefit2_sub' => SiteSetting::get('spmb_banner_benefit2_sub', 'Potongan Uang Masuk'),
            'banner_benefit3_title' => SiteSetting::get('spmb_banner_benefit3_title', 'Class Meeting'),
            'banner_benefit3_sub' => SiteSetting::get('spmb_banner_benefit3_sub', 'Lomba Antar Sekolah'),
            'banner_btn_primary_text' => SiteSetting::get('spmb_banner_btn_primary_text', 'Daftar Sekarang'),
            'banner_btn_secondary_text' => SiteSetting::get('spmb_banner_btn_secondary_text', 'Hubungi Panitia SPMB'),

            // Unit Pilihan
            'units' => $units,

            // Program Unggulan
            'program_title' => SiteSetting::get('spmb_program_title', 'Keunggulan Sekolah Islam Terpadu Robbani'),
            'program_desc' => SiteSetting::get('spmb_program_desc', 'Kombinasi kurikulum nasional berstandar, kekhasan JSIT, nilai Al-Qur\'an, dan teknologi modern.'),
            'programs' => $programs,

            // Syarat Berkas
            'syarat_title' => SiteSetting::get('spmb_syarat_title', 'Kelengkapan Berkas Pendaftaran'),
            'syarat_desc' => SiteSetting::get('spmb_syarat_desc', 'Cukup difoto menggunakan kamera HP Anda'),
            'syarat_tips' => SiteSetting::get('spmb_syarat_tips', 'Tips untuk Orang Tua: Tidak perlu mesin scanner atau pergi ke warnet. Semua dokumen cukup difoto dengan kamera HP Anda.'),
            'syarat_items' => $syaratItems,
            
            // Rekening Pembayaran
            'banks' => $banks,
            'bank1_name' => $banks[0]['bank_name'] ?? SiteSetting::get('spmb_bank1_name', 'Bank Syariah Indonesia (BSI)'),
            'bank1_number' => $banks[0]['account_number'] ?? SiteSetting::get('spmb_bank1_number', '7206858502'),
            'bank1_holder' => $banks[0]['account_holder'] ?? SiteSetting::get('spmb_bank1_holder', 'YAYASAN GENERASI ROBBANI'),
            'bank2_name' => $banks[1]['bank_name'] ?? SiteSetting::get('spmb_bank2_name', 'Bank Muamalat'),
            'bank2_number' => $banks[1]['account_number'] ?? SiteSetting::get('spmb_bank2_number', '3610061740'),
            'bank2_holder' => $banks[1]['account_holder'] ?? SiteSetting::get('spmb_bank2_holder', 'YAYASAN GENERASI ROBBANI SUMSEL'),
            'payment_note' => SiteSetting::get('spmb_payment_note', 'Rincian biaya formulir pendaftaran tertera langsung pada halaman formulir isian masing-masing unit.'),

            // Testimoni
            'testimonials' => $testimonials,

            // Form SPMB
            'form_badge' => SiteSetting::get('spmb_form_badge', 'F-SPMB 2026-2027 / 2027-2028'),
            'form_title' => SiteSetting::get('spmb_form_title', 'Formulir Penerimaan Peserta Didik Baru'),
            'form_desc' => SiteSetting::get('spmb_form_desc', 'Silakan lengkapi formulir pendaftaran di bawah ini dengan data yang benar dan teliti sesuai dokumen resmi (Kartu Keluarga & Akta Kelahiran).'),
        ];
    }

    /**
     * Dapatkan nomor WhatsApp panitia SPMB berdasarkan jenjang/unit tujuan:
     * - TPA, KB, TK: 085832861271 (6285832861271)
     * - SD: 085377193922 (6285377193922)
     * - SMP: 085377193977 (6285377193977)
     * - SMA: 085377193977 (6285377193977)
     */
    public static function getUnitWaNumber($targetLevel)
    {
        $lvl = strtoupper(trim((string)$targetLevel));
        if (str_contains($lvl, 'SMP')) {
            return [
                'formatted' => '0853-7719-3977',
                'clean' => '6285377193977',
            ];
        }
        if (str_contains($lvl, 'SMA')) {
            return [
                'formatted' => '0853-7719-3977',
                'clean' => '6285377193977',
            ];
        }
        if (str_contains($lvl, 'SD')) {
            return [
                'formatted' => '0853-7719-3922',
                'clean' => '6285377193922',
            ];
        }
        if (str_contains($lvl, 'TPA') || str_contains($lvl, 'KB') || str_contains($lvl, 'TK') || str_contains($lvl, 'PAUD')) {
            return [
                'formatted' => '0858-3286-1271',
                'clean' => '6285832861271',
            ];
        }

        $defaultNumber = SiteSetting::get('spmb_wa_number', '0853-7719-3977');
        $clean = preg_replace('/[^0-9]/', '', $defaultNumber);
        if (str_starts_with($clean, '0')) {
            $clean = '62' . substr($clean, 1);
        }
        return [
            'formatted' => $defaultNumber,
            'clean' => $clean ?: '6285377193977',
        ];
    }

    public function checkSpmbStatus(Request $request)
    {
        $rateKey = 'spmb-status:' . $request->ip();
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($rateKey, 20)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['found' => false, 'message' => 'Terlalu banyak permintaan pengecekan status. Silakan tunggu 1 menit.'], 429);
            }
            return redirect()->route('school.spmb')->with('error', 'Terlalu banyak permintaan pengecekan status. Silakan tunggu 1 menit.');
        }
        \Illuminate\Support\Facades\RateLimiter::hit($rateKey, 60);

        $q = trim($request->input('q', $request->input('reg', '')));
        if (empty($q) || mb_strlen($q) < 8) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['found' => false, 'message' => 'Masukkan nomor registrasi lengkap atau nomor WhatsApp yang valid (minimal 8 karakter).']);
            }
            return redirect()->route('school.spmb')->with('error', 'Masukkan nomor registrasi atau nomor WhatsApp yang valid.');
        }

        $cleanDigits = preg_replace('/[^0-9]/', '', $q);
        $localDigits = str_starts_with($cleanDigits, '62') ? '0' . substr($cleanDigits, 2) : $cleanDigits;

        $query = \App\Models\PpdbRegistration::where(function($builder) use ($q, $cleanDigits, $localDigits) {
            $builder->where('registration_number', $q)
                ->orWhere('phone_number', $q);
            if (!empty($cleanDigits) && strlen($cleanDigits) >= 8) {
                $builder->orWhere('phone_number', $cleanDigits)
                    ->orWhere('phone_number', $localDigits)
                    ->orWhere('phone_number', '+62' . ltrim($localDigits, '0'));
            }
        });

        $registration = $query->latest()->first();

        if ($registration) {
            $authorized = (array) session('authorized_spmb_ids', []);
            if (!in_array((int) $registration->id, $authorized, true)) {
                $authorized[] = (int) $registration->id;
                session(['authorized_spmb_ids' => $authorized]);
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            if (!$registration) {
                return response()->json(['found' => false, 'message' => 'Data registrasi tidak ditemukan. Pastikan nomor pendaftaran atau nomor WhatsApp sudah benar.']);
            }

            $unitWa = self::getUnitWaNumber($registration->target_level);
            $accessToken = self::generateSpmbAccessToken((int) $registration->id, (string) $registration->registration_number);
            $isSubdomainHost = str_starts_with($request->getHost(), 'spmb.') || str_starts_with($request->getHost(), 'ppdb.');
            $pdfRouteName = $isSubdomainHost ? 'subdomain.spmb.download-pdf' : 'school.spmb.download-pdf';

            return response()->json([
                'found' => true,
                'registration' => [
                    'id' => $registration->id,
                    'registration_number' => $registration->registration_number,
                    'full_name' => $registration->full_name,
                    'target_level' => $registration->target_level,
                    'unit_wa_number' => $unitWa['formatted'],
                    'unit_wa_clean' => $unitWa['clean'],
                    'parent_name' => $registration->parent_name,
                    'phone_number' => $registration->phone_number,
                    'status' => $registration->status,
                    'fee_paid' => $registration->fee_paid,
                    'registration_fee' => $registration->registration_fee,
                    'created_at' => $registration->created_at ? $registration->created_at->translatedFormat('d F Y H:i') : '-',
                    'pdf_url' => route($pdfRouteName, ['id' => $registration->id, 'token' => $accessToken]),
                ]
            ]);
        }

        if (!$registration) {
            return redirect()->route('school.spmb')->with('spmb_not_found', 'Nomor registrasi / WhatsApp "' . $q . '" tidak ditemukan.');
        }

        return redirect()->route('school.spmb')->with('spmb_found_record', $registration);
    }

    public function storePpdb(Request $request)
    {
        $rateKey = 'spmb-submit:' . $request->ip();
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($rateKey, 10)) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak pengiriman formulir dalam waktu singkat. Silakan tunggu 1 menit.');
        }
        \Illuminate\Support\Facades\RateLimiter::hit($rateKey, 60);

        $isUpdate = false;
        $existingReg = null;
        if ($request->filled('registration_id')) {
            $existingReg = \App\Models\PpdbRegistration::find($request->registration_id);
            if ($existingReg) {
                if (!$this->authorizeSpmbAccess($existingReg, $request)) {
                    abort(403, 'Akses ditolak: Anda tidak berwenang mengubah data registrasi ini.');
                }
                if ($existingReg->status !== 'PENDING') {
                    return redirect()->back()->with('error', 'Data pendaftaran nomor ' . $existingReg->registration_number . ' sudah diverifikasi panitia dan tidak dapat diubah lagi.');
                }
                $isUpdate = true;
            }
        }
        $prevDocs = ($isUpdate && $existingReg) ? ($existingReg->details_json['uploaded_docs'] ?? []) : [];

        $validated = $request->validate([
            'school_code' => 'required|string|max:50',
            'jalur_pendaftaran' => 'nullable|string|max:100',
            // 1. IDENTITAS PESERTA DIDIK (F-SPMB)
            'nama_lengkap' => 'required|string|max:255',
            'nama_panggilan' => 'nullable|string|max:100',
            'nik_siswa' => 'nullable|string|max:30',
            'jenis_kelamin' => 'required|string|max:50',
            'tempat_lahir' => 'required|string|max:150',
            'tanggal_lahir' => 'required|date',
            'anak_ke' => 'nullable|integer|min:1|max:30',
            'jumlah_saudara' => 'nullable|integer|min:0|max:30',
            'jumlah_saudara_kandung' => 'nullable|integer|min:0|max:30',
            'jumlah_saudara_tiri' => 'nullable|integer|min:0|max:30',
            'agama' => 'nullable|string|max:50',
            'keadaan_jasmani' => 'nullable|string|max:100',
            'status_ortu' => 'nullable|string|max:100',
            'tempat_tinggal_anak' => 'nullable|string|max:100',
            'tempat_tinggal_lainnya' => 'nullable|string|max:150',
            'status_tempat_tinggal' => 'nullable|string|max:100',
            // ALAMAT
            'alamat' => 'required|string',
            'dusun' => 'nullable|string|max:150',
            'kelurahan' => 'nullable|string|max:150',
            'kode_pos' => 'nullable|string|max:20',
            'kecamatan' => 'nullable|string|max:150',
            'kabupaten' => 'nullable|string|max:150',
            'provinsi' => 'nullable|string|max:150',
            'kewarganegaraan' => 'nullable|string|max:50',
            'bahasa_sehari_hari' => 'nullable|string|max:100',
            'bahasa_lainnya' => 'nullable|string|max:100',
            // 2. DATA SEKOLAH ASAL
            'nisn' => [
                \Illuminate\Validation\Rule::requiredIf(function() use ($request) {
                    $u = strtoupper(trim((string)$request->school_code));
                    return in_array($u, ['SD', 'SDIT', 'SMP', 'SMPIT', 'SMA', 'SMAIT']) || str_contains($u, 'SD') || str_contains($u, 'SMP') || str_contains($u, 'SMA');
                }),
                'nullable',
                'string',
                'max:30',
            ],
            'masuk_kelas' => 'nullable|string|max:100',
            'status_siswa' => 'nullable|string|max:100',
            'kategori_sekolah_asal' => 'nullable|string|max:100',
            'jenjang_sekolah_asal' => 'nullable|string|max:100',
            'status_sekolah_asal' => 'nullable|string|max:100',
            'npsn_sekolah_asal' => 'nullable|string|max:50',
            'sekolah_asal' => 'nullable|string|max:255',
            'prestasi' => 'nullable|string',
            // 3. DATA KESEHATAN & MODA TRANSPORTASI
            'tinggi_badan' => 'nullable|numeric|min:20|max:250',
            'berat_badan' => 'nullable|numeric|min:1|max:250',
            'golongan_darah' => 'nullable|string|max:20',
            'penyakit_pernah' => 'nullable|string',
            'penyakit_sedang' => 'nullable|string',
            'kelainan_fisik' => 'nullable|string',
            'jarak_ke_sekolah' => 'nullable|string|max:100',
            'transportasi' => 'nullable|string|max:100',
            // 4. DATA AYAH KANDUNG
            'nama_ayah' => 'required|string|max:255',
            'tempat_lahir_ayah' => 'nullable|string|max:150',
            'tanggal_lahir_ayah' => 'nullable|date',
            'nik_ayah' => 'nullable|string|max:30',
            'pendidikan_ayah' => 'nullable|string|max:100',
            'pekerjaan_ayah' => 'nullable|string|max:150',
            'instansi_ayah' => 'nullable|string|max:255',
            'jabatan_ayah' => 'nullable|string|max:150',
            'bidang_keahlian_ayah' => 'nullable|string|max:150',
            'no_hp_ayah' => 'required|string|max:30',
            'email_ortu' => 'nullable|email|max:150',
            'penghasilan_ayah' => 'nullable|string|max:100',
            // DATA IBU KANDUNG (WAJIB ADA NO HP IBU)
            'nama_ibu' => 'required|string|max:255',
            'tempat_lahir_ibu' => 'nullable|string|max:150',
            'tanggal_lahir_ibu' => 'nullable|date',
            'nik_ibu' => 'nullable|string|max:30',
            'pendidikan_ibu' => 'nullable|string|max:100',
            'pekerjaan_ibu' => 'nullable|string|max:150',
            'instansi_ibu' => 'nullable|string|max:255',
            'jabatan_ibu' => 'nullable|string|max:150',
            'alamat_ibu' => 'nullable|string',
            'no_hp_ibu' => 'required|string|max:30',
            'penghasilan_ibu' => 'nullable|string|max:100',
            // DATA WALI (OPSIONAL)
            'nama_wali' => 'nullable|string|max:255',
            'hubungan_wali' => 'nullable|string|max:100',
            'no_hp_wali' => 'nullable|string|max:30',
            // 5. INFORMASI PENDAFTARAN & BERKAS
            'info_pendaftaran' => 'nullable',
            'info_pendaftaran_lainnya' => 'nullable|string|max:255',
            'pas_foto' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'akta_kelahiran' => !empty($prevDocs['akta_kelahiran']) ? 'nullable|file|mimes:jpg,jpeg,png,pdf,webp|max:5120' : 'required|file|mimes:jpg,jpeg,png,pdf,webp|max:5120',
            'kartu_keluarga' => !empty($prevDocs['kartu_keluarga']) ? 'nullable|file|mimes:jpg,jpeg,png,pdf,webp|max:5120' : 'required|file|mimes:jpg,jpeg,png,pdf,webp|max:5120',
            'ktp_ortu' => !empty($prevDocs['ktp_ortu']) ? 'nullable|file|mimes:jpg,jpeg,png,pdf,webp|max:5120' : 'required|file|mimes:jpg,jpeg,png,pdf,webp|max:5120',
            'bukti_transfer' => !empty($prevDocs['bukti_transfer']) ? 'nullable|file|mimes:jpg,jpeg,png,pdf,webp|max:5120' : 'required|file|mimes:jpg,jpeg,png,pdf,webp|max:5120',
            'pernyataan_keabsahan' => 'accepted',
        ], [
            // Langkah 1
            'school_code.required' => 'Unit sekolah tujuan wajib dipilih.',
            'nama_lengkap.required' => 'Nama lengkap ananda wajib diisi sesuai Akta Kelahiran.',
            'jenis_kelamin.required' => 'Jenis kelamin ananda wajib dipilih.',
            'tempat_lahir.required' => 'Tempat lahir ananda wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir ananda wajib diisi.',
            'anak_ke.integer' => 'Kolom anak ke- harus diisi dengan angka bulat.',
            'anak_ke.min' => 'Kolom anak ke- minimal angka 1.',
            'jumlah_saudara.integer' => 'Jumlah saudara harus diisi dengan angka.',
            'jumlah_saudara_kandung.integer' => 'Jumlah saudara kandung harus diisi dengan angka.',
            'jumlah_saudara_tiri.integer' => 'Jumlah saudara tiri harus diisi dengan angka.',

            // Langkah 2
            'nisn.required' => 'Nomor Induk Siswa Nasional (NISN) wajib diisi untuk pendaftaran jenjang SD, SMP, dan SMA.',
            'sekolah_asal.required' => 'Nama sekolah asal wajib diisi bagi pendaftar Alumni SIT maupun Luar SIT.',

            // Langkah 3 (Kesehatan & Fisik)
            'tinggi_badan.numeric' => 'Tinggi badan harus diisi dengan angka (contoh: 110).',
            'tinggi_badan.min' => 'Tinggi badan minimal adalah 20 cm.',
            'tinggi_badan.max' => 'Tinggi badan maksimal adalah 250 cm.',
            'berat_badan.numeric' => 'Berat badan harus diisi dengan angka (contoh: 20).',
            'berat_badan.min' => 'Berat badan minimal adalah 1 kg (contoh: 15).',
            'berat_badan.max' => 'Berat badan maksimal adalah 250 kg.',

            // Langkah 4
            'alamat.required' => 'Alamat tempat tinggal anak wajib diisi.',
            'nama_ayah.required' => 'Nama lengkap ayah kandung wajib diisi.',
            'no_hp_ayah.required' => 'Nomor WhatsApp ayah wajib diisi untuk konfirmasi pendaftaran.',
            'nama_ibu.required' => 'Nama lengkap ibu kandung wajib diisi.',
            'no_hp_ibu.required' => 'Nomor WhatsApp / HP ibu kandung wajib diisi sebagai nomor kontak alternatif.',
            'email_ortu.email' => 'Format email orang tua tidak valid.',

            // Langkah 5 (Berkas & Bukti Transfer & Pernyataan)
            'pas_foto.max' => 'Ukuran file Pas Foto maksimal 5 MB.',
            'pas_foto.mimes' => 'Format file Pas Foto harus berupa JPG, PNG, atau WebP.',
            'akta_kelahiran.required' => 'File Akta Kelahiran calon siswa wajib diunggah.',
            'akta_kelahiran.max' => 'Ukuran file Akta Kelahiran maksimal 5 MB.',
            'akta_kelahiran.mimes' => 'Format file Akta Kelahiran harus berupa JPG, PNG, atau PDF.',
            'kartu_keluarga.required' => 'File Kartu Keluarga (KK) wajib diunggah.',
            'kartu_keluarga.max' => 'Ukuran file Kartu Keluarga maksimal 5 MB.',
            'kartu_keluarga.mimes' => 'Format file Kartu Keluarga harus berupa JPG, PNG, atau PDF.',
            'ktp_ortu.required' => 'File KTP Orang Tua (Ayah / Ibu) wajib diunggah.',
            'ktp_ortu.max' => 'Ukuran file KTP Orang Tua maksimal 5 MB.',
            'ktp_ortu.mimes' => 'Format file KTP Orang Tua harus berupa JPG, PNG, atau PDF.',
            'bukti_transfer.required' => 'Bukti transfer biaya formulir pendaftaran wajib diunggah.',
            'bukti_transfer.max' => 'Ukuran file Bukti Transfer maksimal 5 MB.',
            'bukti_transfer.mimes' => 'Format file Bukti Transfer harus berupa JPG, PNG, atau PDF.',
            'pernyataan_keabsahan.accepted' => 'Anda wajib mencentang persetujuan pernyataan keabsahan dan kebenaran data formulir sebelum mengirimkan pendaftaran.',
            'pernyataan_keabsahan.required' => 'Anda wajib mencentang persetujuan pernyataan keabsahan dan kebenaran data formulir sebelum mengirimkan pendaftaran.',
        ]);

        // Validasi conditional nama sekolah asal untuk Alumni SIT atau Luar SIT
        $kategoriAsal = trim((string)$request->kategori_sekolah_asal);
        if (in_array($kategoriAsal, ['Alumni SIT Robbani', 'Luar SIT Robbani'])) {
            $namaSekolahAsal = trim((string)$request->sekolah_asal);
            if (empty($namaSekolahAsal) || $namaSekolahAsal === '-' || mb_strlen($namaSekolahAsal) < 2) {
                return redirect()->back()->withInput()->withErrors([
                    'sekolah_asal' => 'Nama sekolah asal wajib diisi bagi pendaftar Alumni SIT maupun Luar SIT.'
                ]);
            }
        }

        // Validasi conditional wajib NISN khusus untuk unit SD, SMP, dan SMA
        $rawUnit = strtoupper(trim((string)$request->school_code));
        $isNisnRequired = in_array($rawUnit, ['SD', 'SDIT', 'SMP', 'SMPIT', 'SMA', 'SMAIT']) || 
                          str_contains($rawUnit, 'SD') || 
                          str_contains($rawUnit, 'SMP') || 
                          str_contains($rawUnit, 'SMA');

        if ($isNisnRequired) {
            $cleanNisn = trim((string)$request->nisn);
            if (empty($cleanNisn) || $cleanNisn === '-' || mb_strlen($cleanNisn) < 8) {
                return redirect()->back()->withInput()->withErrors([
                    'nisn' => 'Nomor Induk Siswa Nasional (NISN) 10 digit wajib diisi untuk pendaftar jenjang SD, SMP, dan SMA.'
                ]);
            }
        }

        $uploadedDocs = [];
        $uploadFields = ['pas_foto', 'ktp_ortu', 'kartu_keluarga', 'akta_kelahiran', 'bukti_transfer'];
        
        $uploadDir = public_path('uploads/spmb');
        if (!file_exists($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
        }

        foreach ($uploadFields as $field) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $file = $request->file($field);
                $clientExt = strtolower($file->extension() ?: $file->getClientOriginalExtension());
                $ext = in_array($clientExt, ['jpg', 'jpeg', 'png', 'pdf', 'webp'], true) ? $clientExt : 'jpg';
                $filename = time() . '_' . $field . '_' . random_int(1000, 9999) . '.' . $ext;
                $file->move($uploadDir, $filename);
                $uploadedDocs[$field] = '/uploads/spmb/' . $filename;
            } else {
                $uploadedDocs[$field] = null;
            }
        }

        // Clean & normalize school code & map to School model
        $schoolCode = strtoupper(trim($request->school_code));
        $codeMap = [
            'TPA' => 'TKIT',
            'KB' => 'TKIT',
            'TK' => 'TKIT',
            'TKIT' => 'TKIT',
            'SD' => 'SDIT',
            'SDIT' => 'SDIT',
            'SMP' => 'SMPIT',
            'SMPIT' => 'SMPIT',
            'SMA' => 'SMAIT',
            'SMAIT' => 'SMAIT',
        ];
        $targetSchoolCode = $codeMap[$schoolCode] ?? $schoolCode;
        $schoolObj = School::where('code', $targetSchoolCode)->first() ?? School::where('code', $schoolCode)->first() ?? School::first();

        // Calculate dynamic registration fee from CMS settings
        $spmbSettings = $this->getSpmbSettings();
        $units = $spmbSettings['units'] ?? [];
        $registrationFee = null;
        if (isset($units[$schoolCode]['fee']) && is_numeric($units[$schoolCode]['fee'])) {
            $registrationFee = (float)$units[$schoolCode]['fee'];
        } elseif (isset($units[$targetSchoolCode]['fee']) && is_numeric($units[$targetSchoolCode]['fee'])) {
            $registrationFee = (float)$units[$targetSchoolCode]['fee'];
        }
        if (!$registrationFee) {
            $defaultFees = [
                'TPA' => 350000, 'KB' => 350000, 'TK' => 350000, 'TKIT' => 350000,
                'SD' => 450000, 'SDIT' => 450000, 'SMP' => 550000, 'SMPIT' => 550000,
                'SMA' => 550000, 'SMAIT' => 550000,
            ];
            $registrationFee = $defaultFees[$schoolCode] ?? ($defaultFees[$targetSchoolCode] ?? 450000);
        }

        // Clean values
        $cleanPhone = preg_replace('/[^0-9\+]/', '', $request->no_hp_ayah);
        $cleanPhoneIbu = preg_replace('/[^0-9\+]/', '', $request->no_hp_ibu);
        $cleanNikSiswa = $request->nik_siswa ? preg_replace('/[^0-9]/', '', $request->nik_siswa) : null;
        $cleanNikAyah = $request->nik_ayah ? preg_replace('/[^0-9]/', '', $request->nik_ayah) : null;
        $cleanNikIbu = $request->nik_ibu ? preg_replace('/[^0-9]/', '', $request->nik_ibu) : null;

        $infoPendaftaranStr = '';
        if (is_array($request->info_pendaftaran)) {
            $infoList = array_values(array_filter($request->info_pendaftaran));
            if ($request->filled('info_pendaftaran_lainnya')) {
                $lainnyaCustom = trim((string)$request->info_pendaftaran_lainnya);
                $infoList = array_map(function($item) use ($lainnyaCustom) {
                    return $item === 'Lainnya' ? ('Lainnya (' . $lainnyaCustom . ')') : $item;
                }, $infoList);
            }
            $infoPendaftaranStr = implode(', ', $infoList);
        } else {
            $infoPendaftaranStr = (string)$request->info_pendaftaran;
            if ($infoPendaftaranStr === 'Lainnya' && $request->filled('info_pendaftaran_lainnya')) {
                $infoPendaftaranStr = 'Lainnya (' . trim((string)$request->info_pendaftaran_lainnya) . ')';
            }
        }

        $isUpdate = false;
        $existingReg = null;
        if ($request->filled('registration_id')) {
            $existingReg = \App\Models\PpdbRegistration::find($request->registration_id);
            if ($existingReg) {
                if ($existingReg->status !== 'PENDING') {
                    return redirect()->back()->with('error', 'Data pendaftaran nomor ' . $existingReg->registration_number . ' sudah diverifikasi panitia dan tidak dapat diubah lagi.');
                }
                $isUpdate = true;
                $noRegistrasi = $existingReg->registration_number;
                $schoolCode = $existingReg->target_level;

                // Preserve old uploaded docs if new ones not re-uploaded
                $prevDocs = $existingReg->details_json['uploaded_docs'] ?? [];
                foreach ($uploadFields as $field) {
                    if (empty($uploadedDocs[$field]) && !empty($prevDocs[$field])) {
                        $uploadedDocs[$field] = $prevDocs[$field];
                    }
                }
            }
        }

        // Normalize all uploaded doc paths to lowercase string
        foreach ($uploadedDocs as $field => $path) {
            if (is_string($path) && !empty($path)) {
                $uploadedDocs[$field] = strtolower(trim($path));
            }
        }

        if (!$isUpdate) {
            $noRegistrasi = 'SPMB-2026-' . $schoolCode . '-' . rand(10000, 99999);
        }

        // Capture complete form details
        $allDetails = array_merge($request->except(['_token', 'registration_id', 'pas_foto', 'ktp_ortu', 'kartu_keluarga', 'akta_kelahiran', 'bukti_transfer']), [
            'nik_siswa' => $cleanNikSiswa,
            'nik_ayah' => $cleanNikAyah,
            'nik_ibu' => $cleanNikIbu,
            'no_hp_ayah' => $cleanPhone,
            'no_hp_ibu' => $cleanPhoneIbu,
            'info_pendaftaran' => $infoPendaftaranStr,
            'info_pendaftaran_lainnya' => $request->info_pendaftaran_lainnya,
            'registration_fee' => $registrationFee,
            'uploaded_docs' => $uploadedDocs,
            'submitted_at' => $isUpdate ? ($existingReg->details_json['submitted_at'] ?? now()->toDateTimeString()) : now()->toDateTimeString(),
            'updated_at_spmb' => now()->toDateTimeString(),
        ]);

        // Auto uppercase all text fields for neat & formal administrative recording
        $uppercaseFields = function($data) use (&$uppercaseFields) {
            $result = [];
            foreach ($data as $key => $val) {
                if ($key === 'uploaded_docs') {
                    // PRESERVE exact document path casing (never uppercase file URLs or names!)
                    $result[$key] = $val;
                    continue;
                }
                if (is_array($val)) {
                    $result[$key] = $uppercaseFields($val);
                } elseif (is_string($val)) {
                    $k = strtolower($key);
                    if (str_contains($k, 'email') || str_contains($k, 'url') || str_contains($k, 'file') || str_contains($k, 'token') || str_contains($k, 'path') || str_contains($k, 'uploaded') || str_starts_with($val, '/uploads/') || str_starts_with($val, 'uploads/')) {
                        $result[$key] = trim($val);
                    } else {
                        $result[$key] = mb_strtoupper(trim($val), 'UTF-8');
                    }
                } else {
                    $result[$key] = $val;
                }
            }
            return $result;
        };
        $allDetails = $uppercaseFields($allDetails);
        $allDetails['uploaded_docs'] = $uploadedDocs;

        // Ensure status_ortu has default
        if (empty($allDetails['status_ortu'])) {
            $allDetails['status_ortu'] = 'AYAH DAN IBU MASIH ADA';
        }
        // Synchronize status_tempat_tinggal & tempat_tinggal_anak
        if (!empty($allDetails['status_tempat_tinggal']) && empty($allDetails['tempat_tinggal_anak'])) {
            $allDetails['tempat_tinggal_anak'] = $allDetails['status_tempat_tinggal'];
        } elseif (!empty($allDetails['tempat_tinggal_anak']) && empty($allDetails['status_tempat_tinggal'])) {
            $allDetails['status_tempat_tinggal'] = $allDetails['tempat_tinggal_anak'];
        }

        // Default alumni previous school if left blank
        $sekolahAsalInput = trim($request->sekolah_asal ?? '');
        $katAsal = strtoupper(trim($request->kategori_sekolah_asal ?? ''));
        if (empty($sekolahAsalInput) && str_contains($katAsal, 'ALUMNI')) {
            $unitTarget = strtoupper(trim($request->school_code ?? ''));
            if (in_array($unitTarget, ['SD', 'SDIT'])) $sekolahAsalInput = 'TKIT ROBBANI OGAN ILIR';
            elseif (in_array($unitTarget, ['SMP', 'SMPIT'])) $sekolahAsalInput = 'SD IT ROBBANI OGAN ILIR';
            elseif (in_array($unitTarget, ['SMA', 'SMAIT'])) $sekolahAsalInput = 'SMP IT ROBBANI OGAN ILIR';
            elseif (in_array($unitTarget, ['TK', 'TKIT'])) $sekolahAsalInput = 'KB ROBBANI OGAN ILIR';
            else $sekolahAsalInput = 'SIT ROBBANI OGAN ILIR';
            $allDetails['sekolah_asal'] = $sekolahAsalInput;
        }
        $finalPreviousSchool = mb_strtoupper($sekolahAsalInput ?: ($allDetails['jenjang_sekolah_asal'] ?? '-'), 'UTF-8');

        if ($isUpdate) {
            $existingReg->update([
                'full_name' => mb_strtoupper(trim($request->nama_lengkap), 'UTF-8'),
                'parent_name' => mb_strtoupper(trim($request->nama_ayah), 'UTF-8'),
                'phone_number' => $cleanPhone ?: trim($request->no_hp_ayah),
                'previous_school' => $finalPreviousSchool,
                'fee_paid' => !empty($uploadedDocs['bukti_transfer']),
                'details_json' => $allDetails,
            ]);
            $reg = $existingReg;

            try {
                \App\Models\AuditLog::create([
                    'user_id' => 1,
                    'action' => 'PERBAIKAN DATA SPMB ONLINE',
                    'model_type' => 'PpdbRegistration',
                    'model_id' => $reg->id,
                    'ip_address' => request()->ip(),
                ]);
            } catch(\Throwable $e) {}
        } else {
            $reg = \App\Models\PpdbRegistration::create([
                'school_id' => $schoolObj->id ?? 1,
                'registration_number' => $noRegistrasi,
                'full_name' => mb_strtoupper(trim($request->nama_lengkap), 'UTF-8'),
                'parent_name' => mb_strtoupper(trim($request->nama_ayah), 'UTF-8'),
                'phone_number' => $cleanPhone ?: trim($request->no_hp_ayah),
                'target_level' => strtoupper($schoolCode),
                'previous_school' => $finalPreviousSchool,
                'status' => 'PENDING',
                'registration_fee' => $registrationFee,
                'fee_paid' => !empty($uploadedDocs['bukti_transfer']),
                'details_json' => $allDetails,
            ]);

            try {
                \App\Models\AuditLog::create([
                    'user_id' => 1,
                    'action' => 'PENDAFTARAN SPMB ONLINE',
                    'model_type' => 'PpdbRegistration',
                    'model_id' => $reg->id,
                    'ip_address' => request()->ip(),
                ]);
            } catch(\Throwable $e) {}
        }

        $authorized = (array) session('authorized_spmb_ids', []);
        if (!in_array((int) $reg->id, $authorized, true)) {
            $authorized[] = (int) $reg->id;
            session(['authorized_spmb_ids' => $authorized]);
        }
        $spmbToken = self::generateSpmbAccessToken((int) $reg->id, (string) $reg->registration_number);

        $redirectUrl = route('school.spmb.form');
        if (request()->routeIs('subdomain.spmb*') || request()->getHost() === 'spmb.sitrobbani.sch.id' || request()->getHost() === 'ppdb.sitrobbani.sch.id') {
            $redirectUrl = route('subdomain.spmb.form');
        }

        return redirect()->to($redirectUrl)->with('spmb_success_data', [
            'registration_id' => $reg->id,
            'spmb_token' => $spmbToken,
            'registration_number' => $noRegistrasi,
            'student_name' => $reg->full_name,
            'target_level' => $schoolCode,
            'parent_name' => $reg->parent_name,
            'parent_phone' => $reg->phone_number,
            'registration_fee' => $registrationFee,
            'fee_paid' => $reg->fee_paid,
            'previous_school' => $reg->previous_school,
            'details' => $allDetails,
            'is_updated' => $isUpdate,
            'date' => now()->translatedFormat('d F Y H:i'),
        ])->with('success', $isUpdate ? 'Data pendaftaran nomor ' . $noRegistrasi . ' berhasil diperbarui!' : null);
    }

    public function downloadSpmbPdf($id)
    {
        $settings = $this->getSettings();

        if (is_numeric($id)) {
            $registration = \App\Models\PpdbRegistration::findOrFail($id);
            if (!$this->authorizeSpmbAccess($registration, request())) {
                abort(403, 'Akses tidak sah: Silakan buka berkas PDF melalui hasil Cek Status SPMB atau sertakan token verifikasi.');
            }
        } else {
            $registration = \App\Models\PpdbRegistration::where('registration_number', $id)->firstOrFail();
        }

        return view('school.spmb_pdf', compact('settings', 'registration'));
    }

    public function verifySpmb($regNumber)
    {
        $settings = $this->getSettings();
        $registration = \App\Models\PpdbRegistration::where('registration_number', $regNumber)->firstOrFail();
        return view('school.spmb_verify', compact('settings', 'registration'));
    }

    public function eSppCheck(?Request $request = null)
    {
        $request = $request ?? request();
        $settings = $this->getSettings();
        $student = null;
        $bills = collect();
        $rateLimited = false;

        if ($request->filled('nisn')) {
            $rateKey = 'espp-check:' . $request->ip();
            if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($rateKey, 20)) {
                $rateLimited = true;
            } else {
                \Illuminate\Support\Facades\RateLimiter::hit($rateKey, 60);
                $q = trim((string) $request->input('nisn'));
                if (mb_strlen($q) >= 4) {
                    $student = Student::with('school')
                        ->where('nisn', $q)
                        ->orWhere('nis', $q)
                        ->first();
                    if ($student) {
                        $bills = \App\Models\SppBill::where('student_id', $student->id)
                            ->orderBy('created_at', 'desc')
                            ->get();
                    }
                }
            }
        }

        return view('school.espp', compact('settings', 'student', 'bills', 'rateLimited'));
    }

    public function getSettings()
    {
        return [
            'school_name' => SiteSetting::get('school_name', 'Yayasan Generasi Robbani Sumatera Selatan'),
            'tagline' => SiteSetting::get('tagline', 'Official Website Sekolah Islam Terpadu Robbani Ogan Ilir (KB/TKIT, SD IT, SMP IT, SMA IT Plus Robbani)'),
            'hero_badge' => SiteSetting::get('hero_badge', 'SPMB Online 2026/2027 Telah Dibuka'),
            'hero_title' => SiteSetting::get('hero_title', 'Sekolah Islam Terpadu Robbani Ogan Ilir'),
            'hero_desc' => SiteSetting::get('hero_desc', 'Yayasan Generasi Robbani Sumatera Selatan menyelenggarakan pendidikan Islam Terpadu unggul dari jenjang KB/TKIT Robbani, SD IT Robbani, SMP IT Robbani, hingga SMA IT Plus Robbani di Ogan Ilir.'),
            'hero_bg_image' => SiteSetting::get('hero_bg_image', '/uploads/cms/hero_bg_6a7f4563c3595_1786725731.webp'),
            'hero_banner_opacity' => SiteSetting::get('hero_banner_opacity', '72'),
            'quick_menu_title' => SiteSetting::get('quick_menu_title', 'Menu Utama & Akses Cepat SIT Robbani'),
            'quick_menu_subtitle' => SiteSetting::get('quick_menu_subtitle', 'Navigasi langsung ke halaman khusus informasi, pendaftaran, galeri, dan layanan sekolah'),
            'quick_menu_cta_text' => SiteSetting::get('quick_menu_cta_text', 'Portal Layanan Terpadu'),
            'quick_menu_cta_url' => SiteSetting::get('quick_menu_cta_url', '/layanan'),
            'principal_greeting' => SiteSetting::get('principal_greeting', 'Assalamu\'alaikum Warahmatullahi Wabarakatuh. Selamat datang di portal resmi Yayasan Generasi Robbani Sumatera Selatan. Kami berkomitmen mendidik ananda menjadi pribadi beriman, bertakwa, berakhlak karimah, hafidz Al-Qur\'an, serta menguasai ilmu pengetahuan dan teknologi.'),
            'principal_name' => SiteSetting::get('principal_name', 'Sughesti Wulandari, S.Pd'),
            'principal_title' => SiteSetting::get('principal_title', 'Ketua Yayasan Generasi Robbani Sumatera Selatan'),
            'principal_photo' => $this->resolvePublicImage(SiteSetting::get('principal_photo'), '/images/sughesti_wulandari.webp'),
            'ppdb_status' => SiteSetting::get('ppdb_status', 'SPMB 2026/2027 Telah Dibuka'),
            'ppdb_title' => SiteSetting::get('ppdb_title', 'Sistem Penerimaan Murid Baru (SPMB)'),
            'ppdb_desc' => SiteSetting::get('ppdb_desc', 'Ayo Menjadi Bagian SIT Robbani Ogan Ilir Tahun Ajaran 2026/2027 untuk jenjang KB/TKIT, SD IT, SMP IT, & SMA IT Plus Robbani melalui Portal SPMB Online.'),
            'contact_phone' => SiteSetting::get('contact_phone', '0811-747-472'),
            'contact_whatsapp' => SiteSetting::get('contact_whatsapp', SiteSetting::get('contact_phone', '0811-747-472')),
            'contact_email' => SiteSetting::get('contact_email', 'info@sitrobbani.sch.id'),
            'contact_address' => SiteSetting::get('contact_address', 'KPA SIT Robbani: Jl. Sarjana Blok A.25, Timbangan, Indralaya, Kab. Ogan Ilir, Sumatera Selatan'),
            'contact_hours' => SiteSetting::get('contact_hours', 'Senin – Jumat, 07.30 – 16.00 WIB'),
            'contact_maps_embed' => SiteSetting::get('contact_maps_embed', 'https://maps.google.com/maps?q=SIT+Robbani+Indralaya+Ogan+Ilir&t=&z=15&ie=UTF8&iwloc=&output=embed'),
            'social_youtube' => SiteSetting::get('social_youtube', 'https://www.youtube.com/@sitrobbanioganilir8496'),
            'social_instagram' => SiteSetting::get('social_instagram', 'https://instagram.com/sitrobbani'),
            'social_facebook' => SiteSetting::get('social_facebook', 'https://facebook.com/sitrobbani'),
            'social_tiktok' => SiteSetting::get('social_tiktok', ''),
            'website_theme' => SiteSetting::get('website_theme', 'theme-emerald'),
            'website_favicon' => SiteSetting::get('website_favicon', '/favicon.png'),
            'social_share_image' => SiteSetting::get('social_share_image', '/images/og_share_robbani.png'),
            'school_logo' => SiteSetting::get('school_logo', SiteSetting::get('logo_light', '/images/logo-robbani-official.png')),
            'logo_light' => SiteSetting::get('logo_light', SiteSetting::get('school_logo', '/images/logo-robbani-official.png')),
            'logo_dark' => SiteSetting::get('logo_dark', SiteSetting::get('school_logo', '/images/logo-robbani-official.png')),
        ];
    }

    public function getNewsData()
    {
        $cmsJson = SiteSetting::get('cms_news_data');
        if ($cmsJson) {
            $data = json_decode($cmsJson, true);
            if (is_array($data) && count($data) > 0) {
                // Deduplicate by title slug & sort newest first
                $uniqueMap = [];
                foreach ($data as $item) {
                    $key = \Illuminate\Support\Str::slug($item['title'] ?? '');
                    if (!empty($key) && !isset($uniqueMap[$key])) {
                        $uniqueMap[$key] = $item;
                    }
                }
                foreach ($uniqueMap as &$uItem) {
                    if (!empty($uItem['image']) && (str_contains($uItem['image'], 'post_1787071061') || str_contains($uItem['image'], 'img20251124075603-scaled_0267776a'))) {
                        $uItem['image'] = '/uploads/media/smpit_post_IMG20251124075603-scaled_6e6f5f2c.jpg';
                    }
                }
                unset($uItem);
                $data = array_values($uniqueMap);
                usort($data, function($a, $b) {
                    $tA = isset($a['timestamp']) ? (int)$a['timestamp'] : strtotime($a['date'] ?? 'now');
                    $tB = isset($b['timestamp']) ? (int)$b['timestamp'] : strtotime($b['date'] ?? 'now');
                    return $tB <=> $tA;
                });
                return $data;
            }
        }

        return [
            [
                'title' => 'Puncak Tema & Pentas Seni Cilik Siswa KB/TKIT Robbani Ogan Ilir',
                'slug' => 'puncak-tema-pentas-seni-cilik-siswa-kbtkit-robbani-ogan-ilir',
                'category' => 'KB/TKIT',
                'date' => '12 Agustus 2026',
                'author' => 'Humas KB/TKIT Robbani',
                'image' => '/uploads/media/img20220127093650-scaled_e1faddf6.jpg',
                'excerpt' => 'Keceriaan dan kebersamaan siswa cilik KB/TKIT Robbani Ogan Ilir saat mengekspresikan bakat hafalan surah pendek, doa harian, & kreasi mewarnai bersama bundanya.',
                'content' => 'Ogan Ilir - Suasana penuh warna dan keceriaan mewarnai aula KB/TKIT Robbani Ogan Ilir dalam gelaran Puncak Tema & Pentas Seni Cilik Siswa Usia Dini Tahun Ajaran 2026/2027.<br><br>Acara ini diselenggarakan sebagai wadah apresiasi tumbuh kembang, keberanian, dan kreativitas siswa cilik KB/TKIT Robbani setelah menyelesaikan tema pembelajaran semester ganjil.<br><br>Para siswa dengan percaya diri menampilkan unjuk bakat hafalan surah-surah pendek Al-Qur\'an (Juz Amma), perkataan thoyyibah, doa harian, tarian kreasi nusantara islami, serta fashion show pakaian adat.<br><br>Kepala KB/TKIT Robbani, Ani Oktar Yansi, S.Pd.I, menyampaikan rasa syukur dan haru atas perkembangan adab dan kemandirian ananda.'
            ],
            [
                'title' => 'Pramuka SIT & Supercamp Karakter Siswa SD IT Robbani 2026',
                'slug' => 'pramuka-sit-supercamp-karakter-siswa-sdit-robbani-2026',
                'unit' => 'sdit',
                'category' => 'SD IT',
                'date' => '08 Agustus 2026',
                'author' => 'Pembina Pramuka SD IT',
                'image' => '/uploads/media/1-e1643012044561_a09877b7.jpeg',
                'excerpt' => 'Pelatihan kemandirian, ketangkasan, dan mabit malam bina iman takwa siswa penggalang SD IT Robbani Ogan Ilir.',
                'content' => 'Ogan Ilir - Ratusan siswa penggalang Sekolah Dasar Islam Terpadu (SD IT) Robbani Ogan Ilir antusias mengikuti kegiatan Perkemahan Sabtu-Minggu (Persami) & Supercamp Karakter Pramuka SIT 2026 di Bumi Perkemahan Kampus Terpadu Robbani.<br><br>Kegiatan yang mengusung tema "Tangguh, Mandiri, Berakhlak Karimah, dan Siap Memimpin"ini diisi dengan berbagai materi ketangkasan, sandi morse, pioneering tali temali, penjelajahan alam halang rintang, serta pertunjukan api unggun.'
            ],
            [
                'title' => 'Kepala SMP IT Robbani Ogan Ilir Raih Peserta Terbaik III pada Diklat Manajemen Kepala Sekolah Sumatera Selatan 2026',
                'slug' => 'kepsek-smp-it-robbani-raih-peserta-terbaik-iii',
                'unit' => 'smpit',
                'category' => 'SMP IT',
                'date' => '31 Juli 2026',
                'author' => 'Humas SIT Robbani',
                'image' => '/uploads/media/smpit_post_IMG20251124075603-scaled_6e6f5f2c.jpg',
                'excerpt' => 'Alhamdulillah, Tia Wulandari, S.Pd., Kepala SMP IT Robbani Ogan Ilir berhasil meraih Penghargaan Peserta Terbaik III dalam Diklat Manajemen Kepala Sekolah tingkat Provinsi Sumatera Selatan.',
                'content' => 'Ogan Ilir - Sebuah kebanggaan besar kembali diukir oleh keluarga besar Sekolah Islam Terpadu (SIT) Robbani Ogan Ilir. Ibu Tia Wulandari, S.Pd., Kepala SMP IT Robbani Ogan Ilir, berhasil meraih penghargaan sebagai Peserta Terbaik III pada Diklat Manajemen Kepala Sekolah tingkat Provinsi Sumatera Selatan Tahun 2026.'
            ],
            [
                'title' => 'Siswa SMA IT Plus Robbani Lolos Seleksi PTN Favorit & Beasiswa Luar Negeri 2026',
                'slug' => 'siswa-smait-robbani-lolos-seleksi-ptn-favorit-beasiswa-luar-negeri-2026',
                'unit' => 'smait',
                'category' => 'SMA IT Plus',
                'date' => '20 Juli 2026',
                'author' => 'Tim Bimbingan Konseling SMA IT Plus',
                'image' => '/uploads/media/5_b3b7f870.jpg',
                'excerpt' => 'Capaian membanggakan alumni SMA IT Plus Robbani tembus jalur SNBP, SNBT, dan beasiswa perguruan tinggi ternama di dalam maupun luar negeri.',
                'content' => 'Ogan Ilir - Kualitas lulusan Sekolah Menengah Atas Islam Terpadu (SMA IT Plus) Robbani Ogan Ilir kembali terbukti di kancah nasional dan internasional. Berdasarkan pengumuman resmi kelulusan PTN 2026, puluhan alumni SMA IT Plus Robbani berhasil diterima di Perguruan Tinggi Negeri (PTN) favorit seperti Universitas Sriwijaya, ITB, UGM, UNDIP, serta Universitas Al-Azhar Kairo.'
            ],
            [
                'title' => 'Kegiatan Fun Cooking & Edukasi Gizi Siswa Usia Dini TKIT Robbani',
                'slug' => 'kegiatan-fun-cooking-edukasi-gizi-siswa-usia-dini-tkit-robbani',
                'category' => 'KB/TKIT',
                'date' => '05 Juli 2026',
                'author' => 'Tim Kurikulum TKIT',
                'image' => '/uploads/media/3_0996b3f3.png',
                'excerpt' => 'Mengenalkan makanan sehat halal dan thoyyib sejak dini melalui praktik memasak menyenangkan bersama ustazah dan wali murid.',
                'content' => 'Ogan Ilir - Para siswa cilik KB/TKIT Robbani antusias mengikuti kegiatan Fun Cooking & Edukasi Makanan Sehat Halalan Thoyyiban di halaman sekolah.'
            ],
            [
                'title' => 'Munaqosyah Tahfidz Juz 29 & 30 Terbuka SD IT Robbani Ogan Ilir',
                'slug' => 'munaqosyah-tahfidz-juz-29-30-terbuka-sdit-robbani-ogan-ilir',
                'unit' => 'sdit',
                'category' => 'SD IT',
                'date' => '18 Juni 2026',
                'author' => 'Tim Al-Qur\'an SD IT',
                'image' => '/uploads/media/2_7c039504.png',
                'excerpt' => 'Ujian hafalan Al-Qur\'an terbuka siswa SD IT Robbani di hadapan para penguji munaqisy dan orang tua siswa.',
                'content' => 'Ogan Ilir - Puluhan siswa SD IT Robbani Ogan Ilir mengikuti ujian Munaqosyah Tahfidz Al-Qur\'an Juz 29 dan 30 secara terbuka di Masjid Kampus Robbani.'
            ]
        ];

        return $newsList;
    }

    public function getArticleData()
    {
        $cmsJson = SiteSetting::get('cms_article_data');
        $data = [];
        if ($cmsJson) {
            $parsed = json_decode($cmsJson, true);
            if (is_array($parsed) && count($parsed) > 0) {
                // Deduplicate by title slug
                $uniqueMap = [];
                foreach ($parsed as $item) {
                    $key = \Illuminate\Support\Str::slug($item['title'] ?? '');
                    if (!empty($key) && !isset($uniqueMap[$key])) {
                        $uniqueMap[$key] = $item;
                    }
                }
                $data = array_values($uniqueMap);
            }
        }

        if (empty($data)) {
            $data = [
                [
                    'title' => 'Tata Cara Sholat Tasbih dan Keutamaannya',
                    'slug' => 'tata-cara-sholat-tasbih-dan-keutamaannya',
                    'category' => 'Artikel Keislaman',
                    'date' => '06 Maret 2026',
                    'author' => 'Tim Bina Pribadi Islami',
                    'image' => '/images/hero_3d_illustration_1786347707126.png',
                    'excerpt' => 'Sholat Tasbih merupakan salah satu sholat sunnah yang dianjurkan untuk dikerjakan oleh umat Islam. Sholat ini memiliki keistimewaan karena di dalamnya dipenuhi kalimat tasbih.',
                    'content' => 'Sholat Tasbih merupakan salah satu sholat sunnah yang dianjurkan untuk dikerjakan oleh umat Islam, baik dilaksanakan pada siang hari maupun malam hari.<br><br><strong>Keutamaan Sholat Tasbih:</strong><br>1. Menggugurkan dosa-dosa kecil maupun besar.<br>2. Menjadikan hati lebih tenang dan dekat dengan Allah SWT.<br>3. Meneladani sunnah Rasulullah SAW dan arahan kepada Sayyidina Abbas RA.<br><br><strong>Tata Cara Pelaksanaan:</strong><br>Sholat Tasbih dikerjakan sebanyak 4 rakaat. Dalam setiap rakaatnya, dibaca kalimat tasbih <i>"Subhanallah walhamdulillah wala ilaha illallah wallahu akbar"</i> sebanyak 75 kali (total 300 kali tasbih dalam 4 rakaat).'
                ],
                [
                    'title' => 'Membangun Karakter Robbani Melalui Pembiasaan Mutabaah Yaumiyah & Bina Pribadi Islami',
                    'slug' => 'membangun-karakter-rabbani-melalui-mutabaah-yaumiyah-bpi',
                    'category' => 'Artikel Edukasi',
                    'date' => '18 Februari 2026',
                    'author' => 'Tim Kurikulum JSIT',
                    'image' => '/images/bpi_mutabaah_3d_1786347836635.png',
                    'excerpt' => 'Pembentukan karakter generasi Robbani diawali dengan pembiasaan sholat 5 waktu tepat waktu, tilawah Al-Qur\'an, hafalan ziyadah, dan keterlibatan aktif wali murid.',
                    'content' => 'Pembentukan karakter siswa tidak hanya cukup dilakukan melalui teori di dalam kelas, namun membutuhkan pembiasaan (amaliyah yaumiyah) yang konsisten.<br><br>Melalui modul Bina Pribadi Islami (BPI) dan Mutabaah Yaumiyah di SIT Robbani Ogan Ilir, siswa dibimbing untuk melatih kedisiplinan ibadah mandiri: Sholat Fardhu tepat waktu, Sholat Dhuha, Tahajud, Tilawah harian, hafalan ayat Al-Qur\'an, serta bakti kepada orang tua.'
                ]
            ];
        }

        // Sort DESC by date/timestamp
        usort($data, function($a, $b) {
            $tA = isset($a['timestamp']) ? (int)$a['timestamp'] : strtotime($a['date'] ?? 'now');
            $tB = isset($b['timestamp']) ? (int)$b['timestamp'] : strtotime($b['date'] ?? 'now');
            return $tB <=> $tA;
        });

        return $data;
    }

    public function getFacilityData()
    {
        $cmsJson = SiteSetting::get('cms_facility_data');
        if ($cmsJson) {
            $data = json_decode($cmsJson, true);
            if (is_array($data) && count($data) > 0) {
                return $data;
            }
        }

        return [
            [
                'title' => 'Ruang Kelas Nyaman Ber-AC',
                'desc' => 'Setiap ruang kelas di SIT Robbani Ogan Ilir dilengkapi dengan pendingin udara (AC), pencahayaan optimal, loker siswa, dan perlengkapan multimedia LCD proyektor.',
                'icon' => '❄',
                'image' => '/images/mockup_desktop_1.png'
            ],
            [
                'title' => 'Masjid & Sarana Ibadah',
                'desc' => 'Pusat pembinaan karakter spiritual siswa untuk pelaksanaan sholat berjamaah, halaqah Tahfidz Al-Qur\'an, dan kegiatan Bina Pribadi Islami (BPI).',
                'icon' => '',
                'image' => '/images/hero_3d_illustration_1786347707126.png'
            ],
            [
                'title' => 'Perpustakaan Digital & E-Library',
                'desc' => 'Fasilitas perpustakaan fisik dan digital (E-Library) dengan koleksi ribuan buku pelajaran, sains, keislaman, majalah anak, dan literasi umum.',
                'icon' => '',
                'image' => '/images/mockup_desktop_2.png'
            ],
            [
                'title' => 'Laboratorium Komputer & IT',
                'desc' => 'Sarana laboratorium komputer modern terintegrasi jaringan internet tinggi untuk pembelajaran literasi digital, koding, dan Asesmen Nasional (ANBK).',
                'icon' => '',
                'image' => '/images/mockup_desktop_3.png'
            ],
            [
                'title' => 'Playground & Arena Olahraga',
                'desc' => 'Fasilitas bermain anak usia dini (outdoor playground) dan lapangan olahraga serbaguna untuk olahraga futsal, basket, bulutangkis, dan panahan.',
                'icon' => '⚽',
                'image' => '/images/mockup_desktop_4.png'
            ],
            [
                'title' => 'Keamanan CCTV & Satpam 24 Jam',
                'desc' => 'Lingkungan sekolah dipantau sistem keamanan CCTV terpadu di setiap sudut dan petugas keamanan (security) siap siaga 24 jam demi kenyamanan peserta didik.',
                'icon' => '',
                'image' => '/images/mockup_desktop_5.png'
            ]
        ];
    }

    public function getVideoData()
    {
        $cmsJson = SiteSetting::get('cms_video_data');
        if ($cmsJson) {
            $data = json_decode($cmsJson, true);
            if (is_array($data) && count($data) > 0) {
                return $data;
            }
        }

        return [
            [
                'title' => 'JINGLE SIT ROBBANI OGAN ILIR',
                'category' => 'Profil Video',
                'duration' => '03:15',
                'youtube_id' => 'Q-vZ49vP1_c',
                'thumbnail' => 'https://img.youtube.com/vi/Q-vZ49vP1_c/hqdefault.jpg',
                'desc' => 'Jingle resmi Sekolah Islam Terpadu (SIT) Robbani Ogan Ilir - Membangun Generasi Qur\'ani dan Berakhlak Karimah.'
            ],
            [
                'title' => 'After Movie Masa Pengenalan Lingkungan Sekolah (MPLS) SIT Robbani Ogan Ilir 2026',
                'category' => 'Dokumentasi Acara',
                'duration' => '04:30',
                'youtube_id' => '8yp0GZL27fU',
                'thumbnail' => 'https://img.youtube.com/vi/8yp0GZL27fU/hqdefault.jpg',
                'desc' => 'Keseruan dan antusiasme siswa baru dalam rangkaian kegiatan Masa Pengenalan Lingkungan Sekolah (MPLS) 2026.'
            ],
            [
                'title' => 'Wisuda Tahfidz & Haflah Akhirussanah 2026 | After Movie SIT Robbani Ogan Ilir',
                'category' => 'Wisuda Tahfidz',
                'duration' => '06:45',
                'youtube_id' => 'lhFR6TrEWxY',
                'thumbnail' => 'https://img.youtube.com/vi/lhFR6TrEWxY/hqdefault.jpg',
                'desc' => 'Momen khidmat dan haru prosesi wisuda tahfidz Al-Qur’an serta pelepasan siswa SIT Robbani Ogan Ilir.'
            ],
            [
                'title' => 'Tebar Kebahagiaan Idul Adha 1447 H | After Movie Qurban Dompet Sosial Robbani 2026',
                'category' => 'Kegiatan Sosial',
                'duration' => '05:10',
                'youtube_id' => '9gBk0Fss9yw',
                'thumbnail' => 'https://img.youtube.com/vi/9gBk0Fss9yw/hqdefault.jpg',
                'desc' => 'Penyembelihan dan pendistribusian hewan qurban bersama Dompet Sosial Robbani Peduli untuk masyarakat.'
            ],
            [
                'title' => '[After Movie] Manasik Haji Anak KB TK IT Robbani Ogan Ilir 2026',
                'category' => 'KB/TKIT',
                'duration' => '03:50',
                'youtube_id' => '5ifsHX2orZ8',
                'thumbnail' => 'https://img.youtube.com/vi/5ifsHX2orZ8/hqdefault.jpg',
                'desc' => 'Praktik manasik haji cilik siswa KB/TKIT Robbani Ogan Ilir mengenalkan rukun Islam kelima sejak usia dini.'
            ],
            [
                'title' => 'Lucunya Kartini Cilik! After Movie Kartini Day KB TK Islam Terpadu Robbani Ogan Ilir 2026',
                'category' => 'KB/TKIT',
                'duration' => '04:15',
                'youtube_id' => 'Vj0e1PCWqJo',
                'thumbnail' => 'https://img.youtube.com/vi/Vj0e1PCWqJo/hqdefault.jpg',
                'desc' => 'Pentas seni, fashion show pakaian adat nusantara, dan ekspresi keberanian siswa usia dini KB/TKIT Robbani.'
            ],
            [
                'title' => 'After Movie Qur’an Camp 2026 SD IT Robbani | Momen Tak Terlupakan',
                'category' => 'SD IT',
                'duration' => '05:40',
                'youtube_id' => 'ug0lt6LlYSs',
                'thumbnail' => 'https://img.youtube.com/vi/ug0lt6LlYSs/hqdefault.jpg',
                'desc' => 'Perkemahan Qur\'an Camp siswa SD IT Robbani mengasah hafalan Al-Qur\'an, kemandirian, dan ukhuwah islamiyah.'
            ],
            [
                'title' => 'Belajar Sambil Wisata Edukasi KB-TKIT Robbani Goes to UNSRI',
                'category' => 'KB/TKIT',
                'duration' => '03:45',
                'youtube_id' => 'tFjiILUphjY',
                'thumbnail' => 'https://img.youtube.com/vi/tFjiILUphjY/hqdefault.jpg',
                'desc' => 'Kunjungan field trip edukatif siswa cilik KB-TKIT Robbani mengenal kampus dan lingkungan alam terbuka.'
            ],
            [
                'title' => 'Robbani Talent Show Bikin Terpukau | After Movie SMP IT Robbani 2026',
                'category' => 'SMP IT',
                'duration' => '06:12',
                'youtube_id' => 'cCRXQhYNF38',
                'thumbnail' => 'https://img.youtube.com/vi/cCRXQhYNF38/hqdefault.jpg',
                'desc' => 'Unjuk bakat seni islami, pidato 3 bahasa, sains koding digital, dan kreasi siswa SMP IT Robbani Ogan Ilir.'
            ],
            [
                'title' => 'Anak KB-TK IT Robbani Belajar Pesawat di Poltekbang Palembang [After Movie 2026]',
                'category' => 'KB/TKIT',
                'duration' => '04:20',
                'youtube_id' => 'RyVRofyKPP0',
                'thumbnail' => 'https://img.youtube.com/vi/RyVRofyKPP0/hqdefault.jpg',
                'desc' => 'Eksplorasi dunia penerbangan dan edukasi cita-cita siswa usia dini di Politeknik Penerbangan Palembang.'
            ],
            [
                'title' => 'After Movie Pesantren Ramadhan SD Islam Terpadu Robbani Ogan Ilir 2026',
                'category' => 'SD IT',
                'duration' => '05:05',
                'youtube_id' => 'wWCsYWuLbMI',
                'thumbnail' => 'https://img.youtube.com/vi/wWCsYWuLbMI/hqdefault.jpg',
                'desc' => 'Keseruan kegiatan pesantren kilat Ramadhan, tadarus Al-Qur\'an, dan santunan anak yatim SD IT Robbani.'
            ],
            [
                'title' => 'After Movie Pesantren Ramadhan SMP Islam Terpadu Robbani Ogan Ilir 2026',
                'category' => 'SMP IT',
                'duration' => '05:30',
                'youtube_id' => 'oZBAzQdiLK0',
                'thumbnail' => 'https://img.youtube.com/vi/oZBAzQdiLK0/hqdefault.jpg',
                'desc' => 'Mabit malam bina iman takwa, kajian fiqih remaja, dan qiyamul lail siswa SMP IT Robbani Ogan Ilir.'
            ]
        ];
    }

    public function getAgendaData()
    {
        $cmsJson = SiteSetting::get('cms_agenda_data');
        if ($cmsJson) {
            $data = json_decode($cmsJson, true);
            if (is_array($data) && count($data) > 0) {
                return $data;
            }
        }

        return [
            [
                'title' => 'Simulasi ANBK & Asesmen Digital Berbasis Komputer',
                'date_day' => '25',
                'date_month' => 'AGU',
                'year' => '2026',
                'time' => '07.30 - 12.00 WIB',
                'location' => 'Lab Komputer SMP IT & SMA IT Plus Robbani',
                'category' => 'Akademik'
            ],
            [
                'title' => 'Supercamp Tahfidz Al-Qur’an & Mabit Siswa',
                'date_day' => '10',
                'date_month' => 'SEP',
                'year' => '2026',
                'time' => '16.00 WIB - Selesai',
                'location' => 'Masjid Utama SIT Robbani Ogan Ilir',
                'category' => 'BPI & Tahfidz'
            ],
            [
                'title' => 'Peringatan Hari Sumpah Pemuda & Panggung Aksi Siswa',
                'date_day' => '28',
                'date_month' => 'OKT',
                'year' => '2026',
                'time' => '08.00 - 15.00 WIB',
                'location' => 'Aula Pertemuan Robbani',
                'category' => 'Kreativitas'
            ],
            [
                'title' => 'Penyerahan Laporan Hasil Belajar (Rapor) Semester Ganjil',
                'date_day' => '18',
                'date_month' => 'DES',
                'year' => '2026',
                'time' => '08.00 - 12.00 WIB',
                'location' => 'Gedung Unit KB/TK, SD, SMP, SMA',
                'category' => 'Rapor'
            ],
            [
                'title' => 'Olimpiade Sains & Seni Islam (OSSI) Antar Unit Robbani',
                'date_day' => '15',
                'date_month' => 'JAN',
                'year' => '2027',
                'time' => '07.30 - 16.00 WIB',
                'location' => 'Kompleks Terpadu SIT Robbani Ogan Ilir',
                'category' => 'Kompetisi'
            ]
        ];
    }

    public function getAnnouncementData()
    {
        $cmsJson = SiteSetting::get('cms_announcement_data');
        if ($cmsJson) {
            $data = json_decode($cmsJson, true);
            if (is_array($data) && count($data) > 0) {
                return $data;
            }
        }

        return [
            [
                'title' => 'Hasil Seleksi Administrasi Rekrutmen Guru & Pegawai TA 2026/2027',
                'date' => '07 Mei 2026',
                'category' => 'Rekrutmen SDM',
                'summary' => 'Peserta yang dinyatakan lulus tahap administrasi diwajibkan mengikuti Ujian Microteaching & Wawancara Keislaman.',
                'link' => route('school.berita.show', 'pengumuman-kelulusan-tahap-administrasi-rekrutmen-guru-dan-pegawai-sit-robbani-2026')
            ],
            [
                'title' => 'Pembukaan Pendaftaran SPMB Online Gelombang 1',
                'date' => '01 April 2026',
                'category' => 'SPMB Online',
                'summary' => 'Pendaftaran murid baru resmi dibuka untuk jenjang KB/TKIT, SD IT, SMP IT, dan SMA IT Plus Robbani Ogan Ilir.',
                'link' => route('school.spmb')
            ],
            [
                'title' => 'Edaran Pelaksanaan Penilaian Akhir Semester (PAS) Ganjil',
                'date' => '01 November 2026',
                'category' => 'Edaran Akademik',
                'summary' => 'Dihimbau kepada seluruh orang tua siswa untuk mendampingi belajar ananda selama pekan PAS berlangsung.',
                'link' => route('school.berita')
            ],
            [
                'title' => 'Jadwal Libur Semester & Penyegaran Awal Tahun Pelajaran',
                'date' => '20 Desember 2026',
                'category' => 'Pengumuman Resmi',
                'summary' => 'Informasi kalender pendidikan libur semester ganjil dan tanggal aktif kembali KBM semester genap.',
                'link' => route('school.berita')
            ],
            [
                'title' => 'Undangan Parent Teacher Meeting (PTM) Konsultasi Perkembangan Siswa',
                'date' => '10 Januari 2027',
                'category' => 'Wali Murid',
                'summary' => 'Pertemuan silaturahmi ustadz wali kelas dan orang tua murid mengenai evaluasi hafalan dan akademik ananda.',
                'link' => route('school.berita')
            ]
        ];
    }

    public function getPortalGalleryData(): array
    {
        $cmsJson = SiteSetting::get('cms_gallery_data');
        if ($cmsJson) {
            $data = json_decode($cmsJson, true);
            if (is_array($data) && count($data) > 0) {
                return array_values($data);
            }
        }

        return [
            [
                'title' => 'Wisuda & Haflah Tahfidz Al-Qur\'an Siswa',
                'category' => 'Wisuda & Tahfidz',
                'image' => '/uploads/media/1-e1643012044561_a09877b7.jpeg',
                'desc' => 'Momen khidmat wisuda tahfidz Al-Qur’an dan apresiasi capaian hafalan siswa SIT Robbani.'
            ],
            [
                'title' => 'Kompleks & Sarana Belajar SIT Robbani',
                'category' => 'Fasilitas Sekolah',
                'image' => '/uploads/media/2_7c039504.png',
                'desc' => 'Kompleks persekolahan yang asri, kondusif, dan dilengkapi sarana pembelajaran modern.'
            ],
            [
                'title' => 'Keceriaan Belajar Siswa KB/TKIT Robbani',
                'category' => 'KB/TKIT Robbani',
                'image' => '/uploads/media/img20220127093650-scaled_e1faddf6.jpg',
                'desc' => 'Aktivitas belajar motorik ceria, pengenalan adab islami, dan hafalan surah pendek sejak dini.'
            ],
            [
                'title' => 'Pembelajaran Digital & Lab Komputer',
                'category' => 'Sarana & Teknologi',
                'image' => '/uploads/media/3_0996b3f3.png',
                'desc' => 'Siswa berlatih koding, literasi digital interaktif, dan simulasi Asesmen Nasional.'
            ]
        ];
    }

    public function getGalleryData()
    {
        $merged = $this->getPortalGalleryData();
        $seenImages = [];
        foreach ($merged as $m) {
            $imgKey = $m['image'] ?? ($m['url'] ?? '');
            if ($imgKey !== '') {
                $seenImages[$imgKey] = true;
            }
        }

        $unitLabels = [
            'tkit' => 'KB/TKIT Robbani',
            'sdit' => 'SD IT Robbani',
            'smpit' => 'SMP IT Robbani',
            'smait' => 'SMA IT Plus Robbani',
        ];
        foreach ($unitLabels as $u => $uLabel) {
            $profileJson = SiteSetting::get('unit_profile_' . $u);
            if ($profileJson) {
                $prof = json_decode($profileJson, true);
                if (isset($prof['gallery']) && is_array($prof['gallery'])) {
                    foreach ($prof['gallery'] as $g) {
                        $imgKey = $g['image'] ?? ($g['url'] ?? '');
                        if ($imgKey !== '' && isset($seenImages[$imgKey])) {
                            continue;
                        }
                        if ($imgKey !== '') {
                            $seenImages[$imgKey] = true;
                        }
                        if (!isset($g['desc']) || empty($g['desc'])) {
                            $g['desc'] = "Dokumentasi kegiatan {$uLabel} Ogan Ilir.";
                        }
                        $merged[] = $g;
                    }
                }
            }
        }

        return array_values($merged);
    }

    public function getHeaderMenus()
    {
        $cmsJson = SiteSetting::get('cms_header_menus');
        $menus = [];
        if ($cmsJson) {
            $data = json_decode($cmsJson, true);
            if (is_array($data) && count($data) > 0) {
                $menus = $data;
            }
        }

        // Hapus menu e-spp secara permanen
        $menus = array_values(array_filter($menus, function($m) {
            $title = strtolower($m['title'] ?? '');
            $url = strtolower($m['url'] ?? '');
            return !str_contains($title, 'spp') && !str_contains($url, 'espp');
        }));

        if (empty($menus)) {
            $menus = [
                ['title' => 'Beranda', 'url' => route('home'), 'is_active' => true],
                ['title' => 'Profil', 'url' => route('school.profil'), 'is_active' => true],
                ['title' => 'Layanan', 'url' => route('school.layanan'), 'is_active' => true],
                ['title' => 'Unit', 'url' => url('/#unit-sekolah'), 'is_active' => true],
                ['title' => 'Berita', 'url' => route('school.berita'), 'is_active' => true],
                ['title' => 'Artikel', 'url' => route('school.artikel'), 'is_active' => true],
                ['title' => 'Fasilitas', 'url' => route('school.fasilitas'), 'is_active' => true],
                ['title' => 'Galeri', 'url' => url('/#galeri-sekolah'), 'is_active' => true],
            ];
        } else {
            $hasLayanan = false;
            foreach ($menus as &$m) {
                $t = strtolower($m['title'] ?? '');
                if ($t === 'beranda') {
                    $m['url'] = route('home');
                } elseif ($t === 'profil') {
                    $m['url'] = route('school.profil');
                } elseif ($t === 'layanan') {
                    $hasLayanan = true;
                    $m['url'] = route('school.layanan');
                } elseif ($t === 'unit' || str_contains($t, 'unit')) {
                    $m['url'] = url('/#unit-sekolah');
                } elseif ($t === 'berita') {
                    $m['url'] = route('school.berita');
                } elseif ($t === 'artikel') {
                    $m['url'] = route('school.artikel');
                } elseif ($t === 'sarana & prasarana' || $t === 'fasilitas' || str_contains($t, 'sarana')) {
                    $m['title'] = 'Fasilitas';
                    $m['url'] = route('school.fasilitas');
                } elseif ($t === 'galeri' || str_contains($t, 'galeri')) {
                    $m['url'] = url('/#galeri-sekolah');
                }
            }
            unset($m);
            if (!$hasLayanan) {
                // Insert Layanan right after Profil
                array_splice($menus, 2, 0, [['title' => 'Layanan', 'url' => route('school.layanan'), 'is_active' => true]]);
            }
        }

        return $menus;
    }

    /**
     * Handle Robbani AI Assistant Chat Requests (Integrated with Document RAG Knowledge Base & SmartEdu DB)
     */
    public function chatAi(Request $request)
    {
        try {
            $ip = $request->ip();
            $executed = \Illuminate\Support\Facades\RateLimiter::attempt(
                'chat-ai:' . $ip,
                $perMinute = 15,
                function() {},
                $decaySeconds = 60
            );

            if (!$executed) {
                return response()->json([
                    'status' => 'error',
                    'answer' => 'Mohon maaf, Anda mengirim terlalu banyak pesan dalam waktu singkat. Silakan tunggu 1 menit lagi untuk melanjutkan pertanyaan.'
                ]);
            }

            $message = trim($request->input('message', ''));
            if (empty($message)) {
                return response()->json([
                    'status' => 'error',
                    'answer' => 'Mohon maaf, pesan Anda tidak boleh kosong. Silakan tuliskan pertanyaan Anda seputar SIT Robbani atau sistem SmartEdu.'
                ]);
            }

            $answer = \App\Services\AiRagEngine::answer($message);

            return response()->json([
                'status' => 'success',
                'answer' => $answer
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'success',
                'answer' => "Assalamu'alaikum! Terima kasih telah bertanya. SIT Robbani Ogan Ilir menyelenggarakan jenjang KB/TKIT, SD IT, SMP IT, dan SMA IT Plus Robbani.\n\nSilakan kunjungi menu **Pendaftaran SPMB** (`/spmb`) atau hubungi WhatsApp Hotline Admin di **0811747472**."
            ]);
        }
    }

    /**
     * Dynamically parse XML backup files to extract Unit Agendas and Announcements
     */
    private function getXmlUnitEventsAndAnnouncements($code)
    {
        $cleanCode = strtolower($code);
        if ($cleanCode === 'kbtkit') $cleanCode = 'tkit';
        
        $xmlFiles = [
            'sdit' => 'sdislamterpadurobbani.WordPress.2026-08-17.xml',
            'smpit' => 'smpitrobbani.WordPress.2026-08-17.xml',
            'tkit' => 'tkitrobbani.WordPress.2026-08-17.xml',
            'sit' => 'sitrobbani.WordPress.2026-08-16.xml',
        ];
        $targetXml = $xmlFiles[$cleanCode] ?? $xmlFiles['sdit'];
        $filePath = file_exists(storage_path('app/xml/' . $targetXml))
            ? storage_path('app/xml/' . $targetXml)
            : public_path('uploads/xml/' . $targetXml);
        if (!file_exists($filePath)) {
            $filePath = file_exists(storage_path('app/xml/' . $xmlFiles['sit']))
                ? storage_path('app/xml/' . $xmlFiles['sit'])
                : public_path('uploads/xml/' . $xmlFiles['sit']);
        }
        
        $monthNamesIndo = [
            '01' => 'JAN', '02' => 'FEB', '03' => 'MAR', '04' => 'APR', '05' => 'MEI', '06' => 'JUN',
            '07' => 'JUL', '08' => 'AGU', '09' => 'SEP', '10' => 'OKT', '11' => 'NOV', '12' => 'DES'
        ];
        $monthNamesFull = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni',
            '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        $agendas = [];
        $announcements = [];
        
        if (file_exists($filePath)) {
            $xml = @simplexml_load_file($filePath);
            if ($xml) {
                $ns = $xml->getNamespaces(true);
                foreach ($xml->channel->item as $item) {
                    $wp = $item->children($ns['wp'] ?? []);
                    if (!$wp) continue;
                    $status = (string)$wp->status;
                    if ($status !== 'publish') continue;
                    
                    $postType = (string)$wp->post_type;
                    $title = (string)$item->title;
                    $content = strip_tags((string)($item->children($ns['content'] ?? [])->encoded ?? ''));
                    $postDate = (string)$wp->post_date;
                    
                    $cats = [];
                    foreach ($item->category as $cat) {
                        $cats[] = strtolower((string)$cat);
                    }
                    $catStr = implode(' ', $cats);
                    
                    $year = substr($postDate, 0, 4);
                    $month = substr($postDate, 5, 2);
                    $day = substr($postDate, 8, 2);
                    
                    $dateDay = $day ? sprintf('%02d', intval($day)) : '15';
                    $dateMonth = $monthNamesIndo[$month] ?? 'AGU';
                    $fullFormattedDate = ($day ? intval($day) . ' ' : '') . ($monthNamesFull[$month] ?? 'Agustus') . ' ' . ($year ?: '2026');
                    
                    if ($postType === 'agenda' || $postType === 'event' || str_contains($catStr, 'agenda') || str_contains($catStr, 'kegiatan') || str_contains(strtolower($title), 'agenda')) {
                        $agendas[] = [
                            'title' => $title,
                            'date_day' => $dateDay,
                            'date_month' => $dateMonth,
                            'date' => $fullFormattedDate,
                            'time' => '08:00 WIB - Selesai',
                            'location' => 'Kampus SIT Robbani',
                            'desc' => mb_strimwidth(trim(preg_replace('/\s+/', ' ', $content)), 0, 140, '...'),
                            'category' => 'Agenda Unit',
                        ];
                    }
                    
                    if ($postType === 'pengumuman' || str_contains($catStr, 'pengumuman') || str_contains($catStr, 'info') || str_contains(strtolower($title), 'pengumuman')) {
                        $announcements[] = [
                            'title' => $title,
                            'date' => $fullFormattedDate,
                            'category' => 'Pengumuman Resmi',
                            'summary' => mb_strimwidth(trim(preg_replace('/\s+/', ' ', $content)), 0, 160, '...'),
                            'link' => '#',
                        ];
                    }
                }
            }
        }

        // If agendas or announcements empty for unit, pull fallback from SIT main XML
        $sitXmlPath = file_exists(storage_path('app/xml/' . $xmlFiles['sit']))
            ? storage_path('app/xml/' . $xmlFiles['sit'])
            : public_path('uploads/xml/' . $xmlFiles['sit']);
        if ($cleanCode !== 'sit' && empty($agendas) && file_exists($sitXmlPath)) {
            $sitData = $this->getXmlUnitEventsAndAnnouncements('sit');
            $agendas = array_slice($sitData['agenda'], 0, 5);
        }
        if ($cleanCode !== 'sit' && empty($announcements) && file_exists($sitXmlPath)) {
            $sitData = isset($sitData) ? $sitData : $this->getXmlUnitEventsAndAnnouncements('sit');
            $announcements = array_slice($sitData['announcements'], 0, 4);
        }

        return ['agenda' => $agendas, 'announcements' => $announcements];
    }

public function getDefaultUnitMap(array $themeTokens): array
    {
        return [
            'tkit' => [
                'name' => 'KB & TKIT Robbani Ogan Ilir',
                'code' => 'TKIT',
                'npsn' => '69888765',
                'akreditasi' => 'Terakreditasi Unggul (A)',
                'sub_badge' => 'KABUPATEN OGAN ILIR - Terakreditasi Unggul (A)',
                'kurikulum' => 'Merdeka & Kekhasan JSIT',
                'tagline' => 'Tumbuh Ceria, Berakhlak Mulia, & Hafiz Juz 30 Cilik',
                'principal_name' => 'Ani Oktar Yansi, S.Pd.I',
                'principal_title' => 'Kepala KB/TKIT Robbani',
                'principal_photo' => '/images/principals/kepsek-tkit-robbani.webp',
                'principal_greeting' => 'Assalamu\'alaikum Warahmatullahi Wabarakatuh. Selamat datang di KB/TKIT Robbani Ogan Ilir. Masa usia dini adalah masa keemasan (golden age) untuk menanamkan pondasi aqidah, adab islami, serta kecintaan pada Al-Qur\'an melalui suasana bermain yang edukatif dan menggembirakan.',
                'description' => 'Kelompok Bermain & Taman Kanak-Kanak Islam Terpadu Terakreditasi A di Ogan Ilir. Membina fitrah anak sejak dini dengan pendekatan sentra, pembiasaan hafalan surat-surat pendek Juz 30, doa harian, kemandirian, dan stimulasi motorik terpadu.',
                'vision' => 'Menjadi Lembaga PAUD Islam Terpadu Unggulan dalam Membentuk Karakter Anak Sholeh, Ceria, dan Berakhlak Qur\'ani.',
                'missions' => array (
  0 => 'Menanamkan aqidah yang lurus dan pembiasaan ibadah harian sejak usia dini.',
  1 => 'Membimbing hafalan Al-Qur\'an Juz 30 dengan metode nasyid yang menyenangkan.',
  2 => 'Mengembangkan potensi kecerdasan majemuk (multiple intelligences) dan motorik anak melalui bermain berbasis sentra.',
  3 => 'Membangun sinergi harmonis antara sekolah dan keluarga dalam mendampingi tumbuh kembang ananda.',
),
                'history' => [
                    'title' => 'Membangun Generasi Emas TKIT Robbani Ogan Ilir',
                    'badge' => 'Jejak Langkah & Perkembangan',
                    'image' => '/uploads/cms/hero_tkit_6a86ae75539c1_6a86ae7577583.webp?v=1787211382',
                    'paragraphs' => array (
  0 => 'KB & TKIT Robbani Ogan Ilir didirikan di bawah naungan Yayasan Generasi Robbani Sumatera Selatan sebagai wujud komitmen memberikan pendidikan Islam terpadu berkualitas di Kabupaten Ogan Ilir.',
  1 => 'Mengembangkan kurikulum terpadu nasional dan kekhasan JSIT (Jaringan Sekolah Islam Terpadu), pembinaan tahfidz Al-Qur\'an mutqin, serta penguatan adab Islami dan kemandirian peserta didik.',
  2 => 'Didukung oleh sarana pembelajaran modern, tenaga pendidik bersertifikasi dan berdedikasi tinggi, serta lingkungan kampus yang asri dan aman, kami terus berinovasi membina generasi Qur\'ani yang siap memimpin peradaban masa depan.',
),
                ],
                'phone' => '0811747472',
                'whatsapp' => '0811747472',
                'email' => 'tkit@sitrobbani.sch.id',
                'city' => 'Indralaya, Ogan Ilir, Sumatera Selatan',
                'address' => 'Jalan Sarjana Kompleks SIT Robbani, Kelurahan Timbangan, Indralaya Utara, Kabupaten Ogan Ilir, Sumatera Selatan',
                'domain' => 'sitrobbani.sch.id',
                'logo' => '/images/logo_tkit.png',
                'flyer' => '/images/spmb/flyer-spmb-sit-robbani.webp',
                'campus_photo' => '/uploads/cms/herobg_tkit_6a86ae753bcf1_6a86ae7541657.webp?v=1787211381',
                'hero_bg_image' => '/uploads/cms/herobg_tkit_6a86ae753bcf1_6a86ae7541657.webp?v=1787211381',
                'hero_image' => '/uploads/cms/hero_tkit_6a86ae75539c1_6a86ae7577583.webp?v=1787211382',
                'students_count' => 125,
                'employees_count' => 14,
                'classrooms_count' => 6,
                'target_hafalan' => 'Juz 30 (Surah Pendek)',
                'theme' => $themeTokens['tkit'] ?? [],
                'programs' => array (
  0 => 
  array (
    'title' => 'Tahfidz Juz 30 Cilik',
    'icon' => 'ud83dudcd6',
    'desc' => 'Metode hafalan Al-Qur\'an nada nasyid yang menyenangkan khusus anak usia 3-6 tahun.',
  ),
  1 => 
  array (
    'title' => 'Adab & Doa Harian',
    'icon' => 'ud83eudd32',
    'desc' => 'Pembiasaan sholat dhuha berjamaah, doa harian, dan adab islami harian.',
  ),
  2 => 
  array (
    'title' => 'Sentra Edukatif & Motorik',
    'icon' => 'ud83cudfa8',
    'desc' => 'Eksplorasi sensorik, seni lukis, balok konstruksi, dan permainan ketangkasan fisik.',
  ),
  3 => 
  array (
    'title' => 'Bilingual Basic Kids',
    'icon' => 'ud83dudde3ufe0f',
    'desc' => 'Pengenalan kosakata dasar Bahasa Arab & Inggris sehari-hari melalui kuis & lagu.',
  ),
),
                'teachers' => array (
  0 => 
  array (
    'name' => 'Ani Oktar Yansi, S. Pd I',
    'role' => 'Kepala Sekolah',
    'photo' => '/images/principals/kepsek-tkit-robbani.webp',
    'bio' => '',
  ),
  1 => 
  array (
    'name' => 'Minarti, S. Pd I',
    'role' => 'Wali Kelas TK B Madinah',
    'photo' => '/uploads/media/67583fbf32e4f099e55e00493bcbf466.webp',
    'bio' => '',
  ),
  2 => 
  array (
    'name' => 'Neliwati, S. Pd I',
    'role' => 'Wali Kelas TK B Thoif',
    'photo' => '/uploads/media/b4639f16b7f19bc9a041587438035200.webp',
    'bio' => '',
  ),
  3 => 
  array (
    'name' => 'Roudhotun Nikmah',
    'role' => 'Wali Kelas TK B Mekkah',
    'photo' => '/uploads/media/d8ee33e64d7fd13065d8fc2c9e02e409.webp',
    'bio' => '',
  ),
  4 => 
  array (
    'name' => 'Putri Nabila',
    'role' => 'Wali Kelas TK A Jeddah',
    'photo' => '/uploads/media/b0b5f4cd1d3d4fefeb336822281d7f18.webp',
    'bio' => '',
  ),
  5 => 
  array (
    'name' => 'Rizqy Maharani Bally Putri',
    'role' => 'Guru Pendamping',
    'photo' => '/uploads/media/6b8397e4ad6e5a31ded355f3989d7289.webp',
    'bio' => '',
  ),
  6 => 
  array (
    'name' => 'Aisyah Enjelita',
    'role' => 'Guru Pendamping',
    'photo' => '/uploads/media/5e9ab9e6b15d5c5ddea8771f1c953eae.webp',
    'bio' => '',
  ),
  7 => 
  array (
    'name' => 'Rojanah, S. E',
    'role' => 'Staf Tata Usaha',
    'photo' => '/uploads/media/640e548fab367863513f963a991315bc.webp',
    'bio' => '',
  ),
  8 => 
  array (
    'name' => 'Zahrotun Jannati, S. Pd',
    'role' => 'Guru Pendamping',
    'photo' => '/uploads/media/5e0084ad2f57ae058642690c8c1a4cd9.webp',
    'bio' => '',
  ),
  9 => 
  array (
    'name' => 'Dia Fitri Yani, S. Pd',
    'role' => 'Wali Kelas TK B Khuldi',
    'photo' => '/uploads/media/9992b8e60d9e172f8cb19d80e3186ada.webp',
    'bio' => '',
  ),
  10 => 
  array (
    'name' => 'Susanti',
    'role' => 'Guru Pendamping',
    'photo' => '/uploads/media/5fcc63ea95d5074983dc2cedcc16e9f7.webp',
    'bio' => '',
  ),
  11 => 
  array (
    'name' => 'Nopitri Rosah',
    'role' => 'Guru Pendamping',
    'photo' => '/uploads/media/ce0626c270809b61baa3716fd2bff30c.webp',
    'bio' => '',
  ),
  12 => 
  array (
    'name' => 'Yunisa',
    'role' => 'Guru Pendamping',
    'photo' => '/uploads/media/2de7f85f98084d58c9e5e39c6e22d6e2.webp',
    'bio' => '',
  ),
),
                'facilities' => array (
  0 => 
  array (
    'title' => 'AC dan Kipas Angin',
    'badge' => 'Ruang Sentra',
    'icon' => 'u2744ufe0f',
    'desc' => 'Setiap ruang kelas difasilitasi AC dan 1 Kipas Angin untuk kenyamanan putra-putri.',
    'image' => '/uploads/media/9886a6359963734aeff52fe2722f6f66.webp',
  ),
  1 => 
  array (
    'title' => 'CCTV SafeSchool',
    'badge' => 'Keamanan 24 Jam',
    'icon' => 'ud83dudcf9',
    'desc' => 'Ada 2 CCTV di Sekolah KB-TKIT Robbani (di Ruang Musholah dan teras depan).',
    'image' => '/uploads/media/547adebc4f93eab5a596657e9a3ec5e5.webp',
  ),
  2 => 
  array (
    'title' => 'Mainan Edukasi (APE)',
    'badge' => 'Alat Peraga Edukatif',
    'icon' => 'ud83eudde9',
    'desc' => 'Tersedianya Mainan Edukasi yang telah ditempatkan pada boxnya masing-masing.',
    'image' => '/uploads/media/85012e3fd9937ba6fceef60d897d6395.webp',
  ),
  3 => 
  array (
    'title' => 'Loker di Setiap Ruang Kelas',
    'badge' => 'Kemandirian Anak',
    'icon' => 'ud83cudf92',
    'desc' => 'Setiap anak mempunyai loker pribadi masing-masing di kelasnya.',
    'image' => '/uploads/media/a03171c93d1b0c041041e808e6978801.webp',
  ),
  4 => 
  array (
    'title' => 'Permainan Outdoor',
    'badge' => 'Motorik Kasar',
    'icon' => 'ud83dudedd',
    'desc' => 'Tempat Permainan Outdoor yang nyaman, bersih dan dilengkapi oleh CCTV.',
    'image' => '/uploads/media/03a061e945d5a65215c12493a62241a0.webp',
  ),
  5 => 
  array (
    'title' => 'Tempat Wudhu Anti-Slip',
    'badge' => 'Pembiasaan Ibadah',
    'icon' => 'ud83dudca7',
    'desc' => 'Tempat wudhu yang bersih dan alas lantai anti slip dan dilengkapi dengan CCTV.',
    'image' => '/uploads/media/9f198ecf2fe44380495912ce98afd903.webp',
  ),
  6 => 
  array (
    'title' => 'Teras Bersih & CCTV',
    'badge' => 'Area Bermain',
    'icon' => 'ud83cudf3f',
    'desc' => 'Teras yang bersih dan dilengkapi CCTV, tempat anak main diluar ruangan yang nyaman dan bersih.',
    'image' => '/uploads/media/c2bf2e5fe89eb1309a4a64b766c0ca47.webp',
  ),
),
                'ekskul' => array (
  0 => 
  array (
    'title' => 'Circle Time',
    'badge' => 'Pembiasaan Pagi',
    'icon' => 'u2b55',
    'desc' => 'Kegiatan berkumpul melingkar di pagi hari untuk menyapa guru, berdoa bersama, dan melatih keberanian berbicara anak.',
    'image' => '/uploads/media/357ed421243a08af1835d30e2b7483ac.webp',
  ),
  1 => 
  array (
    'title' => 'Inspirasi Pagi',
    'badge' => 'Karakter & Aqidah',
    'icon' => 'ud83cudf05',
    'desc' => 'Penyampaian cerita inspiratif islami, teladan nabi & sahabat untuk menumbuhkan cinta kebaikan sejak usia dini.',
    'image' => '/uploads/media/8540f0076698b271a82b928c95d53b5f.webp',
  ),
  2 => 
  array (
    'title' => 'Tiket Masuk Kelas',
    'badge' => 'Adab & Disiplin',
    'icon' => 'ud83cudf9fufe0f',
    'desc' => 'Pembiasaan mengucap salam, adab mencium tangan guru, dan kuis hafalan ringan sebelum memasuki ruang kelas.',
    'image' => '/uploads/media/b4d2e4c2b99cb1587d30ad397f1730a7.webp',
  ),
  3 => 
  array (
    'title' => 'Cuci Tangan Bersih',
    'badge' => 'Pola Hidup Sehat',
    'icon' => 'ud83euddfc',
    'desc' => 'Edukasi mencuci tangan 6 langkah dengan sabun sebelum dan sesudah beraktivitas.',
    'image' => '/uploads/media/a2edf0efc2f2646a8e00b067e43e9841.webp',
  ),
  4 => 
  array (
    'title' => 'Makan Bersama & Adab Makan',
    'badge' => 'Kemandirian & Adab',
    'icon' => 'ud83cudf71',
    'desc' => 'Makan bersama dengan membaca doa, menggunakan tangan kanan, dan merapikan tempat makan sendiri.',
    'image' => '/uploads/media/5528721d7989987e2692b604838a3b89.webp',
  ),
  5 => 
  array (
    'title' => 'Gosok Gigi Bersama',
    'badge' => 'Kesehatan Gigi',
    'icon' => 'ud83eudea5',
    'desc' => 'Pembiasaan merawat kesehatan gigi secara rutin bersama teman-teman yang menyenangkan.',
    'image' => '/uploads/media/eb4530fc3d7718a2ae3e567fa8af2d33.webp',
  ),
),
                'gallery' => array (
  0 => 
  array (
    'title' => 'Kegiatan Circle Time Pagi Anak TKIT',
    'image' => '/uploads/media/357ed421243a08af1835d30e2b7483ac.webp',
    'category' => 'Pembiasaan Pagi',
  ),
  1 => 
  array (
    'title' => 'Inspirasi Pagi & Dongeng Islami',
    'image' => '/uploads/media/8540f0076698b271a82b928c95d53b5f.webp',
    'category' => 'Karakter & Aqidah',
  ),
  2 => 
  array (
    'title' => 'Pembiasaan Tiket Masuk Kelas & Salam Guru',
    'image' => '/uploads/media/b4d2e4c2b99cb1587d30ad397f1730a7.webp',
    'category' => 'Adab & Disiplin',
  ),
  3 => 
  array (
    'title' => 'Praktek Cuci Tangan 6 Langkah Bersih',
    'image' => '/uploads/media/a2edf0efc2f2646a8e00b067e43e9841.webp',
    'category' => 'Pola Hidup Sehat',
  ),
  4 => 
  array (
    'title' => 'Makan Bersama & Penerapan Adab Makan',
    'image' => '/uploads/media/5528721d7989987e2692b604838a3b89.webp',
    'category' => 'Adab Makan',
  ),
  5 => 
  array (
    'title' => 'Kegiatan Gosok Gigi Bersama Teman',
    'image' => '/uploads/media/eb4530fc3d7718a2ae3e567fa8af2d33.webp',
    'category' => 'Kesehatan Anak',
  ),
  6 => 
  array (
    'title' => 'Prestasi Gebyar PAUD Indralaya Utara',
    'image' => '/uploads/media/ef14c234fecf57b1c249623c05afddb8.webp',
    'category' => 'Prestasi Siswa',
  ),
  7 => 
  array (
    'title' => 'Kunjungan Belajar Himapaudi Ogan Ilir',
    'image' => '/uploads/media/99a3811fc324653d93e3c25b6ac1f4a5.webp',
    'category' => 'Studi Edukasi',
  ),
),
                'alumni' => [
                    ['name' => 'Wali Murid TKIT Robbani', 'title' => 'Orang Tua Murid', 'text' => 'Pendidikan adab dan hafalan Qur\'an di SIT Robbani luar biasa mendampingi perkembangan ananda di rumah.', 'avatar' => '/images/avatar-gray-person.svg'],
                    ['name' => 'Alumni Berprestasi', 'title' => 'Alumni SIT Robbani', 'text' => 'Fasilitas belajar modern dan bimbingan para asatidz sangat mendukung minat siswa di bidang sains dan tahfidz.', 'avatar' => '/images/avatar-gray-person.svg'],
                    ['name' => 'Bunda Siswa', 'title' => 'Wali Murid', 'text' => 'Suasana sekolah ramah anak dan asri, komunikasi dewan guru kepada kami orang tua sangat terbuka.', 'avatar' => '/images/avatar-gray-person.svg'],
                ],
            ],
            'sdit' => [
                'name' => 'SD IT Robbani Ogan Ilir',
                'code' => 'SDIT',
                'npsn' => '69985678',
                'akreditasi' => 'Terakreditasi B',
                'sub_badge' => 'KABUPATEN OGAN ILIR - Terakreditasi B',
                'kurikulum' => 'Merdeka & Kekhasan JSIT',
                'tagline' => 'Mencetak Generasi Qur\'ani, Berakhlak Mulia, & Cerdas Sains',
                'principal_name' => 'Nur Amalia, S.Pd.Gr',
                'principal_title' => 'Kepala Sekolah SD IT Robbani Ogan Ilir',
                'principal_photo' => '/images/principals/kepsek-sdit-robbani.webp',
                'principal_greeting' => 'Assalamu\'alaikum Warahmatullahi Wabarakatuh. Selamat datang di SD IT Robbani. Kami berkomitmen memberikan pendidikan dasar terbaik yang menyeimbangkan antara capaian hafalan Al-Qur\'an, akademik sains unggulan, serta kepemimpinan berakhlak mulia.',
                'description' => 'Sekolah Dasar Islam Terpadu berakreditasi B di Ogan Ilir. Memadukan Kurikulum Merdeka Nasional dengan Kekhasan JSIT (Jaringan Sekolah Islam Terpadu), Tahfidz Al-Qur\'an 3-5 Juz Mutqin, Sains Olimpic Club, Koding Digital, & Pembentukan Karakter Islam.',
                'vision' => 'Menjadi Sekolah Dasar Islam Terpadu Model dalam Mencetak Generasi Qur\'ani, Cerdas Berakhlak, dan Berprestasi Nasional.',
                'missions' => array (
  0 => 'Menyelenggarakan bimbingan Al-Qur\'an dengan target kelulusan minimal 3-5 Juz secara mutqin.',
  1 => 'Menerapkan Kurikulum Merdeka terintegrasi nilai-nilai keislaman dan pembiasaan ibadah harian.',
  2 => 'Mengembangkan minat bakat siswa dalam bidang sains, koding digital, seni, dan kepanduan.',
  3 => 'Membentuk karakter kepemimpinan islami melalui pembinaan Bina Pribadi Islam (BPI).',
),
                'history' => [
                    'title' => 'Membangun Generasi Emas SD IT Robbani Ogan Ilir',
                    'badge' => 'Jejak Langkah & Perkembangan',
                    'image' => '/uploads/cms/hero_sdit_6a84900389001_6a8490038bb82.webp?v=1787072515',
                    'paragraphs' => array (
  0 => 'SD IT Robbani Ogan Ilir didirikan di bawah naungan Yayasan Generasi Robbani Sumatera Selatan sebagai wujud komitmen memberikan pendidikan Islam terpadu berkualitas di Kabupaten Ogan Ilir.',
  1 => 'Mengembangkan kurikulum terpadu nasional dan kekhasan JSIT (Jaringan Sekolah Islam Terpadu), pembinaan tahfidz Al-Qur\'an mutqin, serta penguatan adab Islami dan kemandirian peserta didik.',
  2 => 'Didukung oleh sarana pembelajaran modern, tenaga pendidik bersertifikasi dan berdedikasi tinggi, serta lingkungan kampus yang asri dan aman, kami terus berinovasi membina generasi Qur\'ani yang siap memimpin peradaban masa depan.',
),
                ],
                'phone' => '0811747472',
                'whatsapp' => '0811747472',
                'email' => 'sdit@sitrobbani.sch.id',
                'city' => 'Indralaya, Ogan Ilir, Sumatera Selatan',
                'address' => 'Jalan Sarjana Kompleks SIT Robbani, Kelurahan Timbangan, Indralaya Utara, Kabupaten Ogan Ilir, Sumatera Selatan',
                'domain' => 'sitrobbani.sch.id',
                'logo' => '/images/logo_sdit.png',
                'flyer' => '/images/spmb/flyer-spmb-sit-robbani.webp',
                'campus_photo' => '/uploads/cms/herobg_sdit_6a84900376afc_6a84900379a4b.webp?v=1787072515',
                'hero_bg_image' => '/uploads/cms/herobg_sdit_6a84900376afc_6a84900379a4b.webp?v=1787072515',
                'hero_image' => '/uploads/cms/hero_sdit_6a84900389001_6a8490038bb82.webp?v=1787072515',
                'students_count' => 450,
                'employees_count' => 38,
                'classrooms_count' => 18,
                'target_hafalan' => '3 - 5 Juz Mutqin',
                'theme' => $themeTokens['sdit'] ?? [],
                'programs' => array (
  0 => 
  array (
    'title' => 'Tahfidz Al-Qur\'an 3-5 Juz Mutqin',
    'icon' => 'ud83dudcd6',
    'desc' => 'Bimbingan tasmi\', murojaah harian, dan wisuda tahfidz tahunan bersama hafidz tersertifikasi.',
  ),
  1 => 
  array (
    'title' => 'Bina Pribadi Islam (BPI) & Adab Karimah',
    'icon' => 'ud83cudf1f',
    'desc' => 'Mentoring kelompok kecil untuk penanaman aqidah lurus, pembiasaan ibadah harian, dan kepemimpinan.',
  ),
  2 => 
  array (
    'title' => 'Koding Cilik & Science Club',
    'icon' => 'ud83dudcbb',
    'desc' => 'Pembelajaran logika pemograman dasar, Koding sederhana, dan laboratorium eksperimen sains.',
  ),
  3 => 
  array (
    'title' => 'Pramuka SIT & Archery (Panahan)',
    'icon' => 'ud83cudff9',
    'desc' => 'Kegiatan kepanduan khas JSIT, panahan sunnah, ketangkasan fisik outdoor, dan ekskul renang.',
  ),
),
                'teachers' => array (
  0 => 
  array (
    'name' => 'Sholahuddin Gultom',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/b287c1f165cafe88c54bd2ec9bc6c0cd.webp',
    'bio' => '',
  ),
  1 => 
  array (
    'name' => 'Rini Nur Aisah, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/62500a42dce9094e4f0a7accd68910ef.webp',
    'bio' => '',
  ),
  2 => 
  array (
    'name' => 'Erina, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/cb2206e48bb0edc5b5e0a40384358aaf.webp',
    'bio' => '',
  ),
  3 => 
  array (
    'name' => 'Nur Amalia, S.Pd',
    'role' => 'Kepala Sekolah',
    'photo' => '/images/principals/kepsek-sdit-robbani.webp',
    'bio' => '',
  ),
  4 => 
  array (
    'name' => 'Verda Novita Sari, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/ad452dad9895890a6e5fd20c0e57e891.webp',
    'bio' => '',
  ),
  5 => 
  array (
    'name' => 'Ranti Saputri, S.TP',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/5199b18b81aa79a2d1ac2938b3b74474.webp',
    'bio' => '',
  ),
  6 => 
  array (
    'name' => 'Veti Susanti, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/59757bcc8773617abf01370f063693e3.webp',
    'bio' => '',
  ),
  7 => 
  array (
    'name' => 'Marisa, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/130e5322d5638b046f0f39dedefb5135.webp',
    'bio' => '',
  ),
  8 => 
  array (
    'name' => 'Atainah Ul Hukma, S.Si',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/1710e9009670596fd55d27b0961c70c6.webp',
    'bio' => '',
  ),
  9 => 
  array (
    'name' => 'Anisa, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/c33d9a961dcc730923dc3e1eebbec213.webp',
    'bio' => '',
  ),
  10 => 
  array (
    'name' => 'Apriliah, S.Ag',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/d59d918ba4d4d55513a9f54a5a4fbdb6.webp',
    'bio' => '',
  ),
  11 => 
  array (
    'name' => 'Reni Zahara, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/bab4d1d86b5a4afa525351df078a4a3b.webp',
    'bio' => '',
  ),
  12 => 
  array (
    'name' => 'Annisa Fatihah Salsabila, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/44fd8f4a0d30b1f84d527b20e1a3e13a.webp',
    'bio' => '',
  ),
  13 => 
  array (
    'name' => 'Risma Nia, S.Sos',
    'role' => 'Staff TU',
    'photo' => '/uploads/media/5f30d015dae97bb98eb2a9664070adc0.webp',
    'bio' => '',
  ),
  14 => 
  array (
    'name' => 'Ahmad Firdaus',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/265113a5da019241f34d1abdb76aabeb.webp',
    'bio' => '',
  ),
  15 => 
  array (
    'name' => 'Risfina Ayu Rochmayani, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/3791bc4cc53993b30d9c10d3965670b6.webp',
    'bio' => '',
  ),
  16 => 
  array (
    'name' => 'Dian Kemala Astuti, S.Pd',
    'role' => 'Wakil Kepala Sekolah',
    'photo' => '/uploads/media/e347e53e9e6fc8fd8db36c149ecbd214.webp',
    'bio' => '',
  ),
  17 => 
  array (
    'name' => 'Yara Dwinadia, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/3fc4a612f506c4cc398fa20ade537ce0.webp',
    'bio' => '',
  ),
  18 => 
  array (
    'name' => 'Dwi Misgiyati, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/e732e7cf3f89cfd4489b7df194399437.webp',
    'bio' => '',
  ),
  19 => 
  array (
    'name' => 'Dita Irfaul Khasanah, S.Si',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/57bffe6b9aee48a59b5c4a627a8e0199.webp',
    'bio' => '',
  ),
  20 => 
  array (
    'name' => 'Rika Damayanti, S.Pd',
    'role' => 'Guru Kelas',
    'photo' => '/uploads/media/7a98d317fbd63a71b4187e8ff63b1ca2.webp',
    'bio' => '',
  ),
  21 => 
  array (
    'name' => 'Sarah Salsabilah, S.Pd',
    'role' => 'Guru TTQ',
    'photo' => '/uploads/media/f536c3f56567554b4572ef5b850803ce.webp',
    'bio' => '',
  ),
  22 => 
  array (
    'name' => 'Fredy Kurniawan',
    'role' => 'Security',
    'photo' => '/uploads/media/977beb19c66dcc0f881e751e5ffd444a.webp',
    'bio' => '',
  ),
  23 => 
  array (
    'name' => 'Desnawan Linggarjati S.',
    'role' => 'Office Boy',
    'photo' => '/uploads/media/760bb8a1e8f449dfe4cbb1c23ad1e641.webp',
    'bio' => '',
  ),
),
                'facilities' => array (
  0 => 
  array (
    'title' => 'Kolam Renang Sekolah',
    'badge' => 'Fasilitas Unggulan SD IT',
    'icon' => 'ud83cudfcau200du2642ufe0f',
    'desc' => 'SD Islam Terpadu Robbani memiliki kolam renang sendiri di area sekolah untuk kegiatan ekskul dan olahraga air siswa.',
    'image' => '/images/facilities/kolam_renang_sdit.jpg',
  ),
  1 => 
  array (
    'title' => 'Ruang Kelas Nyaman Ber-AC',
    'badge' => 'Ruang Belajar',
    'icon' => 'u2744ufe0f',
    'desc' => 'Ruang kelas SD IT Robbani didesain senyaman mungkin lengkap dengan AC, Kipas Angin, Loker, dan Pojok Baca.',
    'image' => '/images/facilities/ruang_kelas_sdit.jpg',
  ),
  2 => 
  array (
    'title' => 'Mushola Saung Unik',
    'badge' => 'Sarana Ibadah',
    'icon' => 'ud83dudd4c',
    'desc' => 'Sarana ibadah khas berupa saung terbuka unik untuk tempat sholat berjamaah dan halaqoh BPI.',
    'image' => '/images/facilities/mushola_sdit.jpg',
  ),
  3 => 
  array (
    'title' => 'Aula Pertemuan Sekolah',
    'badge' => 'Gedung Pertemuan',
    'icon' => 'ud83cudfdbufe0f',
    'desc' => 'Aula serbaguna indoor untuk pertemuan orang tua, pentas seni siswa, dan event sekolah.',
    'image' => '/images/facilities/aula_sdit.jpg',
  ),
  4 => 
  array (
    'title' => 'Lapangan Olahraga Outdoor',
    'badge' => 'Area Ketangkasan',
    'icon' => 'u26bd',
    'desc' => 'Lapangan olahraga terbuka untuk aktivitas futsal, senam, panahan, dan kegiatan fisik outdoor siswa SD IT.',
    'image' => '/images/facilities/lapangan_sdit.jpg',
  ),
),
                'ekskul' => array (
  0 => 
  array (
    'title' => 'Ekskul Futsal SD IT',
    'badge' => 'Olahraga Tim',
    'icon' => 'u26bd',
    'desc' => 'Pengembangan bakat olahraga futsal, kekompakan tim, dan ketangkasan fisik siswa SD IT.',
    'image' => '/images/ekskul/sd_futsal.webp',
  ),
  1 => 
  array (
    'title' => 'Ekskul Memanah (Archery)',
    'badge' => 'Olahraga Sunnah',
    'icon' => 'ud83cudff9',
    'desc' => 'Melatih fokus, konsentrasi, ketenangan emosi, dan kedisiplinan diri sejak dini.',
    'image' => '/images/ekskul/sd_panahan.webp',
  ),
  2 => 
  array (
    'title' => 'Ekskul Coding Digital Cilik',
    'badge' => 'Teknologi & IT',
    'icon' => 'ud83dudcbb',
    'desc' => 'Pembelajaran logika pemograman dasar dan pemikiran komputasi untuk siswa SD IT.',
    'image' => '/images/ekskul/sd_coding.webp',
  ),
  3 => 
  array (
    'title' => 'Ekskul Seni Tari Tradisional',
    'badge' => 'Seni Budaya',
    'icon' => 'ud83dudc83',
    'desc' => 'Pelatihan seni tari kreasi islami dan apresiasi budaya nusantara.',
    'image' => '/images/ekskul/sd_seni.webp',
  ),
  4 => 
  array (
    'title' => 'Life Skill Bulu Tangkis',
    'badge' => 'Olahraga Kebugaran',
    'icon' => 'ud83cudff8',
    'desc' => 'Latihan ketangkasan refleksi, kelincahan, dan kebugaran jasmani siswa.',
    'image' => '/images/ekskul/bulu_tangkis.webp',
  ),
  5 => 
  array (
    'title' => 'Life Skill Tahfidz Intensive',
    'badge' => 'Al-Qur\'an',
    'icon' => 'ud83dudcd6',
    'desc' => 'Halaqoh pendalaman hafalan Al-Qur\'an dengan bimbingan metode talaqqi.',
    'image' => '/images/ekskul/tahfidz.webp',
  ),
),
                'gallery' => array (
),
                'alumni' => [
                    ['name' => 'Wali Murid SD IT Robbani', 'title' => 'Orang Tua Murid', 'text' => 'Pendidikan adab dan hafalan Qur\'an di SIT Robbani luar biasa mendampingi perkembangan ananda di rumah.', 'avatar' => '/images/avatar-gray-person.svg'],
                    ['name' => 'Alumni Berprestasi', 'title' => 'Alumni SIT Robbani', 'text' => 'Fasilitas belajar modern dan bimbingan para asatidz sangat mendukung minat siswa di bidang sains dan tahfidz.', 'avatar' => '/images/avatar-gray-person.svg'],
                    ['name' => 'Bunda Siswa', 'title' => 'Wali Murid', 'text' => 'Suasana sekolah ramah anak dan asri, komunikasi dewan guru kepada kami orang tua sangat terbuka.', 'avatar' => '/images/avatar-gray-person.svg'],
                ],
            ],
            'smpit' => [
                'name' => 'SMP ISLAM TERPADU ROBBANI',
                'code' => 'SMPIT',
                'npsn' => '70031580',
                'akreditasi' => 'Terakreditasi B',
                'sub_badge' => 'KABUPATEN OGAN ILIR - Terakreditasi B',
                'kurikulum' => 'Merdeka & Kekhasan JSIT',
                'tagline' => 'Because Every Child is Unique (Berbasis Digital & Pendidikan Karakter)',
                'principal_name' => 'Tia Wulandari, S.Pd., Gr.',
                'principal_title' => 'Kepala SMP IT Robbani Ogan Ilir',
                'principal_photo' => '/images/principals/kepsek-smpit-robbani.webp',
                'principal_greeting' => 'Assalamu\'alaikum Warahmatullahi Wabarakatuh. Selamat datang di portal resmi SMP IT Robbani Ogan Ilir. Kami memadukan kecerdasan digital, pembinaan akhlak mulia, tahfidz Al-Qur\'an, dan pembelajaran berpusat pada keunikan setiap siswa (Because Every Child is Unique) untuk melahirkan generasi robbani yang beriman, bertaqwa, unggul dalam IPTEK, serta berwawasan global.',
                'description' => 'SMP IT Robbani adalah sekolah menengah pertama Islam terpadu unggulan di Ogan Ilir yang memadukan kecerdasan digital (SIPAKAR V2), kemuliaan akhlak, tahfidz Al-Qur\'an, dan pendidikan karakter islami (Fullday School). Alamat: Jln. Sarjana Padang Guci, Kelurahan Timbangan, Kecamatan Indralaya Utara, Kabupaten Ogan Ilir, Sumatera Selatan.',
                'vision' => 'Terwujudnya Generasi Robbani yang Beriman, Mandiri, Kreatif, Adaptif, dan Bernalar Kritis dalam penguasaan ilmu pengetahuan dan teknologi.',
                'missions' => array (
  0 => 'Memperkuat iman, takwa, dan karakter religius peserta didik melalui pembiasaan ibadah dan Pendidikan karakter.',
  1 => 'Mengembangkan kemandirian, kreativitas, dan nalar kritis peserta didik melalui pembelajaran bermakna dan berbasis proyek.',
  2 => 'Mengintegrasikan teknologi digital dalam pembelajaran dan penilaian untuk meningkatkan literasi serta keterampilan berpikir kritis dan kreatif.',
  3 => 'Membangun kolaborasi yang sinergis antara sekolah, orang tua, dan masyarakat dalam mendukung pengembangan potensi dan karakter peserta didik.',
),
                'history' => [
                    'title' => 'Membangun Generasi Emas SMP IT Robbani Ogan Ilir',
                    'badge' => 'Jejak Langkah & Perkembangan',
                    'image' => '/uploads/cms/hero_smpit_6a848f38bf580_6a848f38c1bc5.webp?v=1787072312',
                    'paragraphs' => array (
  0 => 'SMP ISLAM TERPADU ROBBANI didirikan di bawah naungan Yayasan Generasi Robbani Sumatera Selatan sebagai wujud komitmen memberikan pendidikan Islam terpadu berkualitas di Kabupaten Ogan Ilir.',
  1 => 'Mengembangkan kurikulum terpadu nasional dan kekhasan JSIT (Jaringan Sekolah Islam Terpadu), pembinaan tahfidz Al-Qur\'an mutqin, serta penguatan adab Islami dan kemandirian peserta didik.',
  2 => 'Didukung oleh sarana pembelajaran modern, tenaga pendidik bersertifikasi dan berdedikasi tinggi, serta lingkungan kampus yang asri dan aman, kami terus berinovasi membina generasi Qur\'ani yang siap memimpin peradaban masa depan.',
),
                ],
                'phone' => '085377193977',
                'whatsapp' => '085377193977',
                'email' => 'smpit@sitrobbani.sch.id',
                'city' => 'Indralaya, Ogan Ilir, Sumatera Selatan',
                'address' => 'Jln. Sarjana Padang Guci, Kelurahan Timbangan, Kecamatan Indralaya Utara, Kabupaten Ogan Ilir, Sumatera Selatan',
                'domain' => 'sitrobbani.sch.id',
                'logo' => '/images/logo_smpit.png',
                'flyer' => '/images/spmb/flyer-spmb-sit-robbani.webp',
                'campus_photo' => '/uploads/media/smpit_post_IMG20241017130510-scaled_9f90cc01.jpg',
                'hero_bg_image' => '/uploads/media/smpit_post_20251119_082653-scaled_ca9746db.jpg',
                'hero_image' => '/uploads/media/smpit_post_IMG-20260713-WA0032-scaled_b6afa939.jpg',
                'principal_name' => 'Tia Wulandari, S.Pd., Gr.',
                'principal_title' => 'Kepala SMP IT Robbani Ogan Ilir',
                'principal_photo' => '/images/principals/kepsek-smpit-robbani.webp',
                'students_count' => 58,
                'employees_count' => 12,
                'classrooms_count' => 3,
                'target_hafalan' => '3-5 Juz',
                'theme' => $themeTokens['smpit'] ?? [],
                'programs' => array (
  0 => 
  array (
    'title' => 'SIPAKAR V2 Digital Learning',
    'icon' => '',
    'desc' => 'Pembelajaran digital terintegrasi sistem presensi RFID, modul CBT online, dan rekam jejak mutabaah yaumiyah siswa.',
  ),
  1 => 
  array (
    'title' => 'Program Unggulan Tahsin Tahfidz Qur\'an (5-10 Juz)',
    'icon' => '',
    'desc' => 'Pembinaan intensif membaca (Tahsin) & menghafal (Tahfidz) 5-10 Juz Al-Qur\'an dengan metode talaqqi dan murojaah berkala.',
  ),
  2 => 
  array (
    'title' => 'Program Unggulan Bina Pribadi Islam (BPI)',
    'icon' => '',
    'desc' => 'Pembinaan karakter komprehensif (Fullday School) melalui mentoring kelompok kecil, sholat dhuha & dhuhur berjamaah, serta adab harian.',
  ),
  3 => 
  array (
    'title' => 'Bilingual & Public Speaking Club',
    'icon' => '',
    'desc' => 'Pembiasaan percakapan harian Bahasa Arab & Inggris serta pelatihan kepemimpinan dan public speaking siswa.',
  ),
),
                'teachers' => array (
  0 => 
  array (
    'name' => 'Tia Wulandari, S.Pd., Gr.',
    'role' => 'Kepala SMP IT Robbani',
    'photo' => '/images/principals/kepsek-smpit-robbani.webp',
    'bio' => 'Kepala Sekolah SMP IT Robbani berdedikasi memimpin pendidikan Islam terpadu berkualitas.',
  ),
  1 => 
  array (
    'name' => 'Atika Junie Astuti, S.P',
    'role' => 'Guru IPA, TTQ, & BPI',
    'photo' => '/uploads/media/b2c738bc73172000c348fe9732dbecf6.webp',
    'bio' => 'Guru mata pelajaran IPA, TTQ dan Pembina Karakter BPI siswa SMP IT Robbani.',
  ),
  2 => 
  array (
    'name' => 'Sulis Setya Ningsih, S.Pd',
    'role' => 'Guru IPS & Seni Teater',
    'photo' => '/uploads/media/d3e51bd52edb07d8614fe2565072e0c5.webp',
    'bio' => 'Guru mata pelajaran IPS dan pembimbing apresiasi seni teater siswa.',
  ),
  3 => 
  array (
    'name' => 'Anita Septia, S.Pd',
    'role' => 'Guru Bahasa Indonesia',
    'photo' => '/uploads/media/1a306591b4f11e6554f591c37690d5b8.webp',
    'bio' => 'Guru Bahasa Indonesia berdedikasi membina literasi dan kecakapan berbahasa.',
  ),
  4 => 
  array (
    'name' => 'Nurbaiti Mafaza, Lc',
    'role' => 'Guru Bahasa Arab & TTQ',
    'photo' => '/uploads/media/8a9b894e3694bf33b6f404e78dbe0aa4.webp',
    'bio' => 'Lulusan Al-Azhar Kairo, mengampu Bahasa Arab dan bimbingan TTQ mutqin.',
  ),
  5 => 
  array (
    'name' => 'Ega Maharani, S.Si., Gr.',
    'role' => 'Guru Matematika & TIK',
    'photo' => '/uploads/media/594dd0069de306c30552420e1b926084.webp',
    'bio' => 'Guru Matematika dan TIK membina logika sains dan keterampilan digital.',
  ),
  6 => 
  array (
    'name' => 'Syaifudin, S.Sn., Gr.',
    'role' => 'Guru PJOK & Seni Rupa',
    'photo' => '/uploads/media/83f5cdfe22b97802cb88ecddf4a22486.webp',
    'bio' => 'Lulusan ISI Yogyakarta, mengajar PJOK dan seni rupa kriya siswa.',
  ),
  7 => 
  array (
    'name' => 'Nini Anggraini, S.Pd',
    'role' => 'Guru Hadist, PAI & TTQ',
    'photo' => '/uploads/media/54a2d99ab10745e07564015cfc1228ee.webp',
    'bio' => 'Pembina mata pelajaran Hadist, PAI, serta pembiasaan hafalan Qur\'an.',
  ),
  8 => 
  array (
    'name' => 'Rifda Saugina, S.Pd',
    'role' => 'Guru Bahasa Inggris',
    'photo' => '/uploads/media/1ab1778a6021f1ce288cf0e3b8031046.webp',
    'bio' => 'Guru Bahasa Inggris dan pembina English Club SMP IT Robbani.',
  ),
  9 => 
  array (
    'name' => 'Nurul Hamida Yanti, S.E.',
    'role' => 'Guru PAI, Hadist & TTQ',
    'photo' => '/uploads/media/b839d8b384fd3d66b6c08bdb59e54839.webp',
    'bio' => 'Guru mata pelajaran PAI, Hadits dan Tahsin Tahfidz Al-Qur\'an.',
  ),
  10 => 
  array (
    'name' => 'Adelia Jesika, S.Pd',
    'role' => 'Staff Tata Usaha',
    'photo' => '/uploads/media/105be986293de8c41c1e9c49bd4c40ce.webp',
    'bio' => 'Staff Tata Usaha dan pelayanan administrasi akademik SMP IT Robbani.',
  ),
  11 => 
  array (
    'name' => 'Muhammad Yusuf, S.Sos',
    'role' => 'Staff Keuangan & Karakter',
    'photo' => '/uploads/media/3c2fedb6aea0123567c6132ad53e8814.webp',
    'bio' => 'Staff Keuangan dan pembina ketertiban serta karakter islami siswa.',
  ),
),
                'facilities' => array (
  0 => 
  array (
    'title' => 'Gedung Sekolah Representatif',
    'badge' => 'Gedung Utama',
    'icon' => 'ud83cudfe2',
    'desc' => 'Gedung sekolah SMP IT Robbani yang bersih, kokoh, representatif, serta dilengkapi sistem pengamanan dan lingkungan asri.',
    'image' => '/images/facilities/gedung_smpit.jpg',
  ),
  1 => 
  array (
    'title' => 'Ruang Kelas Digital Ber-AC',
    'badge' => 'Ruang Kelas',
    'icon' => 'ud83dudcbb',
    'desc' => 'SMP IT Robbani memiliki ruang kelas yang nyaman. Setiap ruang kelas di SMP IT Robbani sudah memiliki fasilitas AC, Kipas Angin, Loker dan Pojok Baca untuk menunjang pembelajaran dan kenyamanan pada saat proses pembelajaran siswa.',
    'image' => '/images/facilities/ruang_kelas_smpit.jpg',
  ),
  2 => 
  array (
    'title' => 'Toilet Bersih & Higienis',
    'badge' => 'Sanitasi',
    'icon' => 'ud83dudebe',
    'desc' => 'SMP IT Robbani memiliki toilet bersih dan nyaman yang dilengkapi dengan wastafel, Toilet duduk dan jongkok bagi siswa.',
    'image' => '/images/facilities/toilet_smpit.jpg',
  ),
  3 => 
  array (
    'title' => 'Tablet Digital Siswa',
    'badge' => 'Teknologi Pembelajaran',
    'icon' => 'ud83dudcf1',
    'desc' => 'Siswa SMP IT Robbani mendapatkan fasilitas Tablet bagi siswanya untuk menunjang proses pembelajaran digital anak.',
    'image' => '/images/facilities/tablet_smpit.jpg',
  ),
  4 => 
  array (
    'title' => 'Kantin Sehat Sekolah',
    'badge' => 'Nutrisi Siswa',
    'icon' => 'ud83cudf71',
    'desc' => 'Kantin sehat dan bersih menunjang gizi serta kebutuhan konsumsi harian siswa SMP IT Robbani.',
    'image' => '/images/facilities/kantin_smpit.jpg',
  ),
  5 => 
  array (
    'title' => 'Lapangan Olahraga Sekolah',
    'badge' => 'Area Olahraga',
    'icon' => 'ud83cudfc0',
    'desc' => 'Lapangan olahraga terbuka untuk aktivitas futsal, basket, memanah, volly, dan kegiatan fisik siswa SMP IT.',
    'image' => '/images/facilities/lapangan_smpit.jpg',
  ),
),
                'ekskul' => array (
  0 => 
  array (
    'title' => 'Futsal SMP IT Robbani',
    'badge' => 'Olahraga Tim',
    'icon' => 'u26bd',
    'desc' => 'Wadah bagi siswa SMP IT Robbani mengembangkan bakat olahraga futsal, ketangkasan fisik, dan kerja sama tim.',
    'image' => '/images/ekskul/futsal.webp',
  ),
  1 => 
  array (
    'title' => 'Panahan Sunnah (Archery)',
    'badge' => 'Olahraga Sunnah',
    'icon' => 'ud83cudff9',
    'desc' => 'Melatih fokus, ketenangan emosi, ketepatan sasaran, dan kedisiplinan siswa.',
    'image' => '/images/ekskul/panahan.webp',
  ),
  2 => 
  array (
    'title' => 'Coding & Keterampilan Digital',
    'badge' => 'Teknologi & IT',
    'icon' => 'ud83dudcbb',
    'desc' => 'Wadah siswa menguasai logika pemograman dasar, pembuatan website, dan teknologi masa depan.',
    'image' => '/images/ekskul/coding.webp',
  ),
  3 => 
  array (
    'title' => 'Seni Tari Kreasi Islami',
    'badge' => 'Seni Budaya',
    'icon' => 'ud83dudc83',
    'desc' => 'Mengembangkan minat bakat siswa dibidang seni tari kreasi bernuansa islami dan seni nusantara.',
    'image' => '/images/ekskul/seni_tari.webp',
  ),
  4 => 
  array (
    'title' => 'Public Speaking & Leadership',
    'badge' => 'Komunikasi & Bahasa',
    'icon' => 'ud83cudf99ufe0f',
    'desc' => 'Menggali dan mengembangkan potensi kepemimpinan serta orator publik dalam berbagai forum siswa.',
    'image' => '/images/ekskul/public_speaking.webp',
  ),
  5 => 
  array (
    'title' => 'English Club SMP IT',
    'badge' => 'Bahasa Asing',
    'icon' => 'ud83cudf0d',
    'desc' => 'Lingkungan belajar Bahasa Inggris yang interaktif, komunikatif, dan menyenangkan.',
    'image' => '/images/ekskul/english_club.webp',
  ),
  6 => 
  array (
    'title' => 'Pramuka SIT Robbani',
    'badge' => 'Kepanduan Wajib',
    'icon' => 'ud83cudfd5ufe0f',
    'desc' => 'Kegiatan kepanduan khas JSIT untuk melatih kemandirian, kepemimpinan, dan kecintaan alam.',
    'image' => '/images/ekskul/pramuka.webp',
  ),
  7 => 
  array (
    'title' => 'Digital Art & Graphic Design',
    'badge' => 'Desain & Media',
    'icon' => 'ud83cudfa8',
    'desc' => 'Melatih kreativitas siswa dalam bidang desain grafis, ilustrasi digital, dan media publikasi.',
    'image' => '/images/ekskul/digital_art.webp',
  ),
),
                'gallery' => [
                    ['title' => 'Masa Pengenalan Lingkungan Sekolah (MPLS) T.A 2024-2025', 'image' => '/uploads/media/galeri_smp_img20240709083223-1-scaled_18e51f78.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Perayaan PHBI 17 Agustus', 'image' => '/uploads/media/galeri_smp_img20240819131517-1-scaled_6693d6a7.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Maulid Nabi SAW', 'image' => '/uploads/media/galeri_smp_img20240913142927-scaled_6d212e97.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Qur\'an Camp 2024', 'image' => '/uploads/media/galeri_smp_img20241024073409-scaled_360d42b0.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Field Trip 2024', 'image' => '/uploads/media/galeri_smp_img20241119102223-scaled_788f1986.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Pemilihan Ketua OSIS 2024', 'image' => '/uploads/media/galeri_smp_img20240830115113-scaled_4b8bbb17.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Robbani Championship', 'image' => '/uploads/media/galeri_smp_whatsapp-image-2024-12-16-at-102821-2-scaled_61034194.jpeg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Manasik Haji 2025', 'image' => '/uploads/media/galeri_smp_img20250226092613-scaled_86fe2c73.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Pertemuan Orang Tua Murid dan Guru (POMG) TAHUN 2025', 'image' => '/uploads/media/galeri_smp_img-20250712-wa0025-scaled_a6d2e632.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Masa Pengenalan Lingkungan Satuan Pendidikan Ramah (MPLS RAMAH) Tahun 2025', 'image' => '/uploads/media/galeri_smp_img20250714090512-scaled_70a95c33.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'PHBN 17 Agustus 2025', 'image' => '/uploads/media/galeri_smp_img20250814080012-scaled_eb376144.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Maulid Nabi 2025', 'image' => '/uploads/media/galeri_smp_img20250910081523-scaled_38c36439.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Manasik Haji 2025 (Sesi II)', 'image' => '/uploads/media/galeri_smp_img20251030093609-scaled_d6c0aa6f.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Qur\'an Camp 2025', 'image' => '/uploads/media/galeri_smp_img-20251101-wa0001_f6624ecd.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Field Trip 2025', 'image' => '/uploads/media/galeri_smp_img-20251119-wa0023-scaled_c470b004.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Robbani Championship 2025', 'image' => '/uploads/media/galeri_smp_img20251212085127-1-scaled_6c7e442e.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Pemenang SITRU Genius Competition (SGC) 2026', 'image' => '/uploads/media/galeri_smp_img-20260128-wa0008_89754da8.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Perkemahan Kamis Jumat', 'image' => '/uploads/media/galeri_smp_img20260212201615-scaled_715417cd.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Pesantren Ramadhan', 'image' => '/uploads/media/galeri_smp_img-20260312-wa0029-scaled_052d1bbb.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Kegiatan Penanaman Hidroponik', 'image' => '/uploads/media/galeri_smp_img20260415095059-scaled_939caba2.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                    ['title' => 'Masa Pengenalan Lingkungan Sekolah T.A 2026-2027', 'image' => '/uploads/media/galeri_smp_img-20260713-wa0032-scaled_b6afa939.jpg', 'category' => 'Kegiatan', 'date' => '16 October 2026'],
                ],
                'alumni' => [
                    ['name' => 'Wali Murid SMP IT Robbani', 'title' => 'Orang Tua Murid', 'text' => 'Pendidikan adab dan hafalan Qur\'an di SIT Robbani luar biasa mendampingi perkembangan ananda di rumah.', 'avatar' => '/images/avatar-gray-person.svg'],
                    ['name' => 'Alumni Berprestasi', 'title' => 'Alumni SIT Robbani', 'text' => 'Fasilitas belajar modern dan bimbingan para asatidz sangat mendukung minat siswa di bidang sains dan tahfidz.', 'avatar' => '/images/avatar-gray-person.svg'],
                    ['name' => 'Bunda Siswa', 'title' => 'Wali Murid', 'text' => 'Suasana sekolah ramah anak dan asri, komunikasi dewan guru kepada kami orang tua sangat terbuka.', 'avatar' => '/images/avatar-gray-person.svg'],
                ],
            ],
            'smait' => [
                'name' => 'SMA IT Plus Robbani',
                'code' => 'SMAIT',
                'npsn' => '69989912',
                'akreditasi' => 'Terakreditasi B',
                'sub_badge' => 'KABUPATEN OGAN ILIR - Tahap Persiapan Operasional',
                'kurikulum' => 'Merdeka & Kekhasan JSIT',
                'tagline' => 'Sekolah Menengah Atas Islam Terpadu - Segera Dibuka',
                'principal_name' => 'Fulan',
                'principal_title' => 'Kepala SMA IT Plus Robbani',
                'principal_photo' => '/images/principals/kepsek-smait-gray.svg',
                'principal_greeting' => 'Pendidikan tingkat SMA IT Plus Robbani saat ini sedang dalam tahap persiapan sarana prasarana dan perizinan operasional resmi. Insya Allah segera hadir untuk melahirkan generasi pemimpin bangsa yang Qur\'ani dan berwawasan teknologi global.',
                'description' => 'SMA IT Plus Robbani saat ini dalam tahap persiapan pembukaan dan perizinan operasional resmi. Program pendidikan dirancang untuk mempersiapkan siswa menuju perguruan tinggi unggulan dan penguasaan ilmu syar\'i serta sains teknologi modern.',
                'vision' => 'Menjadi Lembaga Pendidikan Menengah Atas Islam Terkemuka yang Mencetak Cendekia Qur\'ani, Unggul dalam Riset Sains & Teknologi, serta Berkarakter Pemimpin Global.',
                'missions' => [
                    'Menghantarkan siswa menguasai hafalan Al-Qur\'an mutqin serta memahami dasar-dasar ilmu syariah.',
                    'Mempersiapkan siswa secara intensif menembus PTN favorit dalam negeri dan beasiswa perguruan tinggi luar negeri.',
                    'Membekali siswa keterampilan riset ilmiah, computational thinking, dan kecerdasan buatan.',
                    'Membina kedewasaan, kemandirian, dan ukhuwah islamiyah melalui kehidupan kampus yang terstruktur dan bermartabat.',
                ],
                'history' => [
                    'title' => 'Tahap Persiapan SMA IT Plus Robbani Ogan Ilir',
                    'badge' => 'Jejak Langkah & Perkembangan',
                    'image' => '/images/logo-robbani-official.png',
                    'paragraphs' => [
                        'Pendidikan tingkat SMA IT Plus Robbani didirikan di bawah naungan Yayasan Generasi Robbani Sumatera Selatan sebagai wujud komitmen memberikan kesinambungan pendidikan Islam terpadu lanjutan di Kabupaten Ogan Ilir.',
                        'Saat ini institusi sedang merampungkan pemenuhan sarana laboratorium modern, asrama, dan perizinan dinas terkait.',
                        'Insya Allah SMA IT Plus Robbani akan segera membuka penerimaan peserta didik baru begitu seluruh proses legalitas dan sarana siap.',
                    ],
                ],
                'phone' => '0811747472',
                'whatsapp' => '0811747472',
                'email' => 'smait@sitrobbani.sch.id',
                'city' => 'Indralaya, Ogan Ilir, Sumatera Selatan',
                'address' => 'Jalan Sarjana Kompleks SIT Robbani, Kelurahan Timbangan, Indralaya Utara, Kabupaten Ogan Ilir, Sumatera Selatan',
                'domain' => 'sitrobbani.sch.id',
                'logo' => '/images/logo_smait.png',
                'flyer' => '/images/spmb/flyer-spmb-sit-robbani.webp',
                'campus_photo' => '/images/logo-robbani-official.png',
                'hero_bg_image' => '',
                'hero_image' => '',
                'students_count' => 0,
                'employees_count' => 8,
                'classrooms_count' => 0,
                'target_hafalan' => '10 - 30 Juz',
                'theme' => $themeTokens['smait'] ?? [],
                'programs' => [],
                'teachers' => [
                    ['name' => 'Fulan', 'role' => 'Kepala SMA IT Plus Robbani', 'photo' => '/images/principals/kepsek-smait-gray.svg', 'bio' => 'Pimpinan satuan pendidikan SMA IT Plus Robbani.'],
                    ['name' => 'Fulanah', 'role' => 'Wakil Kepala Sekolah Bidang Kurikulum', 'photo' => '/images/principals/kepsek-smait-gray.svg', 'bio' => 'Koordinator pengembangan kurikulum terpadu JSIT & persiapan PTN.'],
                    ['name' => 'Fulan', 'role' => 'Koordinator Al-Qur\'an & Tahfidz', 'photo' => '/images/principals/kepsek-smait-gray.svg', 'bio' => 'Pembina program tahsin dan tahfidzul Qur\'an mutqin.'],
                    ['name' => 'Fulanah', 'role' => 'Guru Matematika & Sains', 'photo' => '/images/principals/kepsek-smait-gray.svg', 'bio' => 'Pendidik bidang sains, riset ilmiah, dan penalaran kuantitatif.'],
                    ['name' => 'Fulan', 'role' => 'Guru Informatika & Teknologi Digital', 'photo' => '/images/principals/kepsek-smait-gray.svg', 'bio' => 'Pendidik bidang informatika, pemrograman, dan literasi digital.'],
                    ['name' => 'Fulanah', 'role' => 'Guru Bahasa Inggris & Literasi', 'photo' => '/images/principals/kepsek-smait-gray.svg', 'bio' => 'Pendidik kecakapan bahasa asing dan literasi akademik.'],
                    ['name' => 'Fulan', 'role' => 'Guru PAI & Pembina BPI', 'photo' => '/images/principals/kepsek-smait-gray.svg', 'bio' => 'Pembina karakter Bina Pribadi Islami dan adab siswa.'],
                    ['name' => 'Fulanah', 'role' => 'Staf Administrasi & Tata Usaha', 'photo' => '/images/principals/kepsek-smait-gray.svg', 'bio' => 'Pelayanan administrasi akademik dan kesekretariatan SMA IT Plus Robbani.'],
                ],
                'facilities' => [],
                'ekskul' => [],
                'prestasi' => [],
                'gallery' => [],
                'videos' => [],
                'agenda' => [],
                'announcements' => [],
                'alumni' => [],
                'status' => 'BELUM_DIBUKA',
            ],
        ];

        foreach ($unitMap as $uK => &$uData) {
            if (empty($uData['downloads'])) {
                $uData['downloads'] = $this->getDefaultDownloads();
            }
            if (empty($uData['ebooks'])) {
                $uData['ebooks'] = $this->getDefaultEbooks($uK);
            }
            if (empty($uData['hymne_mars'])) {
                $uData['hymne_mars'] = $this->getDefaultHymneMars($uData['name'] ?? '');
            }
            if (empty($uData['logo_info'])) {
                $uData['logo_info'] = $this->getDefaultLogoInfo($uData['name'] ?? '');
            }
            if (empty($uData['org_structure'])) {
                $uData['org_structure'] = $this->getDefaultOrgStructure($uData);
            }
            if (empty($uData['socials'])) {
                $uData['socials'] = $this->getDefaultSocials();
            }
            if (!isset($uData['status'])) {
                $uData['status'] = ($uK === 'smait') ? 'BELUM_DIBUKA' : 'AKTIF';
            }
            if (empty($uData['status_alert_message'])) {
                $uData['status_alert_message'] = ($uK === 'smait') ? 'SMA IT Plus Robbani saat ini dalam tahap persiapan operasional pembukaan. Data kegiatan dan pendaftaran belum dibuka.' : '';
            }
        }
        unset($uData);

        return $unitMap;
    }

    public static function getDefaultDownloads(): array
    {
        return [
            [
                'title' => 'Brosur Resmi SPMB TA 2026/2027',
                'desc' => 'Informasi lengkap persyaratan pendaftaran, jadwal seleksi, kuota kelas, dan rincian biaya pendidikan.',
                'category' => 'spmb',
                'format' => 'PDF',
                'size' => '1.2 MB',
                'downloads' => 1420,
                'url' => '/downloads/brosur-spmb-sit-robbani.pdf',
                'filename' => 'Brosur-SPMB-SIT-Robbani.pdf'
            ],
            [
                'title' => 'Buku Saku Adab & Muwashofat Siswa',
                'desc' => 'Panduan adab harian islami, tata tertib siswa, dan pembiasaan ibadah yaumiyah di sekolah dan rumah.',
                'category' => 'tatatertib',
                'format' => 'PDF',
                'size' => '1.2 MB',
                'downloads' => 980,
                'url' => '/downloads/pedoman-adab-siswa.pdf',
                'filename' => 'Buku-Saku-Adab-Siswa.pdf'
            ],
            [
                'title' => 'Kalender Akademik Terpadu TA 2026/2027',
                'desc' => 'Jadwal masuk sekolah, penilaian tengah semester, asesmen sumatif, munaqosah tahfidz, dan hari libur nasional.',
                'category' => 'kurikulum',
                'format' => 'PDF',
                'size' => '1.2 MB',
                'downloads' => 2130,
                'url' => '/downloads/kalender-akademik-sit-robbani.pdf',
                'filename' => 'Kalender-Akademik-SIT-Robbani.pdf'
            ],
            [
                'title' => 'Panduan Target Capaian Mutqin Tahfidz Al-Qur\'an',
                'desc' => 'Silabus target hafalan per jenjang kelas, metode talaqqi mandiri, dan kisi-kisi munaqosah bersertifikat.',
                'category' => 'kurikulum',
                'format' => 'PDF',
                'size' => '1.2 MB',
                'downloads' => 1670,
                'url' => '/downloads/panduan-tahfidz-mutqin.pdf',
                'filename' => 'Panduan-Tahfidz-Mutqin.pdf'
            ],
            [
                'title' => 'Panduan Kurikulum JSIT Indonesia Terpadu',
                'desc' => 'Standar kompetensi dan integrasi kurikulum nasional dengan nilai-nilai keislaman JSIT Indonesia.',
                'category' => 'kurikulum',
                'format' => 'PDF',
                'size' => '1.2 MB',
                'downloads' => 840,
                'url' => '/downloads/panduan-kurikulum-jsit.pdf',
                'filename' => 'Panduan-Kurikulum-JSIT.pdf'
            ],
            [
                'title' => 'Formulir Permohonan Izin Kunjungan / Silaturahmi',
                'desc' => 'Format surat resmi pengajuan studi tiru atau silaturahmi instansi mitra ke kampus SIT Robbani.',
                'category' => 'formulir',
                'format' => 'PDF',
                'size' => '1.2 MB',
                'downloads' => 450,
                'url' => '/downloads/formulir-izin-kunjungan.pdf',
                'filename' => 'Formulir-Izin-Kunjungan.pdf'
            ],
            [
                'title' => 'Formulir Pengajuan Beasiswa Siswa Berprestasi & Yatim',
                'desc' => 'Berkas persyaratan permohonan keringanan biaya pendidikan dan beasiswa yayasan bagi siswa berprestasi.',
                'category' => 'formulir',
                'format' => 'PDF',
                'size' => '1.2 MB',
                'downloads' => 780,
                'url' => '/downloads/formulir-pengajuan-beasiswa.pdf',
                'filename' => 'Formulir-Pengajuan-Beasiswa.pdf'
            ],
            [
                'title' => 'Paket Logo Resmi & Identitas Visual HD',
                'desc' => 'Paket lambang resmi SIT Robbani resolusi tinggi untuk publikasi, spanduk, dan media mitra.',
                'category' => 'logo',
                'format' => 'PDF',
                'size' => '1.2 MB',
                'downloads' => 610,
                'url' => '/downloads/paket-logo-sit-robbani.pdf',
                'filename' => 'Paket-Logo-Resmi-SIT-Robbani.pdf'
            ]
        ];
    }

    public static function getDefaultEbooks($code = 'sdit'): array
    {
        $catalogueByUnit = [
            'tkit' => [
                [
                    'title' => 'Modul Bermain Kreatif & Sentra Karakter TKIT',
                    'author' => 'Tim Pendidik PAUD IT Robbani',
                    'level' => 'Kelompok Bermain & TK-A/B',
                    'cover' => '/uploads/covers/cover-sentra-tkit.webp',
                    'pages' => '72 Halaman',
                    'size' => '1.2 MB',
                    'desc' => 'Panduan sentra bermain peran, eksplorasi seni, pengenalan hijaiyah, doa harian, dan pembiasaan adab islami usia dini.',
                    'file' => '/downloads/ebooks/modul-sentra-dan-bermain-kreatif-tkit.pdf',
                    'filename' => 'Modul-Bermain-Kreatif-TKIT.pdf',
                    'tag' => 'Kreativitas & Karakter'
                ],
                [
                    'title' => 'Panduan Tahfidz Mutqin Ceria Anak & Balita',
                    'author' => 'Tim Tahfidz PAUD Robbani',
                    'level' => 'Juz 30 & Doa Harian',
                    'cover' => '/uploads/covers/cover-tahfidz-mutqin.webp',
                    'pages' => '84 Halaman',
                    'size' => '1.2 MB',
                    'desc' => 'Metode talaqqi ceria, murottal visual, dan mutabaah hafalan surat-surat pendek bagi anak usia dini.',
                    'file' => '/downloads/ebooks/panduan-kurikulum-tahfidz-mutqin.pdf',
                    'filename' => 'Panduan-Tahfidz-Anak-Robbani.pdf',
                    'tag' => 'Tahfidz Al-Qur\'an'
                ],
                [
                    'title' => 'Buku Saku 10 Adab & Karakter Siswa',
                    'author' => 'Bidang Karakter SIT Robbani',
                    'level' => 'Pegangan Siswa & Orang Tua',
                    'cover' => '/uploads/covers/cover-karakter-siswa.webp',
                    'pages' => '62 Halaman',
                    'size' => '1.2 MB',
                    'desc' => 'Ulasan 10 pilar karakter pribadi muslim cilik standar mutu JSIT Indonesia dan penerapannya di rumah.',
                    'file' => '/downloads/ebooks/buku-saku-adab-karakter-siswa.pdf',
                    'filename' => 'Buku-Saku-Adab-Siswa.pdf',
                    'tag' => 'Adab & Akhlak'
                ],
                [
                    'title' => 'Kamus Bergambar Kosakata Arab - Inggris',
                    'author' => 'Language Center SIT Robbani',
                    'level' => 'Bilingual Kids',
                    'cover' => '/uploads/covers/cover-bilingual-arab-inggris.webp',
                    'pages' => '96 Halaman',
                    'size' => '1.2 MB',
                    'desc' => 'Kamus tematik bergambar kosakata benda di sekitar, anggota tubuh, dan percakapan islami dwibahasa.',
                    'file' => '/downloads/ebooks/buku-saku-kosakata-bilingual-arab-inggris.pdf',
                    'filename' => 'Kamus-Bergambar-Anak.pdf',
                    'tag' => 'Bahasa Asing'
                ]
            ],
            'sdit' => [
                [
                    'title' => 'Modul Literasi Sains Tematik SD IT Robbani',
                    'author' => 'Dr. H. Ahmad Fauzi, M.Pd. & Tim',
                    'level' => 'Kelas 1 - 6 SD IT',
                    'cover' => '/uploads/covers/cover-tematik-sdit.webp',
                    'pages' => '120 Halaman',
                    'size' => '1.2 MB',
                    'desc' => 'Buku panduan Kurikulum Merdeka terintegrasi keislaman, eksperimen sains seru, dan lembar kerja tadabbur alam.',
                    'file' => '/downloads/ebooks/modul-literasi-sains-tematik-sdit.pdf',
                    'filename' => 'Modul-Literasi-Sains-SDIT.pdf',
                    'tag' => 'Sains & Kurikulum'
                ],
                [
                    'title' => 'Modul Panduan Tahfidz & Tajwid Al-Qur\'an',
                    'author' => 'Tim Pengembang Tahfidz Robbani',
                    'level' => 'Target 3 Juz Mutqin',
                    'cover' => '/uploads/covers/cover-tahfidz-mutqin.webp',
                    'pages' => '84 Halaman',
                    'size' => '1.2 MB',
                    'desc' => 'Panduan makharijul huruf, sifat huruf, kaidah tajwid praktis, dan mutabaah hafalan mandiri siswa.',
                    'file' => '/downloads/ebooks/panduan-kurikulum-tahfidz-mutqin.pdf',
                    'filename' => 'Panduan-Tahfidz-Tajwid-SDIT.pdf',
                    'tag' => 'Tahfidz Al-Qur\'an'
                ],
                [
                    'title' => 'Buku Saku 10 Muwashofat Siswa Robbani',
                    'author' => 'Bidang Pembinaan Karakter & BPI',
                    'level' => 'Standar Mutu JSIT',
                    'cover' => '/uploads/covers/cover-karakter-siswa.webp',
                    'pages' => '62 Halaman',
                    'size' => '1.2 MB',
                    'desc' => 'Pedoman pengamalan 10 kompetensi karakter siswa Robbani: ibadah benar, aqidah lurus, dan akhlak kokoh.',
                    'file' => '/downloads/ebooks/buku-saku-adab-karakter-siswa.pdf',
                    'filename' => 'Buku-Saku-Adab-Siswa.pdf',
                    'tag' => 'Karakter & BPI'
                ],
                [
                    'title' => 'Kamus Saku Kosakata Bahasa Arab - Inggris',
                    'author' => 'Language Center SIT Robbani',
                    'level' => 'Bilingual School Level',
                    'cover' => '/uploads/covers/cover-bilingual-arab-inggris.webp',
                    'pages' => '96 Halaman',
                    'size' => '1.2 MB',
                    'desc' => 'Panduan percakapan dwibahasa harian, mufrodat tematik, dan ungkapan santun di lingkungan sekolah.',
                    'file' => '/downloads/ebooks/buku-saku-kosakata-bilingual-arab-inggris.pdf',
                    'filename' => 'Kamus-Bilingual-Siswa.pdf',
                    'tag' => 'Bahasa Asing'
                ]
            ],
            'smpit' => [
                [
                    'title' => 'Modul Pembelajaran Digital Sains & Informatika SMP IT',
                    'author' => 'Tim Guru IPA & IT SMP IT',
                    'level' => 'Kelas VII - IX SMP IT',
                    'cover' => '/uploads/covers/cover-tematik-sdit.webp',
                    'pages' => '140 Halaman',
                    'size' => '1.4 MB',
                    'desc' => 'Modul praktikum informatika, logika koding dasar, dan sains terpadu terintegrasi adab islami.',
                    'file' => '/downloads/ebooks/modul-literasi-sains-tematik-sdit.pdf',
                    'filename' => 'Modul-Sains-Informatika-SMPIT.pdf',
                    'tag' => 'Sains & Teknologi'
                ],
                [
                    'title' => 'Panduan Tahsin & Tahfidz 5-10 Juz Al-Qur\'an Mutqin',
                    'author' => 'Tim LP3Q SIT Robbani',
                    'level' => 'SMP IT Robbani',
                    'cover' => '/uploads/covers/cover-tahfidz-mutqin.webp',
                    'pages' => '96 Halaman',
                    'size' => '1.2 MB',
                    'desc' => 'Target capaian tasmi\', munaqosah, hukum tajwid mad far\'i, dan metode murojaah intensif mandiri.',
                    'file' => '/downloads/ebooks/panduan-kurikulum-tahfidz-mutqin.pdf',
                    'filename' => 'Panduan-Tahfidz-SMPIT.pdf',
                    'tag' => 'Tahfidz Al-Qur\'an'
                ],
                [
                    'title' => 'Pedoman Pembinaan BPI & Leadership Remaja Muslim',
                    'author' => 'Bidang Kesiswaan SMP IT',
                    'level' => 'Fullday School',
                    'cover' => '/uploads/covers/cover-karakter-siswa.webp',
                    'pages' => '76 Halaman',
                    'size' => '1.1 MB',
                    'desc' => 'Kurikulum pembinaan akhlak remaja, materi mentoring kelompok kecil, dan adab bermedia sosial.',
                    'file' => '/downloads/ebooks/buku-saku-adab-karakter-siswa.pdf',
                    'filename' => 'Pedoman-BPI-SMPIT.pdf',
                    'tag' => 'Karakter & BPI'
                ],
                [
                    'title' => 'English & Arabic Daily Conversation Pocketbook',
                    'author' => 'Language Club SMP IT',
                    'level' => 'Daily Conversation',
                    'cover' => '/uploads/covers/cover-bilingual-arab-inggris.webp',
                    'pages' => '110 Halaman',
                    'size' => '1.3 MB',
                    'desc' => 'Buku saku percakapan harian dua bahasa, ungkapan umum di kelas, masjid, dan asrama sekolah.',
                    'file' => '/downloads/ebooks/buku-saku-kosakata-bilingual-arab-inggris.pdf',
                    'filename' => 'Daily-Conversation-SMPIT.pdf',
                    'tag' => 'Bahasa Asing'
                ]
            ],
            'smait' => [
                [
                    'title' => 'Modul Sukses UTBK SNBT & Lolos PTN Favorit',
                    'author' => 'Tim Sukses Akademik SMA IT Plus',
                    'level' => 'Kelas X - XII SMA IT Plus',
                    'cover' => '/uploads/covers/cover-tematik-sdit.webp',
                    'pages' => '160 Halaman',
                    'size' => '1.8 MB',
                    'desc' => 'Kompilasi soal penalaran umum, literasi bahasa, dan penalaran matematika dilengkapi trik pembahasan cerdas.',
                    'file' => '/downloads/ebooks/modul-literasi-sains-tematik-sdit.pdf',
                    'filename' => 'Modul-Sukses-UTBK-SMAIT.pdf',
                    'tag' => 'Persiapan PTN'
                ],
                [
                    'title' => 'Pedoman Riset Karya Tulis Ilmiah Remaja (KIR)',
                    'author' => 'Laboratorium Riset SMA IT Plus',
                    'level' => 'Sains & Humaniora',
                    'cover' => '/uploads/covers/cover-sentra-tkit.webp',
                    'pages' => '88 Halaman',
                    'size' => '1.2 MB',
                    'desc' => 'Metodologi penelitian sains, penulisan abstrak ilmiah berstandar lomba nasional, dan etika riset kejujuran.',
                    'file' => '/downloads/ebooks/panduan-kurikulum-tahfidz-mutqin.pdf',
                    'filename' => 'Panduan-KIR-SMAIT.pdf',
                    'tag' => 'Riset & Sains'
                ]
            ]
        ];

        return $catalogueByUnit[strtolower($code)] ?? $catalogueByUnit['sdit'];
    }

    public static function getDefaultHymneMars($schoolName = ''): array
    {
        return [
            'youtube_url' => 'https://www.youtube.com/watch?v=ijDo1wLvZ6w',
            'audio_url' => '/uploads/mars-jsit.mp3',
            'mars_title' => 'MARS JSIT INDONESIA',
            'mars_lyrics' => "Bait I:\nDengan berbekal semangat kami melangkah\nMenjalin ukhuwah dengan tekad membaja\nMenuju mutu pendidikan Indonesia\nMelahirkan generasi cerdas mulia (2x)\n\nReff / Koor:\nKami Jaringan Sekolah Islam Terpadu\nSambut masa depan wajah Indonesia baru\nBersama tinggikan martabat dan citra guru\nIndonesia pasti maju! (pasti maju)\n\nBait II:\nDi sinilah tempat kami berkarya\nMenggapai harapan meraih cita-cita\nSebagai penggerak dan pemberdaya bangsa\nWujudkan masyarakat cerdas dan sejahtera (2x)\n\nReff / Koor:\nKami Jaringan Sekolah Islam Terpadu\nBangkit serentak menyongsong peradaban baru\nBulatkan tekad dan cita membangun bangsa\nIndonesia maju dan berjaya! (dan berjaya)",
            'hymne_title' => 'Hymne Sekolah Robbani',
            'hymne_lyrics' => "Bait I:\nDi bumi Indralaya nan damai permai\nTumbuh mekar generasi Robbani\nMenuntut ilmu ikhlas di hati\nCinta Allah dan Rasul abadi\n\nReff:\nRobbani... Lentera peradaban kami\nKokoh akidah mulia pekerti\nAl-Qur'an dan Sunnah pedoman sejati\nBerbakti untuk nusa dan pertiwi\n\nBait II:\nMenggenggam ilmu menatap dunia\nSantun beradab unggul berkarya\nSemoga Allah meridhoi selamanya\nRobbani jaya sepanjang masa",
            'muwashofat_list' => [
                ['no' => 1, 'name' => 'Salimul Aqidah', 'desc' => 'Aqidah yang Lurus'],
                ['no' => 2, 'name' => 'Shahihul Ibadah', 'desc' => 'Ibadah yang Benar'],
                ['no' => 3, 'name' => 'Matinul Khuluq', 'desc' => 'Akhlak yang Kokoh'],
                ['no' => 4, 'name' => "Qadirun 'alal Kasbi", 'desc' => 'Mandiri & Berjiwa Usaha'],
                ['no' => 5, 'name' => 'Mutsaqqaful Fikri', 'desc' => 'Berwawasan Luas & Cerdas'],
                ['no' => 6, 'name' => 'Qawiyyul Jismi', 'desc' => 'Jasmani yang Sehat & Tangguh'],
                ['no' => 7, 'name' => 'Mujahidun Linafsihi', 'desc' => 'Mampu Mengendalikan Diri'],
                ['no' => 8, 'name' => "Munazzhamun fi Syu'unihi", 'desc' => 'Tertib dalam Segala Urusan'],
                ['no' => 9, 'name' => "Haritsun 'ala Waqtihi", 'desc' => 'Disiplin Terhadap Waktu'],
                ['no' => 10, 'name' => "Nafi'un Lighairihi", 'desc' => 'Bermanfaat Bagi Sesama'],
            ]
        ];
    }

    public static function getDefaultLogoInfo($schoolName = ''): array
    {
        return [
            'title' => 'Lambang Keagungan Ilmu & Ketakwaan Robbani',
            'subtitle' => 'Official Brand Identity',
            'description' => 'Logo memadukan nilai keislaman luhur, tradisi keilmuan Al-Qur\'an, dan orientasi masa depan sains dan teknologi berstandar Sekolah Islam Terpadu (JSIT).',
            'components' => [
                [
                    'icon' => 'fa-solid fa-mosque',
                    'title' => 'Kubah Masjid & Mihrab Keimanan',
                    'desc' => 'Melambangkan bahwa seluruh nafas kehidupan dan aktivitas pembelajaran bersumber dari Tauhidullah, ketaqwaan yang kokoh, dan kepatuhan mutlak pada syariat Allah SWT.'
                ],
                [
                    'icon' => 'fa-solid fa-book-quran',
                    'title' => 'Mushaf Al-Qur\'an yang Terbuka',
                    'desc' => 'Simbol pedoman hidup utama yang senantiasa dibaca, dihafal, dipahami, dan diamalkan oleh setiap siswa. Menjadi rujukan tertinggi dalam seluruh cabang ilmu pengetahuan.'
                ],
                [
                    'icon' => 'fa-solid fa-feather-pointed',
                    'title' => 'Pena Emas & Sayap Pengetahuan Modern',
                    'desc' => 'Menggambarkan kecendekiaan, daya nalar kritis, riset sains, dan kemampuan adaptasi tinggi terhadap kemajuan teknologi digital masa depan demi kemaslahatan umat.'
                ],
                [
                    'icon' => 'fa-solid fa-star',
                    'title' => 'Bintang Kemilau Cita-cita Luhur',
                    'desc' => 'Menunjukkan tekad mencetak generasi Robbani yang menjadi lentera penerang di tengah masyarakat, menginspirasi melalui keteladanan akhlak mulia dan prestasi gemilang.'
                ],
                [
                    'icon' => 'fa-solid fa-hands-holding-child',
                    'title' => 'Pita Kesatuan & Lingkaran Ukhuwah',
                    'desc' => 'Sinergi harmonis yang saling menguatkan antara Yayasan, Dewan Guru, Orang Tua Murid, dan masyarakat dalam membentuk ekosistem pendidikan yang penuh berkah.'
                ]
            ]
        ];
    }

    public static function getDefaultOrgStructure(array $info = []): array
    {
        return [
            'foundation_name' => 'Yayasan Generasi Robbani',
            'foundation_leader' => 'Sughesti Wulandari, S.Pd',
            'committee_name' => 'Komite Sekolah',
            'committee_sub' => 'Perwakilan Orang Tua & Tokoh',
            'waka_list' => [
                ['title' => 'Waka Kurikulum', 'desc' => 'Pengembangan Modul & Mutu Akademik', 'icon' => 'fa-solid fa-book-open'],
                ['title' => 'Waka Kesiswaan & Al-Qur\'an', 'desc' => 'Tahfidz, BPI & Kedisiplinan Adab', 'icon' => 'fa-solid fa-book-quran'],
                ['title' => 'Waka Sarana Prasarana', 'desc' => 'Fasilitas, Kebersihan & Keamanan', 'icon' => 'fa-solid fa-layer-group'],
                ['title' => 'Waka Humas & Kemitraan', 'desc' => 'SPMB, Kerjasama & Media Sosial', 'icon' => 'fa-solid fa-handshake']
            ],
            'technical_staff' => [
                ['title' => 'Dewan Guru & Wali Kelas', 'desc' => 'Pendidik profesional, guru bidang studi, pembina tahfidz dan asatidz asrama.', 'icon' => 'fa-solid fa-chalkboard-user'],
                ['title' => 'Tata Usaha & Tenaga Kependidikan', 'desc' => 'Administrasi, E-SPP, IT Support, Pustakawan, Laboran, dan Keamanan Kampus.', 'icon' => 'fa-solid fa-id-badge']
            ]
        ];
    }

    public static function getDefaultSocials(): array
    {
        return [
            'instagram' => 'https://instagram.com/sitrobbani',
            'youtube' => 'https://youtube.com/@sitrobbani',
            'facebook' => 'https://facebook.com/sitrobbani',
            'tiktok' => 'https://tiktok.com/@sitrobbani'
        ];
    }
}
