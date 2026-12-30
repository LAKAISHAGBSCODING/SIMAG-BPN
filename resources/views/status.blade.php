@php
    $step = $registration?->step();
    $persiapan = $step === 3
        ? ['Datang 15 menit lebih awal', 'Bawa dokumen asli', 'Berpakaian rapi dan sopan', 'Siapkan perkenalan diri singkat']
        : ['Pastikan nomor HP dan email masih aktif', 'Siapkan dokumen asli', 'Selalu pantau Status Seleksi di web'];
@endphp
<x-layout title="Status Seleksi" :user="$user" active="status">
    <main class="soft">
        <x-banner title="Status Seleksi">Lihat tahap seleksi dan jadwal wawancaramu.</x-banner>
        <div class="wrap status">
            @if (! $registration)
                <section class="box empty">
                    <h2>Kamu belum mendaftar</h2>
                    <p>Isi data diri dan unggah berkas dulu, nanti tahap seleksimu muncul di sini.</p>
                    <a class="btn btn-main" href="{{ route('pendaftaran') }}">Daftar magang</a>
                </section>
            @else
                @if ($isExample)
                    <p class="example-note">Ini tampilan contoh. Jadwalmu yang sebenarnya belum ditentukan.</p>
                @endif

                <section class="box">
                    <h2>Progres pendaftaran</h2>
                    <ol class="progress">
                        @foreach (['Dikirim', 'Diperiksa', 'Wawancara', 'Hasil'] as $label)
                            @php $n = $loop->iteration; $state = $n < $step ? 'done' : ($n === $step ? 'now' : 'wait'); @endphp
                            <li class="{{ $state }}" @if ($state === 'now') aria-current="step" @endif>
                                <strong>{{ $n }}. {{ $label }}</strong>
                                <span>{{ ['done' => 'Selesai', 'now' => 'Sedang berlangsung', 'wait' => 'Menunggu'][$state] }}</span>
                            </li>
                        @endforeach
                    </ol>
                </section>

                @if ($step === 5)
                    <section class="box empty">
                        @if ($registration->status === 'diterima')
                            <h2>Selamat, kamu diterima!</h2>
                            <p>Bawa dokumen asli saat hari pertama magang.</p>
                        @else
                            <h2>Kamu belum diterima kali ini</h2>
                            <p>Terima kasih sudah mendaftar dan mengikuti proses seleksi.</p>
                        @endif
                    </section>
                @elseif ($step === 3)
                    <section class="box">
                        <h2>Jadwal wawancara</h2>
                        <dl class="schedule">
                            <div><dt>Tanggal</dt><dd>{{ $registration->interview_at?->translatedFormat('l, j F Y') ?? 'Menyusul' }}</dd></div>
                            <div><dt>Jam</dt><dd>{{ $registration->interview_at ? $registration->interview_at->format('H.i').' WIB' : 'Menyusul' }}</dd></div>
                            <div><dt>Tempat</dt><dd>{{ $registration->interview_place ?? 'Menyusul' }}</dd></div>
                        </dl>
                        @if ($registration->interview_note)
                            <p class="note">Catatan dari admin: {{ $registration->interview_note }}</p>
                        @endif
                        @if ($registration->interview_response)
                            <p class="reply">{{ $registration->interview_response === 'hadir' ? 'Kamu sudah konfirmasi hadir.' : 'Permintaan jadwal ulang sudah dikirim. Tunggu jadwal barunya di halaman ini.' }}</p>
                        @else
                            <form method="post" action="{{ route('status.jawab') }}" class="actions">
                                @csrf
                                <button class="btn btn-main" name="jawaban" value="hadir" @disabled($isExample)>Konfirmasi hadir</button>
                                <button class="btn btn-line" name="jawaban" value="jadwal_ulang" @disabled($isExample)>Ajukan jadwal ulang</button>
                            </form>
                        @endif
                    </section>
                @else
                    <section class="box empty">
                        <span class="round-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M8 11h8"/></svg></span>
                        <h2>Jadwal wawancara belum tersedia</h2>
                        <p>Berkasmu sedang diperiksa. Jadwal akan muncul di halaman ini setelah ditentukan admin, jadi cek secara berkala.</p>
                    </section>
                @endif

                <div class="two">
                    <section class="box">
                        <h2>Ringkasan pendaftaranmu</h2>
                        <dl class="summary">
                            <div><dt>Nama</dt><dd>{{ $registration->name }}</dd></div>
                            <div><dt>Jenis magang</dt><dd>{{ $registration->type }}</dd></div>
                            <div><dt>Tanggal dikirim</dt><dd>{{ $registration->submitted_at->translatedFormat('j F Y') }}</dd></div>
                            <div><dt>Berkas</dt><dd>{{ $fileCount }} dari {{ count(config('simag.berkas')) }} terunggah</dd></div>
                        </dl>
                    </section>
                    @if ($step < 5)
                        <section class="box">
                            <h2>{{ $step === 3 ? 'Persiapan wawancara' : 'Sambil menunggu' }}</h2>
                            <ul class="dots dots-sm">@foreach ($persiapan as $item)<li>{{ $item }}</li>@endforeach</ul>
                        </section>
                    @endif
                </div>

                @if ($isExample)
                    <a class="demo" href="{{ route('status') }}">Kembali ke status sebenarnya</a>
                @elseif ($demo)
                    <a class="demo" href="{{ route('status', ['contoh' => 'wawancara']) }}">Contoh: lihat tampilan setelah berkas diterima</a>
                @endif
            @endif
        </div>
    </main>
</x-layout>
