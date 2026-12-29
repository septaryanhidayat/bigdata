<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CbtExam;
use App\Models\CbtQuestion;
use App\Models\PpdbRegistration;
use App\Models\School;
use App\Models\Student;
use App\Models\Guardian;
use App\Models\Classroom;
use App\Models\AcademicYear;
use App\Models\SppBill;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class CbtPpdbController extends Controller
{
    public function cbtIndex(Request $request)
    {
        $schoolId = auth()->user()?->getEffectiveSchoolId();
        $examsQuery = CbtExam::with(['school', 'questions']);

        if ($schoolId) {
            $examsQuery->where('school_id', $schoolId);
        }

        $exams = $examsQuery->latest()->get();

        return view('admin.cbt.index', compact('exams', 'schoolId'));
    }

    public function storeCbtExam(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject_name' => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:1',
            'total_questions' => 'nullable|integer|min:0',
        ]);

        $schoolId = auth()->user()?->getEffectiveSchoolId();
        $targetSchoolId = $schoolId ?: ($request->school_id ?? School::first()?->id ?? 1);

        $exam = CbtExam::create([
            'school_id' => $targetSchoolId,
            'title' => $request->title,
            'subject_name' => $request->subject_name,
            'duration_minutes' => $request->duration_minutes,
            'total_questions' => $request->total_questions ?? 0,
            'start_time' => now(),
            'end_time' => now()->addDays(7),
            'status' => 'ACTIVE',
        ]);

        try {
            AuditLog::create([
                'user_id' => auth()->id() ?? 1,
                'action' => 'BUAT PAKET CBT',
                'model_type' => 'CbtExam',
                'model_id' => $exam->id,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable $e) {}

        return redirect()->back()->with('success', '✓ Paket Ujian CBT Baru berhasil dibuat!');
    }

    public function destroyExam($id)
    {
        $exam = CbtExam::findOrFail($id);
        $schoolId = auth()->user()?->getEffectiveSchoolId();
        if ($schoolId && $exam->school_id != $schoolId) {
            return redirect()->back()->with('error', 'Akses ditolak: Anda tidak berwenang menghapus paket ujian ini.');
        }

        $exam->delete();
        return redirect()->back()->with('success', '✓ Paket Ujian CBT berhasil dihapus.');
    }

    public function ppdbIndex(Request $request)
    {
        $user = auth()->user();
        $schoolId = $user?->getEffectiveSchoolId();
        $isGlobalAdmin = $user && ($user->isSuperAdmin() || $user->isYayasan() || $user->isHumas());

        $schools = School::orderBy('id')->get();

        $query = PpdbRegistration::with('school');

        // Scope to unit if unit admin
        if ($schoolId && !$isGlobalAdmin) {
            $query->where('school_id', $schoolId);
        } elseif ($request->filled('school_id') && $request->school_id !== 'all') {
            $query->where('school_id', $request->school_id);
        }

        // Search filter
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('registration_number', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%")
                  ->orWhere('previous_school', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Payment filter
        if ($request->filled('fee_paid') && $request->fee_paid !== 'all') {
            $query->where('fee_paid', (bool)$request->fee_paid);
        }

        // Calculate statistics
        $statsBaseQuery = clone $query;
        $totalCount = (clone $statsBaseQuery)->count();
        $pendingCount = (clone $statsBaseQuery)->where('status', 'PENDING')->count();
        $verifiedCount = (clone $statsBaseQuery)->where('status', 'DOCUMENT_VERIFIED')->count();
        $passedCount = (clone $statsBaseQuery)->where('status', 'PASSED')->count();
        $rejectedCount = (clone $statsBaseQuery)->where('status', 'REJECTED')->count();
        $totalRevenue = (clone $statsBaseQuery)->where('fee_paid', true)->sum('registration_fee');

        $registrations = $query->latest()->get();

        return view('admin.ppdb.index', compact(
            'registrations',
            'schools',
            'schoolId',
            'isGlobalAdmin',
            'totalCount',
            'pendingCount',
            'verifiedCount',
            'passedCount',
            'rejectedCount',
            'totalRevenue'
        ));
    }

    public function storePpdbAdmin(Request $request)
    {
        $request->validate([
            'school_id' => 'required|exists:schools,id',
            'full_name' => 'required|string|max:255',
            'parent_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:50',
            'target_level' => 'nullable|string|max:50',
            'previous_school' => 'nullable|string|max:255',
            'registration_fee' => 'required|numeric|min:0',
            'fee_paid' => 'nullable',
            'status' => 'required|in:PENDING,DOCUMENT_VERIFIED,PASSED,REJECTED',
            'nik' => 'nullable|string|max:30',
            'nisn' => 'nullable|string|max:30',
            'gender' => 'nullable|in:M,F,L,P,Laki-laki,Perempuan',
            'address' => 'nullable|string',
        ]);

        $school = School::findOrFail($request->school_id);
        $user = auth()->user();
        $userSchoolId = $user?->getEffectiveSchoolId();
        if ($userSchoolId && !$user->isSuperAdmin() && !$user->isYayasan() && $school->id != $userSchoolId) {
            return redirect()->back()->with('error', '⛔ Akses ditolak: Anda hanya dapat menambahkan calon siswa ke unit sekolah Anda sendiri.');
        }

        $code = strtoupper($school->code ?? 'ROBBANI');
        $regNumber = 'SPMB-2026-' . $code . '-' . rand(10000, 99999);

        $cleanPhone = preg_replace('/[^0-9\+]/', '', $request->phone_number);
        $cleanNik = $request->nik ? preg_replace('/[^0-9]/', '', $request->nik) : null;
        $cleanNisn = $request->nisn ? preg_replace('/[^0-9]/', '', $request->nisn) : null;

        $genderFormatted = in_array($request->gender, ['M', 'L', 'Laki-laki']) ? 'Laki-laki' : 'Perempuan';

        $details = [
            'nama_lengkap' => trim($request->full_name),
            'nama_ayah' => trim($request->parent_name),
            'no_hp_ayah' => $cleanPhone ?: $request->phone_number,
            'sekolah_asal' => $request->previous_school,
            'nik_siswa' => $cleanNik,
            'nisn' => $cleanNisn,
            'jenis_kelamin' => $genderFormatted,
            'alamat' => $request->address ?? 'Alamat Siswa',
            'registration_fee' => (float)$request->registration_fee,
            'is_offline_walkin' => true,
            'created_by_user' => $user?->name ?? 'Admin TU',
            'submitted_at' => now()->toDateTimeString(),
        ];

        $reg = PpdbRegistration::create([
            'school_id' => $school->id,
            'registration_number' => $regNumber,
            'full_name' => trim($request->full_name),
            'parent_name' => trim($request->parent_name),
            'phone_number' => $cleanPhone ?: $request->phone_number,
            'target_level' => $request->target_level ?: $code,
            'previous_school' => $request->previous_school ?? '-',
            'status' => $request->status,
            'registration_fee' => (float)$request->registration_fee,
            'fee_paid' => $request->boolean('fee_paid'),
            'details_json' => $details,
        ]);

        if ($reg->status === 'PASSED') {
            $this->provisionSmartEduStudent($reg);
        }

        try {
            AuditLog::create([
                'user_id' => auth()->id() ?? 1,
                'action' => 'TAMBAH PENDAFTAR SPMB MANUAL (OFFLINE)',
                'model_type' => 'PpdbRegistration',
                'model_id' => $reg->id,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable $e) {}

        return redirect()->back()->with('success', "✓ Pendaftaran offline calon siswa {$reg->full_name} berhasil ditambahkan dengan nomor: {$regNumber}!");
    }

    public function detailPpdb($id)
    {
        $reg = PpdbRegistration::with('school')->findOrFail($id);
        $user = auth()->user();
        $userSchoolId = $user?->getEffectiveSchoolId();
        if ($userSchoolId && !$user->isSuperAdmin() && !$user->isYayasan() && $reg->school_id != $userSchoolId) {
            return response()->json(['error' => 'Akses ditolak.'], 403);
        }

        $details = is_array($reg->details_json) ? $reg->details_json : (json_decode($reg->details_json, true) ?? []);
        $uploadedDocs = $details['uploaded_docs'] ?? [];

        // Check if student is integrated in master data
        $existingStudent = Student::where('nis', '2026' . str_pad($reg->id, 4, '0', STR_PAD_LEFT))
            ->orWhere('nisn', $details['nisn'] ?? '___')
            ->first();

        // Normalize doc paths and generate direct view URLs
        $docKeys = ['akta_kelahiran', 'kartu_keluarga', 'ktp_ortu', 'pas_foto', 'bukti_transfer'];
        $documentUrls = [];
        $normalizedDocs = [];

        foreach ($docKeys as $k) {
            $val = $uploadedDocs[$k] ?? null;
            if ($val) {
                $cleanVal = strtolower(trim($val));
                $normalizedDocs[$k] = $cleanVal;
                $documentUrls[$k] = route('admin.ppdb-admin.document', ['id' => $reg->id, 'type' => $k]);
            } else {
                $normalizedDocs[$k] = null;
                $documentUrls[$k] = null;
            }
        }

        return response()->json([
            'id' => $reg->id,
            'registration_number' => $reg->registration_number,
            'full_name' => $reg->full_name,
            'school_name' => $reg->school?->name ?? $reg->target_level,
            'target_level' => $reg->target_level,
            'parent_name' => $reg->parent_name,
            'phone_number' => $reg->phone_number,
            'previous_school' => $reg->previous_school,
            'status' => $reg->status,
            'registration_fee' => $reg->registration_fee,
            'fee_paid' => (bool)$reg->fee_paid,
            'created_at' => $reg->created_at ? $reg->created_at->translatedFormat('d F Y H:i') : '-',
            'pdf_url' => route('admin.ppdb-admin.download-pdf', $reg->id),
            'details' => $details,
            'uploaded_docs' => $normalizedDocs,
            'document_urls' => $documentUrls,
            'is_integrated' => $existingStudent !== null,
            'student_nis' => $existingStudent?->nis,
        ]);
    }

    public function viewDocument($id, $type)
    {
        $reg = PpdbRegistration::findOrFail($id);
        $user = auth()->user();
        $userSchoolId = $user?->getEffectiveSchoolId();
        if ($userSchoolId && !$user->isSuperAdmin() && !$user->isYayasan() && $reg->school_id != $userSchoolId) {
            abort(403, 'Akses ditolak: Dokumen ini milik unit sekolah lain.');
        }

        $details = is_array($reg->details_json) ? $reg->details_json : (json_decode($reg->details_json, true) ?? []);
        $uploadedDocs = $details['uploaded_docs'] ?? [];
        $rawPath = $uploadedDocs[$type] ?? null;

        if (!$rawPath) {
            abort(404, 'Dokumen ' . $type . ' tidak ditemukan pada data pendaftaran ini.');
        }

        $filename = basename($rawPath);
        $dir = public_path('uploads/spmb');
        $resolvedPath = null;

        // 1. Check exact or lowercase filename in public/uploads/spmb
        if (file_exists($dir . DIRECTORY_SEPARATOR . $filename)) {
            $resolvedPath = $dir . DIRECTORY_SEPARATOR . $filename;
        } elseif (file_exists($dir . DIRECTORY_SEPARATOR . strtolower($filename))) {
            $resolvedPath = $dir . DIRECTORY_SEPARATOR . strtolower($filename);
        } else {
            // 2. Case-insensitive scan
            if (is_dir($dir)) {
                $scanned = scandir($dir);
                foreach ($scanned as $f) {
                    if (strcasecmp($f, $filename) === 0) {
                        $resolvedPath = $dir . DIRECTORY_SEPARATOR . $f;
                        break;
                    }
                }
            }
        }

        // 3. Fallback check inside storage/app/public/uploads/spmb
        if (!$resolvedPath || !file_exists($resolvedPath)) {
            $altDir = storage_path('app/public/uploads/spmb');
            if (file_exists($altDir . DIRECTORY_SEPARATOR . $filename)) {
                $resolvedPath = $altDir . DIRECTORY_SEPARATOR . $filename;
            } elseif (file_exists($altDir . DIRECTORY_SEPARATOR . strtolower($filename))) {
                $resolvedPath = $altDir . DIRECTORY_SEPARATOR . strtolower($filename);
            }
        }

        if (!$resolvedPath || !file_exists($resolvedPath)) {
            abort(404, 'File dokumen fisik (' . $filename . ') tidak ditemukan di folder penyimpanan server.');
        }

        $mimeType = @mime_content_type($resolvedPath) ?: 'application/octet-stream';
        $originalExt = strtolower(pathinfo($resolvedPath, PATHINFO_EXTENSION));
        if ($originalExt === 'pdf') {
            $mimeType = 'application/pdf';
        } elseif (in_array($originalExt, ['jpg', 'jpeg'])) {
            $mimeType = 'image/jpeg';
        } elseif ($originalExt === 'png') {
            $mimeType = 'image/png';
        } elseif ($originalExt === 'webp') {
            $mimeType = 'image/webp';
        }

        return response()->file($resolvedPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($resolvedPath) . '"',
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    public function serveUpload($filename)
    {
        $filename = basename((string) $filename);
        if ($filename === '' || $filename === '.' || $filename === '..') {
            abort(404);
        }

        // Enforce authorization: only authenticated SPMB/Admin staff OR the applicant's authorized session may read uploaded PII documents
        $isAuthorized = false;
        if (auth()->check()) {
            $user = auth()->user();
            $allowedRoles = ['SUPER_ADMIN', 'YAYASAN_CHAIRMAN', 'HEADMASTER', 'ADMIN_WEB_UNIT', 'STAFF_TU', 'HUMAS', 'PANITIA_PPDB'];
            if (in_array($user->role, $allowedRoles, true)) {
                $userSchoolId = $user->getEffectiveSchoolId();
                if (!$userSchoolId || $user->isSuperAdmin() || $user->isYayasan()) {
                    $isAuthorized = true;
                } else {
                    $matchingReg = PpdbRegistration::where('school_id', $userSchoolId)
                        ->where('details_json', 'like', '%' . addcslashes($filename, '%_\\') . '%')
                        ->exists();
                    $isAuthorized = $matchingReg;
                }
            }
        } else {
            $authorizedIds = array_map('intval', (array) session('authorized_spmb_ids', []));
            if (!empty($authorizedIds)) {
                $regs = PpdbRegistration::whereIn('id', $authorizedIds)->get(['id', 'details_json']);
                foreach ($regs as $reg) {
                    $details = is_array($reg->details_json) ? $reg->details_json : (json_decode($reg->details_json, true) ?? []);
                    foreach (($details['uploaded_docs'] ?? []) as $docPath) {
                        if ($docPath && strcasecmp(basename((string) $docPath), $filename) === 0) {
                            $isAuthorized = true;
                            break 2;
                        }
                    }
                }
            }
        }

        if (!$isAuthorized) {
            abort(403, 'Akses ditolak: Dokumen pendaftaran SPMB bersifat rahasia.');
        }

        $dir = public_path('uploads/spmb');
        $resolvedPath = null;

        // 1. Direct or lowercase match
        if (file_exists($dir . DIRECTORY_SEPARATOR . $filename)) {
            $resolvedPath = $dir . DIRECTORY_SEPARATOR . $filename;
        } elseif (file_exists($dir . DIRECTORY_SEPARATOR . strtolower($filename))) {
            $resolvedPath = $dir . DIRECTORY_SEPARATOR . strtolower($filename);
        } else {
            // 2. Case-insensitive scan
            if (is_dir($dir)) {
                $scanned = scandir($dir);
                foreach ($scanned as $f) {
                    if (strcasecmp($f, $filename) === 0) {
                        $resolvedPath = $dir . DIRECTORY_SEPARATOR . $f;
                        break;
                    }
                }
            }
        }

        // 3. Fallback check inside storage/app/public/uploads/spmb
        if (!$resolvedPath || !file_exists($resolvedPath)) {
            $altDir = storage_path('app/public/uploads/spmb');
            if (file_exists($altDir . DIRECTORY_SEPARATOR . $filename)) {
                $resolvedPath = $altDir . DIRECTORY_SEPARATOR . $filename;
            } elseif (file_exists($altDir . DIRECTORY_SEPARATOR . strtolower($filename))) {
                $resolvedPath = $altDir . DIRECTORY_SEPARATOR . strtolower($filename);
            }
        }

        if (!$resolvedPath || !file_exists($resolvedPath)) {
            abort(404, 'Berkas pendaftaran SPMB (' . $filename . ') tidak ditemukan di server.');
        }

        $mimeType = @mime_content_type($resolvedPath) ?: 'application/octet-stream';
        $originalExt = strtolower(pathinfo($resolvedPath, PATHINFO_EXTENSION));
        if ($originalExt === 'pdf') {
            $mimeType = 'application/pdf';
        } elseif (in_array($originalExt, ['jpg', 'jpeg'])) {
            $mimeType = 'image/jpeg';
        } elseif ($originalExt === 'png') {
            $mimeType = 'image/png';
        } elseif ($originalExt === 'webp') {
            $mimeType = 'image/webp';
        }

        return response()->file($resolvedPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($resolvedPath) . '"',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }

    public function updatePpdbAdmin(Request $request, $id)
    {
        $reg = PpdbRegistration::findOrFail($id);
        $user = auth()->user();
        $userSchoolId = $user?->getEffectiveSchoolId();
        if ($userSchoolId && !$user->isSuperAdmin() && !$user->isYayasan() && $reg->school_id != $userSchoolId) {
            return redirect()->back()->with('error', '⛔ Akses ditolak: Calon siswa ini bukan dari unit sekolah Anda.');
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'parent_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:50',
            'previous_school' => 'nullable|string|max:255',
            'registration_fee' => 'required|numeric|min:0',
            'fee_paid' => 'nullable',
            'status' => 'required|in:PENDING,DOCUMENT_VERIFIED,PASSED,REJECTED',
            'nisn' => 'nullable|string|max:30',
            'nik' => 'nullable|string|max:30',
            'gender' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $oldStatus = $reg->status;
        $newStatus = $request->status;

        $details = is_array($reg->details_json) ? $reg->details_json : (json_decode($reg->details_json, true) ?? []);
        $details['nama_lengkap'] = trim($request->full_name);
        $details['nama_ayah'] = trim($request->parent_name);
        $details['no_hp_ayah'] = trim($request->phone_number);
        $details['sekolah_asal'] = $request->previous_school;
        if ($request->filled('nisn')) {
            $details['nisn'] = preg_replace('/[^0-9]/', '', $request->nisn);
        }
        if ($request->filled('nik')) {
            $details['nik_siswa'] = preg_replace('/[^0-9]/', '', $request->nik);
        }
        if ($request->filled('gender')) {
            $details['jenis_kelamin'] = in_array($request->gender, ['M', 'L', 'Laki-laki']) ? 'Laki-laki' : 'Perempuan';
        }
        if ($request->filled('address')) {
            $details['alamat'] = $request->address;
        }

        $reg->update([
            'full_name' => trim($request->full_name),
            'parent_name' => trim($request->parent_name),
            'phone_number' => trim($request->phone_number),
            'previous_school' => $request->previous_school ?? $reg->previous_school,
            'registration_fee' => (float)$request->registration_fee,
            'fee_paid' => $request->boolean('fee_paid'),
            'status' => $newStatus,
            'details_json' => $details,
        ]);

        // If status changed to PASSED, auto-provision
        if ($newStatus === 'PASSED' && $oldStatus !== 'PASSED') {
            try {
                $this->provisionSmartEduStudent($reg);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Gagal auto-provision siswa SmartEdu PPDB #{$reg->id}: " . $e->getMessage());
            }
        }

        try {
            AuditLog::create([
                'user_id' => auth()->id() ?? 1,
                'action' => "UPDATE DATA PPDB ID #{$reg->id} (STATUS: {$newStatus})",
                'model_type' => 'PpdbRegistration',
                'model_id' => $reg->id,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable $e) {}

        return redirect()->back()->with('success', "✓ Data calon siswa {$reg->full_name} berhasil diperbarui!");
    }

    public function updatePpdbStatus(Request $request, $id)
    {
        $reg = PpdbRegistration::findOrFail($id);
        $user = auth()->user();
        $schoolId = $user?->getEffectiveSchoolId();
        if ($schoolId && $reg->school_id && $reg->school_id != $schoolId && !$user?->canManageUnit($reg->school_id)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak: Calon siswa ini bukan dari unit sekolah Anda.'
                ], 403);
            }
            return redirect()->back()->with('error', 'Akses ditolak: Calon siswa ini bukan dari unit sekolah Anda.');
        }

        $newStatus = in_array($request->status, ['PENDING', 'DOCUMENT_VERIFIED', 'PASSED', 'REJECTED'])
            ? $request->status
            : 'PASSED';

        $oldStatus = $reg->status;
        $updates = ['status' => $newStatus];
        if ($request->has('fee_paid')) {
            $updates['fee_paid'] = $request->boolean('fee_paid');
        }

        $reg->update($updates);

        if ($newStatus === 'PASSED' && $oldStatus !== 'PASSED') {
            try {
                $this->provisionSmartEduStudent($reg);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Gagal auto-provision siswa SmartEdu PPDB #{$reg->id}: " . $e->getMessage());
            }
        }

        try {
            AuditLog::create([
                'user_id' => auth()->id() ?? 1,
                'action' => 'PPDB SET STATUS (' . $newStatus . ')',
                'model_type' => 'PpdbRegistration',
                'model_id' => $reg->id,
                'ip_address' => request()->ip(),
            ]);
        } catch(\Throwable $e) {}

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "✓ Status pendaftaran {$reg->full_name} berhasil diubah menjadi {$newStatus}!",
                'status' => $newStatus,
                'fee_paid' => $reg->fee_paid,
            ]);
        }

        return redirect()->back()->with('success', '✓ Status Kelulusan Pendaftar PPDB berhasil diperbarui!');
    }

    public function destroyPpdb($id)
    {
        $reg = PpdbRegistration::findOrFail($id);
        $user = auth()->user();
        $userSchoolId = $user?->getEffectiveSchoolId();
        if ($userSchoolId && !$user->isSuperAdmin() && !$user->isYayasan() && $reg->school_id != $userSchoolId) {
            return redirect()->back()->with('error', '⛔ Akses ditolak: Anda tidak berwenang menghapus pendaftar unit lain.');
        }

        $studentName = $reg->full_name;
        $regNumber = $reg->registration_number;
        $reg->delete();

        try {
            AuditLog::create([
                'user_id' => auth()->id() ?? 1,
                'action' => "HAPUS PENDAFTAR PPDB ({$regNumber} - {$studentName})",
                'model_type' => 'PpdbRegistration',
                'model_id' => $id,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable $e) {}

        return redirect()->back()->with('success', "✓ Data pendaftaran {$studentName} ({$regNumber}) berhasil dihapus.");
    }

    public function exportPpdb(Request $request)
    {
        $user = auth()->user();
        $schoolId = $user?->getEffectiveSchoolId();
        $isGlobalAdmin = $user && ($user->isSuperAdmin() || $user->isYayasan() || $user->isHumas());

        $query = PpdbRegistration::with('school');

        if ($schoolId && !$isGlobalAdmin) {
            $query->where('school_id', $schoolId);
        } elseif ($request->filled('school_id') && $request->school_id !== 'all') {
            $query->where('school_id', $request->school_id);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $records = $query->latest()->get();

        $filename = 'SPMB_Robbani_' . date('Ymd_His') . '.csv';

        $callback = function () use ($records) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM for Microsoft Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, [
                'No. Registrasi',
                'Nama Calon Siswa',
                'Unit Sekolah',
                'Nama Orang Tua',
                'No. WhatsApp',
                'Sekolah Asal',
                'Biaya Formulir',
                'Status Bayar',
                'Status Kelulusan',
                'Tanggal Pendaftaran'
            ]);

            foreach ($records as $r) {
                fputcsv($file, [
                    $r->registration_number,
                    $r->full_name,
                    $r->school?->name ?? $r->target_level,
                    $r->parent_name,
                    $r->phone_number,
                    $r->previous_school,
                    $r->registration_fee,
                    $r->fee_paid ? 'LUNAS' : 'BELUM LUNAS',
                    $r->status,
                    $r->created_at ? $r->created_at->format('Y-m-d H:i') : '-',
                ]);
            }
            fclose($file);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Auto provision Student, Guardian, Classroom, and SPP bill in SmartEdu
     */
    protected function provisionSmartEduStudent(PpdbRegistration $reg)
    {
        $targetSchoolId = $reg->school_id ?? School::first()?->id ?? 1;
        $classroomId = Classroom::where('school_id', $targetSchoolId)->first()?->id;

        $details = is_array($reg->details_json) ? $reg->details_json : (json_decode($reg->details_json, true) ?? []);

        $guardian = null;
        if ($reg->parent_name) {
            try {
                $guardian = Guardian::firstOrCreate(
                    ['phone' => $reg->phone_number],
                    [
                        'full_name' => $reg->parent_name,
                        'relationship' => 'FATHER',
                        'occupation' => $details['pekerjaan_ayah'] ?? 'Wali Calon Siswa',
                    ]
                );
            } catch (\Throwable $e) {}
        }

        $nisn = !empty($details['nisn']) ? $details['nisn'] : ('006' . str_pad($reg->id, 7, '0', STR_PAD_LEFT));
        $rawGender = $details['jenis_kelamin'] ?? '';
        $gender = (str_starts_with(strtolower(trim((string)$rawGender)), 'p') || strtoupper(trim((string)$rawGender)) === 'F') ? 'F' : 'M';
        $pob = $details['tempat_lahir'] ?? null;
        $dob = !empty($details['tanggal_lahir']) ? $details['tanggal_lahir'] : null;
        if (!empty($dob)) {
            try {
                $dob = \Carbon\Carbon::parse($dob)->format('Y-m-d');
            } catch (\Throwable $e) {
                $dob = null;
            }
        }
        $nickname = $details['nama_panggilan'] ?? null;

        $student = Student::where('full_name', $reg->full_name)
            ->where('school_id', $targetSchoolId)
            ->first();

        if (!$student) {
            $candidateNis = '2026' . str_pad($reg->id, 4, '0', STR_PAD_LEFT);
            while (Student::where('nis', $candidateNis)->exists()) {
                $candidateNis = (string)((int)$candidateNis + 1);
            }

            $student = Student::create([
                'nis' => $candidateNis,
                'school_id' => $targetSchoolId,
                'classroom_id' => $classroomId,
                'guardian_id' => $guardian?->id,
                'nisn' => $nisn,
                'full_name' => $reg->full_name,
                'nickname' => $nickname,
                'gender' => $gender,
                'pob' => $pob,
                'dob' => $dob,
                'rfid_tag' => null,
                'savings_balance' => 0,
                'canteen_balance' => 0,
                'status' => 'ACTIVE',
            ]);
        }

        // Auto create initial SPP bill in Finance Module if academic year exists
        try {
            $academicYear = AcademicYear::where('is_active', true)->first() ?? AcademicYear::first();
            if ($academicYear && $student) {
                SppBill::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'month_period' => date('F Y'),
                    ],
                    [
                        'school_id' => $targetSchoolId,
                        'academic_year_id' => $academicYear->id,
                        'amount' => 350000,
                        'discount_amount' => 0,
                        'paid_amount' => 0,
                        'status' => 'UNPAID',
                        'due_date' => now()->endOfMonth()->toDateString(),
                    ]
                );
            }
        } catch (\Throwable $e) {}
    }

    public function downloadSpmbPdf($id)
    {
        $registration = PpdbRegistration::findOrFail($id);
        $schoolId = auth()->user()?->getEffectiveSchoolId();
        if ($schoolId && $registration->school_id && $registration->school_id != $schoolId) {
            abort(403, 'Akses ditolak: Pendaftaran ini milik unit sekolah lain.');
        }

        $settings = app(\App\Http\Controllers\SchoolWebsiteController::class)->getSettings();
        return view('school.spmb_pdf', compact('registration', 'settings'));
    }

    public function storeQuestion(Request $request)
    {
        $request->validate([
            'cbt_exam_id' => 'required|exists:cbt_exams,id',
            'question_text' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'nullable|string',
            'option_d' => 'nullable|string',
            'option_e' => 'nullable|string',
            'correct_answer' => 'required|string|in:A,B,C,D,E',
            'score_weight' => 'nullable|numeric|min:0',
        ]);

        $exam = CbtExam::findOrFail($request->cbt_exam_id);
        $schoolId = auth()->user()?->getEffectiveSchoolId();
        if ($schoolId && $exam->school_id != $schoolId) {
            return redirect()->back()->with('error', 'Akses ditolak: Ujian ini bukan dari unit sekolah Anda.');
        }

        $question = CbtQuestion::create([
            'cbt_exam_id' => $exam->id,
            'question_text' => $request->question_text,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'option_e' => $request->option_e,
            'correct_answer' => strtoupper($request->correct_answer),
            'score_weight' => $request->score_weight ?? 1.00,
        ]);

        // Sync total questions count with actual database count
        $exam->update([
            'total_questions' => $exam->questions()->count()
        ]);

        try {
            AuditLog::create([
                'user_id' => auth()->id() ?? 1,
                'action' => 'INPUT SOAL CBT',
                'model_type' => 'CbtQuestion',
                'model_id' => $question->id,
                'ip_address' => request()->ip(),
            ]);
        } catch(\Throwable $e) {}

        return redirect()->back()->with('success', "✓ Butir soal baru berhasil disimpan ke Bank Soal paket: {$exam->title}!");
    }
}
