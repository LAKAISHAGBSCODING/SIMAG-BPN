<x-layout title="Unggah berkas" :user="$user" active="pendaftaran">
    <main>
        <x-banner title="Pendaftaran Magang">Unggah berkas persyaratan magangmu.</x-banner>
        <div class="wrap form-wrap">
            <p class="form-step">2. Unggah berkas</p>
            <form method="post" action="{{ route('berkas') }}" enctype="multipart/form-data" class="panel" data-upload data-max="{{ config('simag.maks_berkas_kb') * 1024 }}">
                @csrf
                <h2>Unggah dokumen</h2>
                <p class="muted">PDF, JPG, atau PNG, maksimal 1 MB per berkas. Foto dari HP dikecilkan otomatis. Dokumen asli tetap dibawa saat mulai magang.</p>
                <ul class="files">
                    @foreach (config('simag.berkas') as $kind => $label)
                        <li>
                            <label for="file-{{ $kind }}">{{ $label }}</label>
                            <div class="file">
                                <input id="file-{{ $kind }}" name="{{ $kind }}" type="file" required accept="application/pdf,image/jpeg,image/png" aria-describedby="file-{{ $kind }}-info" @error($kind) aria-invalid="true" @enderror>
                                <span class="file-btn" aria-hidden="true">Pilih file</span>
                                <span class="file-name" id="file-{{ $kind }}-info" aria-live="polite">Belum ada file</span>
                            </div>
                            <p class="error" data-error>@error($kind){{ $message }}@enderror</p>
                        </li>
                    @endforeach
                </ul>
                <div class="form-actions">
                    <a class="btn btn-line" href="{{ route('pendaftaran') }}">Kembali</a>
                    <button class="btn btn-main" data-loading="Mengirim...">Kirim pendaftaran</button>
                </div>
            </form>
        </div>
    </main>
</x-layout>
