@php
    $user = auth()->user();
    $submitted = (bool) $user->registration?->isSubmitted();
    $tahap = [
        ['Daftar akun', 'Buat akun peserta, lalu masuk.'],
        ['Lengkapi data dan dokumen', 'Isi data diri dan unggah dokumen syarat.'],
        ['Seleksi dan wawancara', 'Berkas diperiksa, lalu wawancara sesuai jadwal.'],
        ['Pengumuman hasil', 'Lihat hasilnya di Status Seleksi.'],
        ['Pelaksanaan magang', 'Absen dan isi logbook setiap hari.'],
        ['Penilaian akhir', 'Pembimbing memberi nilai dan catatan.'],
    ];
@endphp
<x-layout title="Beranda" :user="$user" active="beranda">
    <main>
        <x-banner title="Selamat datang, {{ $user->firstName() }}!">Kenali dulu program magang di {{ config('simag.kantor') }}.</x-banner>
        <section class="wrap program">
            <div>
                <h2>Magang di ATR/BPN</h2>
                <p>Kementerian Agraria dan Tata Ruang/Badan Pertanahan Nasional (ATR/BPN) menyelenggarakan urusan pemerintahan di bidang agraria, pertanahan, dan tata ruang. Lewat magang, kamu bisa mengenal langsung pekerjaan di kantor.</p>
                @if ($submitted)
                    <a class="btn btn-main" href="{{ route('status') }}">Lihat status seleksi</a>
                @else
                    <a class="btn btn-main" href="{{ route('pendaftaran') }}">Daftar magang</a>
                @endif
            </div>
            <img src="{{ asset('img/magang.jpg') }}" alt="Beberapa orang bekerja bersama di satu meja" width="1323" height="879">
        </section>
        <section class="wrap">
            <div class="steps">
                <h2>Tahapan Pendaftaran Magang</h2>
                <ol>
                    @foreach ($tahap as [$judul, $isi])
                        <li><span class="num num-solid">{{ $loop->iteration }}</span><div><h3>{{ $judul }}</h3><p>{{ $isi }}</p></div></li>
                    @endforeach
                </ol>
            </div>
        </section>
    </main>
</x-layout>
