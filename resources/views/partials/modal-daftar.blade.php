@php $isi = fn (string $key) => $errors->daftar->any() ? old($key) : ''; @endphp
<dialog class="modal" id="daftar" aria-labelledby="daftar-judul" @if ($modal === 'daftar' || $errors->daftar->any()) data-autoopen @endif>
    <form method="dialog"><button class="modal-close" aria-label="Tutup">&times;</button></form>
    <img src="{{ asset('img/logo.png') }}" alt="" width="52" height="52">
    <h2 id="daftar-judul" tabindex="-1" autofocus>Buat akunmu</h2>
    <p class="modal-sub">Akun baru terdaftar sebagai peserta magang</p>
    <form method="post" action="{{ route('daftar') }}" class="stack">
        @csrf
        <x-field bag="daftar" name="name" label="Nama lengkap" placeholder="Nama sesuai identitas" autocomplete="name" maxlength="100" :value="$isi('name')" />
        <x-field bag="daftar" name="institution" label="Asal kampus / sekolah" placeholder="Nama kampus atau sekolah" autocomplete="organization" maxlength="150" :value="$isi('institution')" />
        <x-field bag="daftar" name="email" label="Email" type="email" placeholder="nama@email.com" autocomplete="email" inputmode="email" autocapitalize="none" :value="$isi('email')" />
        <x-field bag="daftar" name="password" label="Kata sandi" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" />
        <x-field bag="daftar" name="password_confirmation" label="Konfirmasi kata sandi" type="password" placeholder="Ketik ulang kata sandi" autocomplete="new-password" minlength="8" />
        <button class="btn btn-main btn-block btn-square">Daftar</button>
    </form>
    <p class="modal-foot">Sudah punya akun? <a href="{{ route('masuk') }}" data-open="masuk">Masuk</a></p>
</dialog>
