@extends('layouts.admin')

@section('title', 'Pengaturan Akun')

@section('breadcrumb')
    <span class="font-medium text-stone-500">Admin</span>
    <span class="mx-1.5 text-stone-600">/</span>
    <span class="font-bold text-[#1C1917]">Pengaturan Akun</span>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-[#1C1917]">Pengaturan Akun Administrator</h1>
        <p class="text-sm text-stone-500 mt-0.5">Perbarui identitas profil, preferensi panel admin, dan keamanan kata sandi akun Anda.</p>
    </div>

    @if($errors->any())
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Profil & Preferensi -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-stone-200 p-6 shadow-xs">
            <h2 class="text-lg font-extrabold text-[#1C1917] mb-1">Informasi Profil &amp; Preferensi</h2>
            <p class="text-xs text-stone-500 mb-5">Data ini ditampilkan pada topbar admin dan metadata redaksi.</p>

            @php $prefs = $user->preferences ?? []; @endphp
            <form method="POST" action="{{ route('admin.settings.profile') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Peran / Jabatan</label>
                        <input type="text" name="job_title" value="{{ old('job_title', $user->job_title) }}" placeholder="Administrator Utama"
                               class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="0812-3456-7890"
                               class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Bio Singkat</label>
                    <textarea name="bio" rows="3" class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-500 outline-none">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <div class="pt-4 border-t border-stone-100 space-y-3">
                    <h3 class="text-sm font-bold text-[#1C1917]">Preferensi Panel</h3>

                    <label class="flex items-center gap-2.5 text-sm text-stone-700 cursor-pointer">
                        <input type="checkbox" name="email_notifications" value="1" {{ old('email_notifications', $prefs['email_notifications'] ?? true) ? 'checked' : '' }} class="rounded text-amber-600">
                        <span>Aktifkan notifikasi email untuk pesan masuk baru</span>
                    </label>

                    <label class="flex items-center gap-2.5 text-sm text-stone-700 cursor-pointer">
                        <input type="checkbox" name="weekly_digest" value="1" {{ old('weekly_digest', $prefs['weekly_digest'] ?? true) ? 'checked' : '' }} class="rounded text-amber-600">
                        <span>Ringkasan mingguan statistik pengunjung &amp; unit forklift/crane terpopuler</span>
                    </label>

                    <div class="max-w-xs">
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Jumlah baris per halaman tabel</label>
                        <select name="items_per_page" class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm outline-none">
                            @foreach([10, 15, 25, 50] as $num)
                                <option value="{{ $num }}" {{ (int) old('items_per_page', $prefs['items_per_page'] ?? 10) === $num ? 'selected' : '' }}>{{ $num }} item per halaman</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold shadow-xs cursor-pointer">
                        Simpan Profil &amp; Preferensi
                    </button>
                </div>
            </form>
        </div>

        <!-- Ubah Password -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-stone-200 p-6 shadow-xs">
            <h2 class="text-lg font-extrabold text-[#1C1917] mb-1">Keamanan &amp; Ubah Password</h2>
            <p class="text-xs text-stone-500 mb-5">Gunakan kata sandi yang kuat minimal 8 karakter untuk menjaga keamanan panel admin.</p>

            <form method="POST" action="{{ route('admin.settings.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Password Saat Ini</label>
                    <input type="password" name="current_password" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Password Baru</label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-500 outline-none">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-stone-100 text-[#1C1917] text-sm font-semibold cursor-pointer">
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>
@endsection
