@extends(auth()->user()->role === 'manajer' ? 'layouts.manajer' : 'layouts.admin')

@section('title', 'Profil Akun')
@section('breadcrumb', 'Profil Akun')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-[#0A3656]">Profil Akun</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola informasi akun dan password Anda.</p>
        </div>

        @if (session('status') === 'profile-updated')
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                Informasi profil berhasil diperbarui.
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                Password berhasil diperbarui.
            </div>
        @endif

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#0A3656]">Informasi Profil</h2>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="nama" class="mb-2 block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                    <input id="nama" name="nama" type="text" required autocomplete="name"
                           value="{{ old('nama', $user->nama) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-[#0A3656] focus:ring-2 focus:ring-[#0A3656]/20">
                    @error('nama')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email"
                           value="{{ old('email', $user->email) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-[#0A3656] focus:ring-2 focus:ring-[#0A3656]/20">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="telepon" class="mb-2 block text-sm font-semibold text-slate-700">Nomor Telepon</label>
                    <input id="telepon" name="telepon" type="text" autocomplete="tel"
                           value="{{ old('telepon', $user->telepon) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-[#0A3656] focus:ring-2 focus:ring-[#0A3656]/20">
                    @error('telepon')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-5">
                    <button type="submit"
                            class="rounded-lg bg-[#0A3656] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#164B70]">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#0A3656]">Ganti Password</h2>

            <form method="POST" action="{{ route('password.update') }}" class="mt-5 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="mb-2 block text-sm font-semibold text-slate-700">Password Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-[#0A3656] focus:ring-2 focus:ring-[#0A3656]/20">
                    @error('updatePassword.current_password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password Baru</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-[#0A3656] focus:ring-2 focus:ring-[#0A3656]/20">
                    @error('updatePassword.password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-[#0A3656] focus:ring-2 focus:ring-[#0A3656]/20">
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-5">
                    <button type="submit"
                            class="rounded-lg bg-[#0A3656] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#164B70]">
                        Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
