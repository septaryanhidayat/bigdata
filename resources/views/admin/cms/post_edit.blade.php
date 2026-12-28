@extends('admin.layout')

@section('title', ($isNew ? 'Tambah Berita / Artikel Baru' : 'Edit Berita / Artikel') . ' — CMS Robbani')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<link rel="stylesheet" href="{{ asset('vendor/suneditor/suneditor.min.css') }}">
<script src="{{ asset('vendor/suneditor/suneditor.min.js') }}"></script>

<style>
    .sun-editor {
        border-radius: 0 0 1rem 1rem !important;
        border: 1px solid #cbd5e1 !important;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
    }
    .sun-editor .se-toolbar {
        background-color: #f8fafc !important;
        outline: 1px solid #e2e8f0 !important;
        padding: 6px !important;
    }
    .sun-editor .se-wrapper .se-wrapper-inner {
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
        font-size: 15px !important;
        line-height: 1.8 !important;
        padding: 20px 24px !important;
        color: #1e293b !important;
    }
    .sun-editor-editable blockquote {
        border-left: 4px solid #059669 !important;
        background: #ecfdf5 !important;
        padding: 12px 18px !important;
        margin: 14px 0 !important;
        border-radius: 0 12px 12px 0 !important;
        color: #064e3b !important;
        font-style: italic !important;
    }
    .sun-editor-editable video,
    .sun-editor-editable audio {
        max-width: 100%;
        border-radius: 10px;
        margin: 12px auto;
        display: block;
    }
    .sun-editor-editable audio {
        width: 100%;
    }
    .sun-editor-editable .robbani-doc-attachment {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 16px;
        background: #f0fdf4;
        border: 1px solid #86efac;
        border-radius: 12px;
        color: #065f46;
        font-weight: 700;
        text-decoration: none;
        margin: 8px 0;
    }
</style>

<div class="max-w-6xl mx-auto space-y-6">

    <!-- Header Navigation & Title -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                <a href="{{ route('admin.cms.content', ['tab' => 'news']) }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition-colors inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    <span>Kembali ke Daftar Berita &amp; Artikel</span>
                </a>
                <span class="text-slate-300">•</span>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold text-[11px] uppercase tracking-wider">
                    {{ $isNew ? 'Buat Konten Baru' : 'Edit Konten' }}
                </span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                {{ $isNew ? 'Tulis Berita / Artikel Baru' : 'Edit Konten: ' . \Illuminate\Support\Str::limit($post['title'] ?? '', 55) }}
            </h1>
            <p class="text-xs text-slate-500 font-medium mt-1">
                Atur tata letak teks, kutipan, tabel, serta sisipkan media foto, video, audio, dan lampiran dokumen langsung ke dalam konten.
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.cms.content', ['tab' => 'news']) }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                Batal
            </a>
            <button type="button" onclick="submitPostForm()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition-colors inline-flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan {{ $isNew ? 'Post Baru' : 'Perubahan' }}</span>
            </button>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            <div class="font-bold flex items-center gap-1.5">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>Gagal menyimpan konten:</span>
            </div>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Editor Form -->
    <form id="postEditorForm" action="{{ route('admin.cms.post.save') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <input type="hidden" name="is_new" value="{{ $isNew ? '1' : '0' }}">
        <input type="hidden" name="index" value="{{ $index }}">
        <input type="hidden" name="original_slug" value="{{ $post['slug'] ?? '' }}">
        <input type="hidden" name="original_title" value="{{ $post['title'] ?? '' }}">
        <input type="hidden" name="existing_image" value="{{ $post['image'] ?? '/images/mockup_desktop_1.png' }}">
        <input type="hidden" name="content" id="hiddenContentInput">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left Column: Title & Rich Content Editor (8 Cols) -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Judul Utama -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-2.5">
                    <label class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                        Judul Berita / Artikel <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" id="postTitleInput" value="{{ old('title', $post['title'] ?? '') }}" required placeholder="Ketik judul berita atau artikel di sini..." class="w-full text-base sm:text-lg font-extrabold px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-emerald-600 text-slate-900 placeholder:text-slate-400">
                    <span class="text-[11px] text-slate-400 font-medium block">Alamat URL (slug) akan dibuat otomatis dari judul di atas.</span>
                </div>

                <!-- Rich Text & Media Editor Container -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                            Isi Konten Berita / Artikel <span class="text-rose-500">*</span>
                        </label>
                        <span class="text-[11px] bg-emerald-50 text-emerald-700 font-bold px-2.5 py-1 rounded-lg border border-emerald-200 inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-pen-nib text-[10px]"></i>
                            <span>Editor Konten Lengkap SmartEdu</span>
                        </span>
                    </div>

                    <!-- Quick Media & Insert Action Bar -->
                    <div class="flex flex-wrap items-center gap-2 p-2.5 bg-slate-50 border border-slate-200 rounded-t-2xl border-b-0">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider px-1.5">Sisipkan Cepat:</span>
                        <button type="button" onclick="openEditorMedia('image')" class="px-3 py-1.5 rounded-lg bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 text-xs font-bold inline-flex items-center gap-1.5 transition-colors cursor-pointer">
                            <i class="fa-solid fa-image text-emerald-600"></i>
                            <span>Foto / Gambar</span>
                        </button>
                        <button type="button" onclick="openEditorMedia('video')" class="px-3 py-1.5 rounded-lg bg-white hover:bg-rose-50 text-slate-700 hover:text-rose-700 border border-slate-200 text-xs font-bold inline-flex items-center gap-1.5 transition-colors cursor-pointer">
                            <i class="fa-solid fa-video text-rose-600"></i>
                            <span>Video / YouTube</span>
                        </button>
                        <button type="button" onclick="openEditorMedia('audio')" class="px-3 py-1.5 rounded-lg bg-white hover:bg-sky-50 text-slate-700 hover:text-sky-700 border border-slate-200 text-xs font-bold inline-flex items-center gap-1.5 transition-colors cursor-pointer">
                            <i class="fa-solid fa-headphones text-sky-600"></i>
                            <span>Audio (MP3/WAV)</span>
                        </button>
                        <button type="button" onclick="document.getElementById('docAttachmentInput').click()" class="px-3 py-1.5 rounded-lg bg-white hover:bg-amber-50 text-slate-700 hover:text-amber-700 border border-slate-200 text-xs font-bold inline-flex items-center gap-1.5 transition-colors cursor-pointer">
                            <i class="fa-solid fa-paperclip text-amber-600"></i>
                            <span>Lampiran PDF / File</span>
                        </button>
                        <button type="button" onclick="insertQuoteTemplate()" class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold inline-flex items-center gap-1.5 transition-colors cursor-pointer">
                            <i class="fa-solid fa-quote-left text-slate-500"></i>
                            <span>Kutipan</span>
                        </button>
                        <input type="file" id="docAttachmentInput" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip" class="hidden" onchange="uploadAttachmentDoc(this)">
                    </div>

                    <div id="mediaUploadStatus" class="hidden px-3.5 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        <span id="mediaUploadStatusText">Mengunggah media...</span>
                    </div>

                    <!-- Rich Textarea Target for SunEditor -->
                    <textarea id="sunEditorTarget" class="w-full min-h-[460px]">{!! old('content', $post['content'] ?? '') !!}</textarea>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] text-slate-500 pt-1">
                        <div>• Mendukung perataan paragraf (Rata Kiri, Tengah, Kanan, Penuh/Justify), indentasi, spasi baris, kutipan, tabel, &amp; garis pemisah.</div>
                        <div>• Mendukung unggah foto, video (MP4/WebM/YouTube), audio (MP3/WAV/M4A), serta tautan lampiran dokumen langsung ke server.</div>
                    </div>
                </div>

                <!-- Excerpt / Ringkasan -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-2.5">
                    <label class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider">Ringkasan / Cuplikan Konten</label>
                    <textarea name="excerpt" rows="3" placeholder="Ketik ringkasan singkat artikel (opsional; jika kosong akan diambil otomatis dari paragraf pembuka)..." class="w-full text-xs font-medium px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-emerald-600 text-slate-800">{{ old('excerpt', $post['excerpt'] ?? '') }}</textarea>
                </div>
            </div>

            <!-- Right Column: Publishing Settings & Featured Image (4 Cols) -->
            <div class="lg:col-span-4 space-y-6">

                <!-- Publishing Options Card -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <i class="fa-solid fa-sliders text-emerald-700"></i>
                        <span>Pengaturan Publikasi</span>
                    </h3>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Kategori / Jenis Konten</label>
                        <select name="category" class="w-full text-xs font-bold px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-emerald-600 bg-white">
                            @php
                                $currentCategory = old('category', $post['category'] ?? '');
                                $categories = [
                                    'Berita SDIT', 'Artikel SDIT', 'Prestasi SDIT',
                                    'Berita SMPIT', 'Artikel SMPIT', 'Prestasi SMPIT',
                                    'Berita SMAIT', 'Artikel SMAIT', 'Prestasi SMAIT',
                                    'Berita TKIT', 'Artikel TKIT', 'Pentas Seni TKIT',
                                    'Berita Yayasan', 'Artikel Edukasi', 'Kajian & Opini', 'Pengumuman Resmi'
                                ];
                            @endphp
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ $currentCategory === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <span class="text-[10px] text-slate-400 mt-1 block">Kategori berlabel "Artikel / Edukasi / Opini" masuk ke rubrik Artikel, lainnya masuk ke rubrik Berita.</span>
                    </div>

                    @if(!$userUnit)
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Target Unit Sekolah</label>
                        <select name="unit" class="w-full text-xs font-bold px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-emerald-600 bg-white">
                            @php $currentUnit = old('unit', $post['unit'] ?? 'yayasan'); @endphp
                            <option value="yayasan" {{ $currentUnit === 'yayasan' ? 'selected' : '' }}>Yayasan (Umum)</option>
                            <option value="sdit" {{ $currentUnit === 'sdit' ? 'selected' : '' }}>SDIT Robbani</option>
                            <option value="smpit" {{ $currentUnit === 'smpit' ? 'selected' : '' }}>SMPIT Robbani</option>
                            <option value="smait" {{ $currentUnit === 'smait' ? 'selected' : '' }}>SMAIT Robbani</option>
                            <option value="tkit" {{ $currentUnit === 'tkit' ? 'selected' : '' }}>KB/TKIT Robbani</option>
                        </select>
                    </div>
                    @endif

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Penulis / Author</label>
                        <input type="text" name="author" value="{{ old('author', $post['author'] ?? 'Humas Robbani') }}" class="w-full text-xs font-semibold px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-emerald-600">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Tanggal Rilis / Tampil</label>
                        <input type="text" name="date" value="{{ old('date', $post['date'] ?? date('d F Y')) }}" class="w-full text-xs font-semibold px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" placeholder="Misal: 28 Desember 2026">
                    </div>
                </div>

                <!-- Featured Image Card -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <i class="fa-solid fa-photo-film text-emerald-700"></i>
                        <span>Gambar Utama (Sampul)</span>
                    </h3>

                    <div class="aspect-video rounded-xl overflow-hidden border border-slate-200 bg-slate-100 relative flex items-center justify-center">
                        <img id="imagePreview" src="{{ asset(!empty($post['image']) ? $post['image'] : '/images/mockup_desktop_1.png') }}" alt="Preview" class="w-full h-full object-cover" onerror="this.src='/images/logo-robbani-official.png'">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Pilih File Foto Utama</label>
                        <input type="file" name="image_file" accept="image/*" onchange="previewSelectedImage(this)" class="w-full text-xs text-slate-600 border border-slate-300 rounded-xl p-2 bg-slate-50">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">atau Tempelkan URL Gambar</label>
                        <input type="text" name="image_url" value="{{ old('image_url', $post['image'] ?? '') }}" placeholder="https://..." class="w-full text-xs font-medium px-3 py-2 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-emerald-600">
                    </div>
                </div>

                <!-- Action Card -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-3">
                    <button type="button" onclick="submitPostForm()" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition-colors flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-check-double"></i>
                        <span>Simpan &amp; Terbitkan Konten</span>
                    </button>
                    <a href="{{ route('admin.cms.content', ['tab' => 'news']) }}" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center text-center transition-colors">
                        Kembali Tanpa Menyimpan
                    </a>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
    var sunEditorInstance = null;
    var cmsMediaUploadUrl = @json(route('admin.cms.media.upload'));
    var csrfToken = @json(csrf_token());

    document.addEventListener('DOMContentLoaded', function() {
        sunEditorInstance = SUNEDITOR.create(document.getElementById('sunEditorTarget'), {
            width: '100%',
            minHeight: '460px',
            height: 'auto',
            placeholder: 'Tuliskan berita atau artikel lengkap di sini... Anda dapat mengatur perataan teks, menambahkan kutipan, tabel, foto, video, dan audio.',
            addTagsWhitelist: 'audio|video|source|iframe|figure|figcaption|a|div',
            attributesWhitelist: {
                all: 'style|class|align|data-.*',
                video: 'src|controls|width|height|poster|preload|playsinline',
                audio: 'src|controls|preload',
                source: 'src|type',
                iframe: 'src|width|height|frameborder|allow|allowfullscreen',
                a: 'href|target|rel|download|class'
            },
            font: [
                'Plus Jakarta Sans',
                'Inter',
                'Lora',
                'Montserrat',
                'Arial',
                'Georgia',
                'Tahoma',
                'Verdana'
            ],
            fontSize: [12, 14, 15, 16, 18, 20, 24, 28, 36],
            formats: ['p', 'blockquote', 'h1', 'h2', 'h3', 'h4', 'pre'],
            imageUploadUrl: cmsMediaUploadUrl,
            imageUploadHeader: { 'X-CSRF-TOKEN': csrfToken },
            imageUploadSizeLimit: 12 * 1024 * 1024,
            imageMultipleFile: true,
            videoUploadUrl: cmsMediaUploadUrl,
            videoUploadHeader: { 'X-CSRF-TOKEN': csrfToken },
            videoUploadSizeLimit: 55 * 1024 * 1024,
            videoFileInput: true,
            videoUrlInput: true,
            audioUploadUrl: cmsMediaUploadUrl,
            audioUploadHeader: { 'X-CSRF-TOKEN': csrfToken },
            audioUploadSizeLimit: 25 * 1024 * 1024,
            audioFileInput: true,
            audioUrlInput: true,
            buttonList: [
                ['undo', 'redo'],
                ['font', 'fontSize', 'formatBlock'],
                ['bold', 'underline', 'italic', 'strike', 'subscript', 'superscript', 'removeFormat'],
                ['fontColor', 'hiliteColor'],
                ['align', 'lineHeight', 'outdent', 'indent'],
                ['list', 'blockquote', 'horizontalRule'],
                ['table', 'link'],
                ['image', 'video', 'audio'],
                ['fullScreen', 'showBlocks', 'codeView', 'preview', 'print']
            ]
        });

        var form = document.getElementById('postEditorForm');
        form.addEventListener('submit', function(e) {
            syncEditorContent();
            var contentVal = document.getElementById('hiddenContentInput').value.trim();
            if (!contentVal || contentVal === '<p><br></p>' || contentVal === '<p></p>') {
                e.preventDefault();
                if (window.Swal) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Isi Konten Masih Kosong',
                        text: 'Silakan tulis isi berita atau artikel terlebih dahulu sebelum menyimpan.'
                    });
                } else {
                    alert('Silakan tulis isi berita atau artikel terlebih dahulu.');
                }
            }
        });
    });

    function syncEditorContent() {
        if (sunEditorInstance) {
            sunEditorInstance.save();
            var html = sunEditorInstance.getContents(false);
            if (html === '<p><br></p>' || html === '<p></p>') html = '';
            document.getElementById('hiddenContentInput').value = html;
        }
    }

    function submitPostForm() {
        syncEditorContent();
        document.getElementById('postEditorForm').requestSubmit();
    }

    function openEditorMedia(pluginName) {
        if (!sunEditorInstance) return;
        try {
            var btn = document.querySelector('.sun-editor button[data-command="' + pluginName + '"]');
            if (btn) {
                btn.click();
            } else if (sunEditorInstance.core && sunEditorInstance.core.plugins[pluginName]) {
                sunEditorInstance.core.plugins[pluginName].open.call(sunEditorInstance.core);
            }
        } catch (err) {
            console.error(err);
        }
    }

    function insertQuoteTemplate() {
        if (!sunEditorInstance) return;
        sunEditorInstance.insertHTML('<blockquote>Tuliskan kutipan penting, ayat Al-Qur\'an, hadits, atau pernyataan narasumber di sini.</blockquote><p><br></p>');
    }

    async function uploadAttachmentDoc(input) {
        if (!input.files || !input.files[0]) return;
        var file = input.files[0];
        var statusEl = document.getElementById('mediaUploadStatus');
        var statusText = document.getElementById('mediaUploadStatusText');
        statusEl.classList.remove('hidden');
        statusText.textContent = 'Mengunggah lampiran "' + file.name + '"...';

        try {
            var formData = new FormData();
            formData.append('file-0', file);
            var resp = await fetch(cmsMediaUploadUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            });
            var data = await resp.json();
            if (!resp.ok || data.errorMessage) {
                throw new Error(data.errorMessage || 'Gagal mengunggah dokumen.');
            }
            if (data.result && data.result[0] && sunEditorInstance) {
                var item = data.result[0];
                var safeName = String(item.name || file.name)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
                var sizeKb = item.size ? ' (' + Math.max(1, Math.round(item.size / 1024)) + ' KB)' : '';
                var html = '<p><a href="' + item.url + '" target="_blank" rel="noopener" class="robbani-doc-attachment">Unduh Dokumen: ' + safeName + sizeKb + '</a></p><p><br></p>';
                sunEditorInstance.insertHTML(html);
            }
        } catch (err) {
            if (window.Swal) {
                Swal.fire({ icon: 'error', title: 'Gagal Mengunggah Lampiran', text: err.message });
            } else {
                alert('Gagal mengunggah lampiran: ' + err.message);
            }
        } finally {
            statusEl.classList.add('hidden');
            input.value = '';
        }
    }

    function previewSelectedImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
