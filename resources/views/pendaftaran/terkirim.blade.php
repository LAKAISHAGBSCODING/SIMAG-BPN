<x-layout title="Pendaftaran terkirim" :user="$user" active="pendaftaran">
    <main class="center">
        <div class="sent">
            <span class="round-icon"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg></span>
            <h1>Pendaftaran terkirim!</h1>
            <p>Data dan berkasmu sudah diterima. Pantau tahapnya di Status Seleksi.</p>
            <a class="btn btn-main btn-block btn-square" href="{{ route('status') }}">Lihat status</a>
        </div>
    </main>
</x-layout>
