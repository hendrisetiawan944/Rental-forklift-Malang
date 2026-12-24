@extends('layouts.public')

@section('title', 'Daftar Akun Pembaca — Rental Forklift Malang')

@section('content')
    <div class="max-w-md mx-auto px-4 py-14">
        <div class="bg-[#1E293B] rounded-2xl border border-slate-700 shadow-sm p-7 sm:p-8">
            <div class="text-center mb-6">
<<<<<<< HEAD
                <span class="inline-flex px-3 py-1 rounded-full bg-amber-950 text-amber-400 text-xs font-bold mb-2">Bergabung Gratis</span>
                <h1 class="text-2xl font-extrabold text-white">Daftar Akun Baru</h1>
                <p class="text-sm text-slate-400 mt-1">Buat akun pembaca Rental Mobil Malang dalam hitungan detik</p>
=======
                <span class="inline-flex px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold mb-2">Bergabung Gratis</span>
                <h1 class="text-2xl font-extrabold text-slate-900">Daftar Akun Baru</h1>
                <p class="text-sm text-slate-500 mt-1">Buat akun pembaca Rental Forklift Malang dalam hitungan detik</p>
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
            </div>

            @if($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-3.5 text-sm text-red-700">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('public.register.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-200 mb-1.5">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           placeholder="Nama lengkap Anda"
                           class="w-full rounded-xl border border-slate-600 px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none">
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-200 mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@email.com"
                           class="w-full rounded-xl border border-slate-600 px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-200 mb-1.5">Nomor WhatsApp (Opsional)</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                           placeholder="0812-3456-7890"
                           class="w-full rounded-xl border border-slate-600 px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none">
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-200 mb-1.5">Kata Sandi</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl border border-slate-600 px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-200 mb-1.5">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           placeholder="Ulangi kata sandi"
                           class="w-full rounded-xl border border-slate-600 px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                    Buat Akun
                </button>
            </form>

            <p class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-300">
                Sudah memiliki akun?
                <a href="{{ route('public.login') }}" class="font-bold text-amber-400 hover:text-amber-400">Masuk di sini</a>
            </p>
        </div>
    </div>
@endsection
