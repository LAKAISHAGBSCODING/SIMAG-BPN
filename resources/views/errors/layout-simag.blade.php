<x-layout :title="$judul">
    <main class="center">
        <div class="sent">
            <img src="{{ asset('img/logo.png') }}" alt="" width="64" height="64">
            <h1>{{ $judul }}</h1>
            <p>{{ $isi }}</p>
            <a class="btn btn-main btn-block btn-square" href="{{ url('/') }}">Kembali ke beranda</a>
        </div>
    </main>
</x-layout>
