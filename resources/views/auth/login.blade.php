<x-guest-layout>
    {{-- Session Status --}}
    @if (session('status'))
        <div class="mb-4 text-sm text-green-600 font-medium">{{ session('status') }}</div>
    @endif

    <h2 class="text-xl font-bold text-gray-800 mb-6">Masuk ke Akun</h2>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username"
                class="w-full rounded-xl border border-gray-200 bg-[#F1F1F1] px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 transition @error('email') border-red-400 @enderror">
            @error('email')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full rounded-xl border border-gray-200 bg-[#F1F1F1] px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 transition @error('password') border-red-400 @enderror">
            @error('password')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember + Lupa Password --}}
        <div class="flex items-center justify-between pt-1">
            <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                <input type="checkbox" name="remember"
                    class="rounded border-gray-300 text-[#F1BC36] focus:ring-[#F1BC36]">
                Ingat saya
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    class="text-sm text-[#c99a1a] hover:underline font-medium">Lupa password?</a>
            @endif
        </div>

        {{-- Submit --}}
        <button type="submit"
            class="w-full mt-2 bg-[#F1BC36] hover:bg-[#dba820] text-gray-900 font-semibold rounded-xl py-2.5 text-sm transition-colors duration-150 shadow-sm">
            Masuk
        </button>

        {{-- Kembali --}}
        @php
            $prevUrl = url()->previous();
            $backUrl = (!$prevUrl || $prevUrl === url()->current() || str_contains($prevUrl, '/login') || str_contains($prevUrl, '/register')) ? route('home') : $prevUrl;
        @endphp
        <a href="{{ $backUrl }}"
            class="block w-full text-center bg-[#F1F1F1] hover:bg-[#F1BC36]/10 border border-[#F1BC36] text-[#F1BC36] font-semibold rounded-xl py-2.5 text-sm transition-colors duration-150">
            Kembali
        </a>

        {{-- Ke Register --}}
        <p class="text-center text-sm text-gray-500 pt-1">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-[#c99a1a] font-semibold hover:underline">Daftar sekarang</a>
        </p>
    </form>
</x-guest-layout>
