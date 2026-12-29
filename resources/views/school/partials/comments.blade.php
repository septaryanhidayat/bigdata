@php
    $postSlug = $canonicalSlug ?? ($post['slug'] ?? '');
    $isArtikelType = ($postType ?? 'berita') === 'artikel';
    $commentStoreUrl = $isArtikelType
        ? route('school.article.comment.store', $postSlug)
        : route('school.post.comment.store', $postSlug);
    $comments = $comments ?? collect();
    $commentsCount = $commentsCount ?? $comments->count();
@endphp

<section id="komentar" class="bg-white dark:bg-[#111a2e] p-5 sm:p-8 rounded-3xl border border-gray-200/80 dark:border-slate-800 shadow-sm space-y-6" x-data="{ replyToId: null, replyToName: '' }">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-2 border-b border-gray-100 dark:border-slate-800 pb-4 text-center sm:text-left">
        <div>
            <h3 class="text-lg sm:text-xl font-black text-gray-900 dark:text-white flex items-center justify-center sm:justify-start gap-2">
                <i class="fa-regular fa-comments text-[#00843d] dark:text-emerald-400"></i>
                <span>Diskusi &amp; Komentar ({{ $commentsCount }})</span>
            </h3>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">Sampaikan tanggapan, pertanyaan, atau apresiasi dengan bahasa yang santun.</p>
        </div>
    </div>

    @if(session('comment_success'))
    <div class="p-3.5 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-xs font-bold flex items-center justify-center sm:justify-start gap-2">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('comment_success') }}</span>
    </div>
    @endif

    @if(session('comment_error'))
    <div class="p-3.5 rounded-2xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-300 text-xs font-bold flex items-center justify-center sm:justify-start gap-2">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span>{{ session('comment_error') }}</span>
    </div>
    @endif

    {{-- Form Tulis Komentar --}}
    <form action="{{ $commentStoreUrl }}"method="POST" class="bg-gray-50 dark:bg-slate-900/80 p-4 sm:p-5 rounded-2xl border border-gray-200/80 dark:border-slate-800 space-y-4">
        @csrf
        <input type="hidden" name="parent_id" :value="replyToId || ''">
        {{-- Honeypot anti-bot --}}
        <div class="hidden" aria-hidden="true">
            <input type="text" name="website_hp"tabindex="-1"autocomplete="off">
        </div>

        <template x-if="replyToId">
            <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-xs">
                <span class="font-bold text-[#00843d] dark:text-emerald-300">
                    Membalas komentar: <strong x-text="replyToName"></strong>
                </span>
                <button type="button" @click="replyToId = null; replyToName = ''" class="text-rose-600 font-bold hover:underline cursor-pointer">Batal</button>
            </div>
        </template>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-left">
            <div>
                <label class="block text-[11px] font-bold text-gray-700 dark:text-slate-300 mb-1">Nama Lengkap *</label>
                <input type="text" name="author_name" value="{{ old('author_name') }}"required maxlength="80" placeholder="Nama Anda"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-gray-300 dark:border-slate-700 text-xs font-semibold text-gray-900 dark:text-white focus:outline-none focus:border-[#00843d]">
                @error('author_name')
                    <span class="text-[10px] text-rose-600 font-semibold mt-0.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-700 dark:text-slate-300 mb-1">Peran</label>
                <select name="author_role" class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-gray-300 dark:border-slate-700 text-xs font-semibold text-gray-900 dark:text-white focus:outline-none focus:border-[#00843d]">
                    <option value="Wali Murid">Wali Murid</option>
                    <option value="Murid">Murid</option>
                    <option value="Alumni">Alumni</option>
                    <option value="Pendidik">Pendidik</option>
                    <option value="Masyarakat Umum"selected>Masyarakat Umum</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-700 dark:text-slate-300 mb-1">Email (Opsional, tidak ditampilkan)</label>
                <input type="email" name="author_email" value="{{ old('author_email') }}"maxlength="120" placeholder="nama@email.com"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-gray-300 dark:border-slate-700 text-xs font-semibold text-gray-900 dark:text-white focus:outline-none focus:border-[#00843d]">
            </div>
        </div>

        <div class="text-left">
            <label class="block text-[11px] font-bold text-gray-700 dark:text-slate-300 mb-1">Isi Komentar *</label>
            <textarea name="body"rows="3"required minlength="3"maxlength="1200" placeholder="Tulis tanggapan atau pertanyaan Anda..."
                      class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-gray-300 dark:border-slate-700 text-xs font-medium text-gray-900 dark:text-white focus:outline-none focus:border-[#00843d]">{{ old('body') }}</textarea>
            @error('body')
                <span class="text-[10px] text-rose-600 font-semibold mt-0.5 block">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex justify-center sm:justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-full bg-[#00843d] hover:bg-emerald-800 text-white font-bold text-xs shadow transition inline-flex items-center gap-2 cursor-pointer">
                <i class="fa-regular fa-paper-plane"></i>
                <span>Kirim Komentar</span>
            </button>
        </div>
    </form>

    {{-- Daftar Komentar --}}
    <div class="space-y-4">
        @forelse($comments as $c)
            <div class="p-4 sm:p-5 rounded-2xl bg-gray-50/80 dark:bg-slate-900/70 border border-gray-200/70 dark:border-slate-800 space-y-3">
                <div class="flex flex-col sm:flex-row items-center sm:items-start justify-between gap-2 text-center sm:text-left">
                    <div class="flex flex-col sm:flex-row items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-[#00843d] text-white font-black text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(mb_substr($c->author_name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-1.5">
                                <strong class="text-xs sm:text-sm font-extrabold text-gray-900 dark:text-white">{{ $c->author_name }}</strong>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-950 text-[#00843d] dark:text-emerald-300 text-[10px] font-bold">
                                    {{ $c->author_role ?: 'Pembaca' }}
                                </span>
                            </div>
                            <span class="text-[11px] text-gray-400 block mt-0.5">{{ $c->created_at ? $c->created_at->diffForHumans() : '' }}</span>
                        </div>
                    </div>
                    <button type="button"
                            @click="replyToId = {{ $c->id }}; replyToName = {{ Js::from($c->author_name) }}; document.getElementById('komentar').scrollIntoView({ behavior: 'smooth' })"
                            class="text-[11px] font-bold text-[#00843d] dark:text-emerald-400 hover:underline cursor-pointer">
                        <i class="fa-solid fa-reply mr-1 text-[10px]"></i>Balas
                    </button>
                </div>

                <p class="text-xs sm:text-sm text-gray-700 dark:text-slate-300 leading-relaxed whitespace-pre-line text-center sm:text-left">{{ $c->body }}</p>

                @if($c->replies && $c->replies->count() >0)
                    <div class="pt-2 sm:pl-6 space-y-2.5 border-t sm:border-t-0 sm:border-l-2 border-emerald-200 dark:border-slate-700">
                        @foreach($c->replies as $rep)
                            <div class="p-3.5 rounded-xl {{ $rep->is_admin_reply ? 'bg-emerald-50/80 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/70' : 'bg-white dark:bg-slate-950 border border-gray-200/80 dark:border-slate-800' }} space-y-1.5 text-center sm:text-left">
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-1.5">
                                    <strong class="text-xs font-extrabold text-gray-900 dark:text-white">{{ $rep->author_name }}</strong>
                                    @if($rep->is_admin_reply)
                                        <span class="px-2 py-0.5 rounded-full bg-[#00843d] text-white text-[9px] font-bold uppercase">Admin Resmi</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300 text-[9px] font-bold">{{ $rep->author_role }}</span>
                                    @endif
                                    <span class="text-[10px] text-gray-400">{{ $rep->created_at ? $rep->created_at->diffForHumans() : '' }}</span>
                                </div>
                                <p class="text-xs text-gray-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">{{ $rep->body }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="p-8 rounded-2xl bg-gray-50 dark:bg-slate-900/60 border border-dashed border-gray-200 dark:border-slate-800 text-center space-y-1.5">
                <i class="fa-regular fa-comment-dots text-2xl text-gray-400"></i>
                <p class="text-xs font-bold text-gray-600 dark:text-slate-300">Belum ada komentar pada tulisan ini.</p>
                <p class="text-[11px] text-gray-400">Jadilah pembaca pertama yang memberikan tanggapan.</p>
            </div>
        @endforelse
    </div>
</section>
