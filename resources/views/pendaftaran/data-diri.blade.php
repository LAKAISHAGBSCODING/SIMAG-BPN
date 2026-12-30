@php $isi = fn (string $key, $default = '') => old($key, $registration?->$key ?? $default); @endphp
<x-layout title="Pendaftaran" :user="$user" active="pendaftaran">
    <main>
        <x-banner title="Pendaftaran Magang">Isi data dirimu, lalu unggah dokumen.</x-banner>
        <div class="wrap form-wrap">
            <p class="form-step">1. Data diri</p>
            <form method="post" action="{{ route('pendaftaran') }}" class="panel">
                @csrf
                <div class="form-grid">
                    <x-field name="name" label="Nama lengkap" placeholder="Nama sesuai identitas" autocomplete="name" maxlength="100" :value="$isi('name', $user->name)" />
                    <x-field name="institution" label="Asal universitas / sekolah" placeholder="Nama kampus atau sekolah" autocomplete="organization" maxlength="150" :value="$isi('institution', $user->institution)" />
                    <x-field name="major" label="Jurusan / program studi" placeholder="Contoh: Ilmu Komputer" maxlength="100" :value="$isi('major')" />
                    <x-field name="student_number" label="NIM / NISN" placeholder="Nomor induk" maxlength="30" autocapitalize="characters" :value="$isi('student_number')" />
                    <x-field name="phone" label="Nomor HP" type="tel" placeholder="08..." autocomplete="tel" inputmode="tel" maxlength="20" :value="$isi('phone')" />
                    <x-field name="type" label="Jenis magang">
                        <select id="default-type" name="type" required @error('type') aria-invalid="true" aria-describedby="default-type-error" @enderror>
                            <option value="">Pilih jenis magang</option>
                            @foreach (config('simag.jenis_magang') as $jenis)
                                <option @selected($isi('type') === $jenis)>{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </x-field>
                    <x-field name="start_date" label="Tanggal mulai" type="date" :min="now()->toDateString()" :value="old('start_date', $registration?->start_date?->toDateString())" />
                    <x-field name="end_date" label="Tanggal selesai" type="date" :min="now()->toDateString()" :value="old('end_date', $registration?->end_date?->toDateString())" />
                </div>
                <div class="form-actions form-actions-end"><button class="btn btn-main">Lanjut</button></div>
            </form>
        </div>
    </main>
</x-layout>
