# SIMAG-BPN

Sistem Informasi Magang di kantor ATR/BPN. Dibuat dengan Laravel, tampilan mengikuti desain Figma.

## Jalankan di laptop

Perlu PHP 8.3+ dan Composer.

```bash
composer setup
php artisan serve
```

Buka http://localhost:8000.

## Deploy ke Vercel (gratis)

1. Di Vercel pilih **Add New > Project**, lalu import repo ini. `Dockerfile.vercel` dibaca otomatis.
2. Klik **Deploy**.
3. Buka **Storage > Create Database > Neon**, pilih paket gratis dan region Singapore, lalu sambungkan ke proyek. `DATABASE_URL` terisi sendiri.
4. Klik **Redeploy**. Tabel database dan kunci aplikasi disiapkan otomatis saat web mulai.

## Catatan

- Berkas peserta disimpan di database karena penyimpanan file di Vercel tidak permanen. Batasnya 1 MB per berkas.
- Tombol "Contoh" di Status Seleksi hanya untuk demo. Matikan dengan `SIMAG_CONTOH=false`.
- Status, jadwal wawancara, absen, logbook, dan nilai belum punya halaman pembimbing.
