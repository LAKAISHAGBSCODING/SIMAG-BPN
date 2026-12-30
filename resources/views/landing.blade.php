@php
    $modal ??= null;
    $guest = auth()->guest();
    $fitur = [
        ['Pendaftaran', 'Pilih program dan pantau status.'],
        ['Dokumen', 'Unggah syarat dalam satu tempat.'],
        ['Absensi', 'Foto, lokasi, WFH, izin, sakit.'],
        ['Logbook', 'Catat kegiatan setiap hari.'],
        ['Penilaian', 'Nilai dan catatan pembimbing.'],
        ['Rekap', 'Unduh PDF atau Excel.'],
    ];
    $menu = ['beranda' => 'Beranda', 'fitur' => 'Fitur', 'tentang' => 'Tentang BPN', 'gabung' => 'Pendaftaran'];
@endphp
<x-layout>
    <header class="topbar topbar-landing" id="beranda">
        <div class="wrap topbar-in">
            <a class="brand" href="{{ route('landing') }}">
                <img src="{{ asset('img/logo.png') }}" alt="" width="48" height="48">SIMAG-BPN
            </a>
            <nav class="links" aria-label="Menu utama">
                @foreach ($menu as $id => $label)<a href="#{{ $id }}">{{ $label }}</a>@endforeach
            </nav>
            <div class="account">
                @if ($guest)
                    <a class="btn btn-main btn-sm" href="{{ route('masuk') }}" data-open="masuk">Masuk</a>
                @else
                    <a class="btn btn-main btn-sm" href="{{ route('beranda') }}">Buka akun</a>
                @endif
                <details class="menu">
                    <summary aria-label="Buka menu">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </summary>
                    <nav aria-label="Menu utama">
                        @foreach ($menu as $id => $label)<a href="#{{ $id }}">{{ $label }}</a>@endforeach
                    </nav>
                </details>
            </div>
        </div>
    </header>

    <main>
        <section class="hero wrap">
            <div class="hero-copy">
                <p class="eyebrow">Program magang di kantor ATR/BPN</p>
                <h1>Sistem Informasi <br>Magang BPN</h1>
                <span class="accent accent-lg"></span>
                <p class="lead">Daftar magang, lengkapi dokumen, absen, dan isi logbook harian dalam satu web.</p>
                <div class="actions">
                    <a class="btn btn-main" href="{{ $guest ? route('daftar') : route('pendaftaran') }}" @if ($guest) data-open="daftar" @endif>Daftar Magang</a>
                    <a class="btn btn-line" href="#fitur">Lihat Fitur</a>
                </div>
            </div>
            <div class="arch">
                <span class="arch-leaf"></span>
                <img class="arch-photo" src="{{ asset('img/magang.jpg') }}" alt="Beberapa orang bekerja bersama di satu meja" width="1323" height="879">
                <p class="float float-top"><strong>Absen dari HP dengan foto &amp; lokasi</strong></p>
                <p class="float float-bottom"><strong>Logbook harian</strong><span>Bisa dikomentari pembimbing</span></p>
            </div>
        </section>

        <section class="roles" aria-label="Pengguna SIMAG-BPN">
            <ul class="wrap">
                <li>Mahasiswa</li><li>Siswa/i SMK Sederajat</li><li>Pembimbing Lapangan</li><li>Admin</li>
            </ul>
        </section>

        <section class="features wrap" id="fitur">
            <p class="eyebrow">Fitur SIMAG-BPN</p>
            <h2>Semua urusan magang, lebih mudah</h2>
            <span class="accent accent-lg"></span>
            <ol class="cards">
                @foreach ($fitur as [$judul, $isi])
                    <li><span class="num">{{ $loop->iteration }}</span><div><h3>{{ $judul }}</h3><p>{{ $isi }}</p></div></li>
                @endforeach
            </ol>
        </section>

        <section class="about wrap" id="tentang">
            <div class="about-box">
                <img src="{{ asset('img/kantor.jpg') }}" alt="Gedung kantor ATR/BPN dengan bendera Merah Putih di halaman depan" width="1059" height="804" loading="lazy">
                <div>
                    <p class="about-eyebrow">Tentang BPN</p>
                    <h2>Mengurus pertanahan dan tata ruang</h2>
                    <p>Kementerian Agraria dan Tata Ruang/Badan Pertanahan Nasional (ATR/BPN) menyelenggarakan urusan pemerintahan di bidang agraria, pertanahan, dan tata ruang.</p>
                </div>
            </div>
        </section>

        <section class="join" id="gabung">
            <div class="wrap join-in">
                <div>
                    <p class="eyebrow">Gabung sekarang</p>
                    <h2>Mulai perjalanan magangmu</h2>
                    <ul class="dots">
                        <li>Buat akun peserta</li><li>Pilih program magang</li><li>Unggah dokumen syarat</li><li>Tunggu hasil seleksi</li>
                    </ul>
                </div>
                <div class="join-card">
                    <h3>Daftar sebagai peserta</h3>
                    <p>Dokumen yang diunggah tetap harus dibawa saat mulai magang.</p>
                    @if ($guest)
                        <a class="btn btn-main btn-block" href="{{ route('daftar') }}" data-open="daftar">Buat Akun</a>
                    @else
                        <a class="btn btn-main btn-block" href="{{ route('pendaftaran') }}">Lanjut ke Pendaftaran</a>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">SIMAG-BPN · Sistem Informasi Magang BPN</footer>

    @if ($guest)
        @include('partials.modal-masuk')
        @include('partials.modal-daftar')
    @endif
</x-layout>
