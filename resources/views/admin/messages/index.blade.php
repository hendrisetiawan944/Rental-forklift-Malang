@extends('layouts.admin')

@section('title', 'Pesan Masuk (Hubungi Kami)')

@section('breadcrumb')
    <span class="font-medium text-slate-400">Admin</span>
    <span class="mx-1.5 text-slate-300">/</span>
    <span class="font-bold text-[#F1F5F9]">Pesan Masuk</span>
@endsection

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Pesan Masuk Pengunjung</h1>
            <p class="text-sm text-slate-400 mt-0.5">Daftar pertanyaan dari formulir "Hubungi Kami" yang tersimpan di database MySQL.</p>
        </div>
        <span class="px-3.5 py-1.5 rounded-full bg-amber-100 text-amber-900 text-xs font-bold self-start">
            {{ $unreadCount }} pesan belum dibaca
        </span>
    </div>

    <div class="space-y-3">
        @forelse($messages as $msg)
            <div class="bg-[#1E293B] rounded-2xl border {{ $msg->is_read ? 'border-slate-700' : 'border-amber-300 ring-1 ring-amber-100' }} p-5 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex items-center flex-wrap gap-2">
                            <h3 class="text-base font-extrabold text-white">{{ $msg->full_name }}</h3>
                            @if(! $msg->is_read)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-500 text-white">Baru</span>
                            @endif
                            <span class="text-xs text-slate-400">&bull; WA: <strong class="text-slate-200">{{ $msg->whatsapp }}</strong></span>
                            <span class="text-xs text-slate-400">&bull; {{ $msg->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        @if($msg->subject)
                            <p class="text-xs font-semibold text-amber-400">Topik: {{ $msg->subject }}</p>
                        @endif
                        <p class="text-sm text-slate-200 leading-relaxed">{{ $msg->message }}</p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @php $waDigits = preg_replace('/[^0-9]/', '', $msg->whatsapp); $waDigits = str_starts_with($waDigits, '0') ? '62' . substr($waDigits, 1) : $waDigits; @endphp
                        <a href="https://wa.me/{{ $waDigits }}" target="_blank"
                           class="px-3 py-1.5 rounded-lg bg-emerald-600 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold">
                            Balas WA
                        </a>
                        @if(! $msg->is_read)
                            <form method="POST" action="{{ route('admin.messages.read', $msg) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-950 text-amber-400 hover:bg-amber-100 text-xs font-semibold cursor-pointer">
                                    Tandai Dibaca
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Hapus pesan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-xs font-semibold cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-[#1E293B] rounded-2xl border border-dashed border-slate-600/90 py-12 px-6 text-center shadow-xs">
                <div class="w-11 h-11 mx-auto rounded-full bg-slate-700 text-slate-400 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-sm font-bold text-[#F1F5F9]">Belum Ada Pesan Masuk</p>
                <p class="text-xs text-slate-400 mt-1">Pertanyaan pengunjung dari formulir Hubungi Kami akan tampil di sini.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $messages->links() }}
    </div>
@endsection
