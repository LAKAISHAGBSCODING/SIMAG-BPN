<dialog class="modal" id="masuk" aria-labelledby="masuk-judul" @if ($modal === 'masuk' || $errors->masuk->any()) data-autoopen @endif>
    <form method="dialog"><button class="modal-close" aria-label="Tutup">&times;</button></form>
    <img src="{{ asset('img/logo.png') }}" alt="" width="52" height="52">
    <h2 id="masuk-judul" tabindex="-1" autofocus>Masuk ke SIMAG-BPN</h2>
    <p class="modal-sub">Selamat datang kembali!</p>
    <form method="post" action="{{ route('masuk') }}" class="stack">
        @csrf
        <x-field bag="masuk" name="email" label="Email" type="email" placeholder="nama@email.com" autocomplete="email" inputmode="email" autocapitalize="none" :value="$errors->masuk->any() ? old('email') : ''" />
        <x-field bag="masuk" name="password" label="Kata sandi" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" />
        <button class="btn btn-main btn-block btn-square">Masuk</button>
    </form>
    <p class="modal-foot">Belum punya akun? <a href="{{ route('daftar') }}" data-open="daftar">Daftar</a></p>
</dialog>
