@extends('layouts.app')

@section('title', 'Login Admin - PyyRent')

@section('content')
<div class="min-h-[70vh] flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8 py-12">
    <div class="max-w-md w-full bg-white p-8 rounded-3xl shadow-xl shadow-slate-200 border border-slate-100">
        
        <!-- Header Login -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-inner">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Portal Login Admin</h2>
            <p class="text-sm text-slate-500 mt-1">Masuk untuk mengelola data mobil & transaksi penyewaan</p>
        </div>

        <!-- Credentials Info Box -->
        <div class="mb-6 p-4 bg-slate-50 rounded-2xl border border-slate-200/60 text-xs text-slate-600">
            <div class="font-bold text-slate-800 mb-1 flex items-center gap-1.5">
                <i class="bi bi-info-circle-fill text-blue-500"></i> Akun Login Default:
            </div>
            <div><strong>Email:</strong> admin@pyyrent.com</div>
            <div><strong>Password:</strong> admin123</div>
        </div>

        <!-- Form Login -->
        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email" name="email" id="email" required autofocus
                        class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        placeholder="admin@pyyrent.com" value="{{ old('email') }}">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="bi bi-key"></i>
                    </span>
                    <input type="password" name="password" id="password" required
                        class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        placeholder="••••••••">
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span>Ingat Saya</span>
                </label>
            </div>

            <button type="submit"
                class="w-full py-3.5 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-500/25 transition focus:outline-none focus:ring-2 focus:ring-blue-500 flex items-center justify-center gap-2">
                <i class="bi bi-box-arrow-in-right text-base"></i> Masuk Sekarang
            </button>
        </form>
    </div>
</div>
@endsection
