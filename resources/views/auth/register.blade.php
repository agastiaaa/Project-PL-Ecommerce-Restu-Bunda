<x-guest-layout>
    <h2 class="text-xl font-bold text-gray-800 mb-6">Buat Akun Baru</h2>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Nama Lengkap --}}
        <div>
            <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required autofocus
                autocomplete="name"
                class="w-full rounded-xl border border-gray-200 bg-[#F1F1F1] px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 transition @error('nama_lengkap') border-red-400 @enderror">
            @error('nama_lengkap')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- No HP --}}
        <div>
            <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-1">No. HP / WhatsApp</label>
            <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}" required autocomplete="tel"
                placeholder="08xx-xxxx-xxxx"
                class="w-full rounded-xl border border-gray-200 bg-[#F1F1F1] px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 transition @error('no_hp') border-red-400 @enderror">
            @error('no_hp')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                autocomplete="username"
                class="w-full rounded-xl border border-gray-200 bg-[#F1F1F1] px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 transition @error('email') border-red-400 @enderror">
            @error('email')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Pilihan Role --}}
        <div>
            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Daftar Sebagai</label>
            <select id="role" name="role" required
                class="w-full rounded-xl border border-gray-200 bg-[#F1F1F1] px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 transition @error('role') border-red-400 @enderror">
                <option value="" disabled {{ old('role') ? '' : 'selected' }}>-- Kamu pengen ngapain? --</option>
                <option value="pelanggan" {{ old('role') === 'pelanggan' ? 'selected' : '' }}>Pembeli aja kok wok
                </option>
                <option value="mitra" {{ old('role') === 'mitra' ? 'selected' : '' }}>Jadi Mitra dong!</option>
            </select>
            @error('role')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full rounded-xl border border-gray-200 bg-[#F1F1F1] px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 transition @error('password') border-red-400 @enderror">
            @error('password')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Konfirmasi Password --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi
                Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                autocomplete="new-password"
                class="w-full rounded-xl border border-gray-200 bg-[#F1F1F1] px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 transition">
            @error('password_confirmation')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit"
            class="w-full mt-2 bg-[#F1BC36] hover:bg-[#dba820] text-gray-900 font-semibold rounded-xl py-2.5 text-sm transition-colors duration-150 shadow-sm">
            Daftar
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

        {{-- Ke Login --}}
        <p class="text-center text-sm text-gray-500 pt-1">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-[#c99a1a] font-semibold hover:underline">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
