@extends('layouts.public')

@section('title', 'Masuk Akun Pembaca — Rental Forklift Malang')

@section('content')
    <div class="max-w-md mx-auto px-4 py-14">
        <div class="bg-[#1E293B] rounded-2xl border border-slate-700 shadow-sm p-7 sm:p-8">
            <div class="text-center mb-6">
<<<<<<< HEAD
                <span class="inline-flex px-3 py-1 rounded-full bg-amber-950 text-amber-400 text-xs font-bold mb-2">Akun Komunitas</span>
                <h1 class="text-2xl font-extrabold text-white">Masuk ke Akun Anda</h1>
                <p class="text-sm text-slate-400 mt-1">Akses pengalaman membaca &amp; diskusi di Rental Mobil Malang</p>
=======
                <span class="inline-flex px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold mb-2">Akun Komunitas</span>
                <h1 class="text-2xl font-extrabold text-slate-900">Masuk ke Akun Anda</h1>
                <p class="text-sm text-slate-500 mt-1">Akses pengalaman membaca &amp; diskusi di Rental Forklift Malang</p>
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
            </div>

            @if($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-3.5 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('public.login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-200 mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@email.com"
                           class="w-full rounded-xl border border-slate-600 px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none">
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-200 mb-1.5">Kata Sandi</label>
                    <input type="password" id="password" name="password" required
                           placeholder="••••••••"
                           class="w-full rounded-xl border border-slate-600 px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-300 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-600 text-amber-400 focus:ring-amber-500">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center space-y-2 text-sm">
                <p class="text-slate-300">
                    Belum punya akun?
                    <a href="{{ route('public.register') }}" class="font-bold text-amber-400 hover:text-amber-400">Daftar Gratis</a>
                </p>
                <p class="text-xs text-slate-400">
                    Administrator? <a href="{{ route('admin.login') }}" class="font-semibold text-slate-200 hover:text-amber-400 underline">Masuk melalui Login Admin</a>
                </p>
            </div>
        </div>
    </div>
@endsection
