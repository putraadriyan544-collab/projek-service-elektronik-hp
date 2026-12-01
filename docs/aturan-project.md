# Aturan Project HidayahService

Project: **HidayahService** (website manajemen servis HP) menggunakan **Laravel 13** dan **Blade**.

## SUMBER ATURAN
- `docs/alur-bisnis.md` adalah sumber alur bisnis. Folder `stitch-design` hanya referensi tampilan.
- Jika desain berbeda dengan alur bisnis, ikuti alur bisnis dan laporkan bedanya.
- Jika aturan tidak ada, ambigu, atau bertentangan, TANYA. Jangan mengarang.

## CARA KERJA
- Kerjakan satu tahap. Beri rencana dan daftar file dulu, lalu tunggu saya membalas `LANJUT`.
- Jangan hapus file, mengubah `.env`, memasang paket di luar tahap, atau mengubah versi paket dan Tailwind tanpa izin.
- Dilarang menjalankan `migrate:fresh`, `migrate:refresh`, `db:wipe`, atau reset Git tanpa izin.
- Pastikan test memakai database khusus test sebelum menjalankannya.
- Jangan ubah migration yang sudah dijalankan; buat migration baru.
- Jika error: cari penyebabnya. Jangan menghapus test atau mematikan pengaman agar lolos.
- Jangan mengklaim berhasil tanpa menjalankan perintahnya. Tunjukkan hasilnya.
- Commit hanya jika saya minta.

## SYARAT TEKNIS WAJIB
- Alur kode: Route, Middleware, Form Request, Controller, Service, Model, View/redirect. Policy dicek sebelum Service. Lapisan dipakai sesuai kebutuhan; jangan membuat class kosong.
- Resource Controller untuk CRUD; batasi route dengan `only`/`except`. Aksi alur (setujui, stok, bayar, ganti tahap) punya route dan controller sendiri.
- Autentikasi Laravel Breeze (Blade). Role dan permission Spatie: `admin`, `teknisi`, `pelanggan`. Jangan buat kolom `role` atau `permission` di `users`. `Junior`/`Senior`/`Master` adalah jabatan.
- REST API (Tahap 13).
- Escape output dengan `{{ }}`; query binding atau Eloquent; `@csrf`; jangan matikan `PreventRequestForgery`; Policy untuk kepemilikan data; tanpa kredensial di kode.

## DATABASE (berlaku di setiap tahap yang menyentuh data)
- Rencana tahap wajib mendaftar migration, model, factory, dan seeder yang dibuat atau diubah. Buat hanya yang dibutuhkan tahap itu.
- Migration: kolom, tipe, foreign key, index, unique, dan aturan hapus yang jelas; urutannya mengikuti relasi.
- Model: relasi, `fillable`, `casts` (termasuk Enum), dan `SoftDeletes` jika diperlukan. Tabel pivot dan tabel bawaan paket tidak perlu model buatan sendiri jika tidak dibutuhkan.
- Factory: untuk model yang dipakai di test atau data contoh, dengan relasi yang valid dan state sesuai kebutuhan (misalnya role atau tahap servis).
- Seeder: pisahkan data wajib (role, permission, admin awal, pengaturan awal) dari data demo. Seeder data wajib aman dijalankan berulang dan tidak menimpa pengaturan yang sudah diubah. Data demo hanya untuk lokal/testing, tidak dipanggil otomatis di produksi.
- Nilai awal persentase: jasa `35%`; komisi teknisi `75%`, layanan `25%`; pembagian beban kerusakan teknisi/layanan: `KR` `20%`/`80%`, `KB` `50%`/`50%`, `KK` `0%`/`100%`. Nilai ini bisa diubah Admin dan hanya berlaku untuk servis baru.
- Jalankan migration atau seeder pada database lokal hanya setelah saya setujui rencananya.

## INTEGRITAS DATA
- Harga, total, komisi, tahap, dan pemilik data ditentukan server.
- Uang disimpan sebagai integer rupiah. Bulatkan ke rupiah terdekat (0,5 ke atas) dengan perhitungan integer. Hitung bagian teknisi dulu; bagian layanan = total dikurangi bagian teknisi.
- Harga dan persentase disalin ke data servis. Pengaturan baru hanya berlaku untuk servis baru.
- Stok, pembayaran, persetujuan, dan ganti tahap memakai `DB::transaction`, `lockForUpdate`, cek ulang syarat, dan cegah klik dobel.
- Data yang tidak boleh dilihat suatu peran tidak dikirim ke view atau API.

## KEPUTUSAN TERKONFIRMASI
- **Login:** Semua peran login dengan `email` dan `password`; tanpa `username`. `email` wajib dan unik.
- **Register Publik:** Khusus `pelanggan` (nama, email, password, konfirmasi password, nomor WhatsApp). Role `pelanggan` ditentukan server dan diberi throttle. Disiapkan di Tahap 2, dibuka di Tahap 3.
- **Nomor WhatsApp & Pembuatan Akun:** Nomor WhatsApp WAJIB untuk akun `pelanggan`, baik daftar sendiri maupun dibuat Admin. Akun `teknisi` dibuat oleh Admin.
- **Verifikasi & Reset Password:** Tanpa verifikasi email, tidak harus Gmail, dan bukan login Google. Reset password lewat email dimatikan; Admin memberi password sementara.
- **Wajib Ganti Password:** Hanya password sementara buatan Admin (dan admin awal) yang wajib diganti saat login pertama.
- **Jadwal Paket:** Jangan pasang paket di Tahap 1. Laravel Breeze dipasang di Tahap 2; Spatie Laravel Permission dipasang di Tahap 3.
- **Tailwind & Vite:** Targetkan tetap Tailwind v4 dan Vite 8; jelaskan risikonya di rencana Tahap 2. Jangan ubah versi tanpa izin.
- **Tampilan & Font:** Font mengikuti `stitch-design/servishp_sistem_desain.md` (`Inter` dan `JetBrains Mono`). Jika desain Register belum ada, ikuti gaya Login dengan mengganti isian username menjadi email.
- **Alur Tambahan:** Foto kondisi awal oleh Admin bersifat opsional. Part tambahan diajukan oleh Teknisi: kembali ke Diagnosa lalu Persetujuan, dengan mengikuti pengecualian di `docs/alur-bisnis.md`.
