# Entity Relationship Diagram (ERD) & Desain Database HidayahService

Dokumen ini disusun berdasarkan [alur-bisnis.md](alur-bisnis.md), [aturan-project.md](aturan-project.md), serta pemeriksaan migration yang sudah ada (Laravel, Breeze, dan Spatie Laravel Permission).

---

## 1. Diagram ERD (Mermaid)

```mermaid
erDiagram
    users ||--o{ model_has_roles : "memiliki role (Spatie)"
    roles ||--o{ model_has_roles : "diberikan ke"
    roles ||--o{ role_has_permissions : "memiliki"
    permissions ||--o{ role_has_permissions : "diberikan ke"

    platforms ||--o{ merks : "memiliki"
    merks ||--o{ tipe_hps : "memiliki"

    spareparts ||--o{ sparepart_tipe_hp : "cocok dengan"
    tipe_hps ||--o{ sparepart_tipe_hp : "memakai"

    users ||--o{ servis : "sebagai pelanggan"
    users ||--o{ servis : "sebagai teknisi"
    users ||--o{ servis : "sebagai admin penerima"
    tipe_hps ||--o{ servis : "unit yang diservis"

    servis ||--o{ servis_parts : "membutuhkan"
    spareparts ||--o{ servis_parts : "digunakan pada"

    servis ||--o{ pembayarans : "memiliki transaksi"
    users ||--o{ pembayarans : "dicatat oleh admin"

    servis ||--o{ laporan_kerusakans : "memiliki insiden"
    servis_parts ||--o{ laporan_kerusakans : "part terkait"
    spareparts ||--o{ laporan_kerusakans : "part rusak"
    users ||--o{ laporan_kerusakans : "dilaporkan teknisi"

    servis ||--o{ servis_tahap_logs : "riwayat tahap"
    users ||--o{ servis_tahap_logs : "diubah oleh"

    spareparts ||--o{ mutasi_stoks : "riwayat stok"
    servis ||--o{ mutasi_stoks : "terkait servis"
    users ||--o{ mutasi_stoks : "dicatat oleh"

    users ||--o{ pengaturan_persentases : "diperbarui oleh"
```

---

## 2. Daftar Tabel

### A. Tabel yang Sudah Ada (Laravel, Breeze, Spatie)

1. **`users`** *(sudah ada, ditambah kolom di Tahap selanjutnya untuk teknisi)*
   - Kolom existing:
     - `id` (`bigint unsigned`, PK, auto increment)
     - `name` (`varchar(255)`, not null)
     - `email` (`varchar(255)`, not null, `unique`)
     - `whatsapp` (`varchar(30)`, nullable, `index`) — wajib saat register/buat pelanggan
     - `email_verified_at` (`timestamp`, nullable)
     - `password` (`varchar(255)`, not null)
     - `must_change_password` (`boolean`, default `false`)
     - `remember_token` (`varchar(100)`, nullable)
     - `created_at`, `updated_at` (`timestamp`, nullable)
   - Kolom tambahan yang direncanakan (migration baru):
     - `jabatan` (`varchar(20)`, nullable, `index`) — khusus teknisi (`junior`, `senior`, `master`)
     - `sisa_potongan` (`integer unsigned`, not null, default `0`) — saldo sisa potongan komisi teknisi (integer rupiah)
2. **`sessions`**, **`password_reset_tokens`**, **`cache`**, **`cache_locks`**, **`jobs`**, **`job_batches`**, **`failed_jobs`** *(bawaan Laravel)*
3. **`roles`**, **`permissions`**, **`model_has_roles`**, **`model_has_permissions`**, **`role_has_permissions`** *(bawaan Spatie Laravel Permission v8)*

---

### B. Tabel Domain Bisnis (Akan Dibuat Bertahap)

#### 1. `pengaturan_persentases`
Menyimpan pengaturan persentase aktif (hanya disalin ke servis baru).
- `id`: `bigint unsigned`, PK
- `persentase_jasa`: `tinyint unsigned`, not null, default `35`
- `komisi_teknisi`: `tinyint unsigned`, not null, default `75`
- `komisi_layanan`: `tinyint unsigned`, not null, default `25`
- `kr_teknisi`: `tinyint unsigned`, not null, default `20`
- `kr_layanan`: `tinyint unsigned`, not null, default `80`
- `kb_teknisi`: `tinyint unsigned`, not null, default `50`
- `kb_layanan`: `tinyint unsigned`, not null, default `50`
- `kk_teknisi`: `tinyint unsigned`, not null, default `0`
- `kk_layanan`: `tinyint unsigned`, not null, default `100`
- `updated_by`: `bigint unsigned`, nullable, FK → `users.id` (`nullOnDelete`)
- `created_at`, `updated_at`: `timestamp`, nullable

#### 2. `platforms`
- `id`: `bigint unsigned`, PK
- `nama`: `varchar(50)`, not null, `unique` (`Android`, `iOS`)
- `created_at`, `updated_at`: `timestamp`, nullable

#### 3. `merks`
- `id`: `bigint unsigned`, PK
- `platform_id`: `bigint unsigned`, not null, FK → `platforms.id` (`restrictOnDelete`)
- `nama`: `varchar(100)`, not null
- `is_active`: `boolean`, not null, default `true`, `index`
- `created_at`, `updated_at`: `timestamp`, nullable
- Unique: `['platform_id', 'nama']`

#### 4. `tipe_hps`
- `id`: `bigint unsigned`, PK
- `merk_id`: `bigint unsigned`, not null, FK → `merks.id` (`restrictOnDelete`)
- `nama`: `varchar(120)`, not null
- `created_at`, `updated_at`: `timestamp`, nullable
- Unique: `['merk_id', 'nama']`

#### 5. `spareparts`
- `id`: `bigint unsigned`, PK
- `nama`: `varchar(150)`, not null, `index`
- `harga_beli`: `integer unsigned`, not null *(integer rupiah)*
- `harga_jual`: `integer unsigned`, not null *(integer rupiah)*
- `stok`: `integer unsigned`, not null, default `0`
- `stok_minimum`: `integer unsigned`, not null, default `2`
- `deleted_at`: `timestamp`, nullable *(SoftDeletes agar riwayat servis lama tetap valid)*
- `created_at`, `updated_at`: `timestamp`, nullable

#### 6. `sparepart_tipe_hp` *(pivot)*
- `sparepart_id`: `bigint unsigned`, not null, FK → `spareparts.id` (`cascadeOnDelete`)
- `tipe_hp_id`: `bigint unsigned`, not null, FK → `tipe_hps.id` (`cascadeOnDelete`)
- Primary Key: `['sparepart_id', 'tipe_hp_id']`

#### 7. `servis`
- `id`: `bigint unsigned`, PK
- `kode_service`: `varchar(30)`, not null, `unique` *(tidak pernah dipakai ulang meski soft deleted)*
- `pelanggan_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`), `index`
- `teknisi_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`), `index`
- `admin_penerima_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`)
- `tipe_hp_id`: `bigint unsigned`, not null, FK → `tipe_hps.id` (`restrictOnDelete`)
- `kategori`: `varchar(20)`, not null *(`ringan` | `berat`)*
- `keluhan`: `text`, not null
- `kondisi_awal`: `text`, not null
- `foto_awal_path`: `varchar(255)`, nullable *(opsional)*
- `catatan_admin`: `text`, nullable
- `estimasi_diagnosa_at`: `date`, not null
- `estimasi_perbaikan_at`: `date`, not null
- `estimasi_nominal`: `varchar(120)`, nullable *(teks estimasi awal)*
- `tahap`: `varchar(30)`, not null, `index` *(`diagnosa`, `persetujuan`, `perbaikan`, `qc`, `penyerahan`, `selesai`, `batal`)*
- `status_pembayaran`: `varchar(30)`, not null, default `belum_dibayar`, `index` *(`belum_dibayar`, `dp`, `lunas`)*
- **Diagnosa & Garansi:**
  - `deskripsi_diagnosa`: `text`, nullable
  - `foto_diagnosa_path`: `varchar(255)`, nullable
  - `wajib_dp`: `boolean`, not null, default `false`
  - `nominal_dp`: `integer unsigned`, not null, default `0`
  - `ada_biaya_diagnosa`: `boolean`, not null, default `false`
  - `biaya_diagnosa`: `integer unsigned`, not null, default `0`
  - `garansi_nilai`: `smallint unsigned`, nullable
  - `garansi_satuan`: `varchar(10)`, nullable *(`hari` | `bulan`)*
  - `garansi_mulai_at`: `timestamp`, nullable *(dihitung sejak unit diserahkan)*
- **Keputusan & Pembatalan:**
  - `keputusan_admin`: `varchar(20)`, not null, default `menunggu` *(`menunggu`, `setuju`, `tolak`)*
  - `keputusan_pelanggan`: `varchar(20)`, not null, default `menunggu` *(`menunggu`, `setuju`, `tolak`)*
  - `diwakilkan_admin`: `boolean`, not null, default `false`
  - `alasan_batal`: `text`, nullable
  - `dibatalkan_oleh`: `varchar(20)`, nullable *(`admin` | `pelanggan`)*
- **Snapshot Persentase (disalin saat pembuatan servis):**
  - `persentase_jasa_snapshot`: `tinyint unsigned`, not null
  - `komisi_teknisi_snapshot`: `tinyint unsigned`, not null
  - `komisi_layanan_snapshot`: `tinyint unsigned`, not null
  - `kr_teknisi_snapshot`: `tinyint unsigned`, not null
  - `kr_layanan_snapshot`: `tinyint unsigned`, not null
  - `kb_teknisi_snapshot`: `tinyint unsigned`, not null
  - `kb_layanan_snapshot`: `tinyint unsigned`, not null
  - `kk_teknisi_snapshot`: `tinyint unsigned`, not null
  - `kk_layanan_snapshot`: `tinyint unsigned`, not null
- **Pembekuan Keuangan (integer rupiah):**
  - `total_part_jual`: `integer unsigned`, not null, default `0`
  - `total_part_modal`: `integer unsigned`, not null, default `0`
  - `biaya_jasa`: `integer unsigned`, not null, default `0`
  - `total_tagihan`: `integer unsigned`, not null, default `0`
  - `komisi_teknisi_bruto`: `integer unsigned`, not null, default `0`
  - `tanggungan_kerusakan_teknisi`: `integer unsigned`, not null, default `0`
  - `potongan_sisa_lama`: `integer unsigned`, not null, default `0`
  - `komisi_teknisi_diterima`: `integer unsigned`, not null, default `0`
  - `sisa_potongan_baru`: `integer unsigned`, not null, default `0`
  - `tanggungan_kerusakan_layanan`: `integer unsigned`, not null, default `0`
  - `hasil_layanan`: `integer`, not null, default `0` *(signed integer, dapat bernilai negatif/rugi)*
  - `keuangan_dibekukan_at`: `timestamp`, nullable
- **Hapus Struk (Soft Delete saat Diagnosa):**
  - `alasan_hapus`: `text`, nullable
  - `dihapus_oleh_id`: `bigint unsigned`, nullable, FK → `users.id` (`nullOnDelete`)
  - `deleted_at`: `timestamp`, nullable *(SoftDeletes)*
  - `created_at`, `updated_at`: `timestamp`, nullable

#### 8. `servis_parts`
- `id`: `bigint unsigned`, PK
- `servis_id`: `bigint unsigned`, not null, FK → `servis.id` (`cascadeOnDelete`), `index`
- `sparepart_id`: `bigint unsigned`, not null, FK → `spareparts.id` (`restrictOnDelete`)
- `nama_part_snapshot`: `varchar(150)`, not null
- `harga_beli_snapshot`: `integer unsigned`, not null
- `harga_jual_snapshot`: `integer unsigned`, not null
- `jumlah`: `smallint unsigned`, not null, default `1`
- `is_tambahan`: `boolean`, not null, default `false`
- `status_persetujuan`: `varchar(20)`, not null, default `menunggu` *(`menunggu`, `disetujui`, `ditolak`)*
- `status_stok`: `varchar(30)`, not null, default `belum_dikeluarkan` *(`belum_dikeluarkan`, `sudah_dikeluarkan`, `dikembalikan`, `rusak`)*
- `created_at`, `updated_at`: `timestamp`, nullable

#### 9. `pembayarans`
- `id`: `bigint unsigned`, PK
- `servis_id`: `bigint unsigned`, not null, FK → `servis.id` (`cascadeOnDelete`), `index`
- `jenis`: `varchar(30)`, not null *(`dp`, `pelunasan`, `biaya_diagnosa`, `refund_dp`)*
- `nominal`: `integer unsigned`, not null
- `metode`: `varchar(20)`, not null *(`tunai`, `qris`, `rekening`)*
- `dicatat_oleh_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`)
- `catatan`: `text`, nullable
- `dibayar_at`: `timestamp`, not null
- `created_at`, `updated_at`: `timestamp`, nullable

#### 10. `laporan_kerusakans`
- `id`: `bigint unsigned`, PK
- `servis_id`: `bigint unsigned`, not null, FK → `servis.id` (`cascadeOnDelete`), `index`
- `servis_part_id`: `bigint unsigned`, nullable, FK → `servis_parts.id` (`nullOnDelete`)
- `sparepart_id`: `bigint unsigned`, not null, FK → `spareparts.id` (`restrictOnDelete`)
- `teknisi_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`), `index`
- `jumlah`: `smallint unsigned`, not null, default `1`
- `harga_beli_snapshot`: `integer unsigned`, not null *(memakai harga beli)*
- `kronologi`: `text`, not null
- `foto_path`: `varchar(255)`, nullable
- `label`: `varchar(10)`, nullable *(`KR`, `KB`, `KK`)*
- `persen_teknisi_snapshot`: `tinyint unsigned`, nullable
- `persen_layanan_snapshot`: `tinyint unsigned`, nullable
- `nominal_teknisi`: `integer unsigned`, not null, default `0`
- `nominal_layanan`: `integer unsigned`, not null, default `0`
- `status_penggantian`: `varchar(30)`, not null, default `belum_dikeluarkan` *(`belum_dikeluarkan`, `sudah_dikeluarkan`)*
- `dilabeli_oleh_id`: `bigint unsigned`, nullable, FK → `users.id` (`nullOnDelete`)
- `dilabeli_at`: `timestamp`, nullable
- `created_at`, `updated_at`: `timestamp`, nullable

#### 11. `servis_tahap_logs`
- `id`: `bigint unsigned`, PK
- `servis_id`: `bigint unsigned`, not null, FK → `servis.id` (`cascadeOnDelete`), `index`
- `dari_tahap`: `varchar(30)`, nullable
- `ke_tahap`: `varchar(30)`, not null
- `user_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`)
- `catatan`: `text`, nullable
- `created_at`: `timestamp`, not null

#### 12. `mutasi_stoks`
- `id`: `bigint unsigned`, PK
- `sparepart_id`: `bigint unsigned`, not null, FK → `spareparts.id` (`restrictOnDelete`), `index`
- `servis_id`: `bigint unsigned`, nullable, FK → `servis.id` (`nullOnDelete`)
- `jenis`: `varchar(20)`, not null *(`masuk`, `keluar`, `kembali`, `rusak`, `koreksi`)*
- `jumlah`: `integer`, not null
- `stok_sebelum`: `integer unsigned`, not null
- `stok_sesudah`: `integer unsigned`, not null
- `user_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`)
- `catatan`: `text`, nullable
- `created_at`: `timestamp`, not null

---

## 3. Relasi Antar Tabel & Kardinalitas

- `platforms (1)` — `(N) merks` (`hasMany` / `belongsTo`)
- `merks (1)` — `(N) tipe_hps` (`hasMany` / `belongsTo`)
- `spareparts (M)` — `(N) tipe_hps` melalui `sparepart_tipe_hp` (`belongsToMany`)
- `users (1)` — `(N) servis` sebagai `pelanggan_id`, `teknisi_id`, `admin_penerima_id` (`hasMany` / `belongsTo`)
- `tipe_hps (1)` — `(N) servis` (`hasMany` / `belongsTo`)
- `servis (1)` — `(N) servis_parts` (`hasMany` / `belongsTo`)
- `spareparts (1)` — `(N) servis_parts` (`hasMany` / `belongsTo`)
- `servis (1)` — `(N) pembayarans` (`hasMany` / `belongsTo`)
- `users (1)` — `(N) pembayarans` sebagai `dicatat_oleh_id`
- `servis (1)` — `(N) laporan_kerusakans` (`hasMany` / `belongsTo`)
- `spareparts (1)` — `(N) laporan_kerusakans`
- `users (1)` — `(N) laporan_kerusakans` sebagai `teknisi_id` dan `dilabeli_oleh_id`
- `servis (1)` — `(N) servis_tahap_logs`
- `spareparts (1)` — `(N) mutasi_stoks`
- `servis (1)` — `(N) mutasi_stoks`

---

## 4. Tabel Pencocokan Aturan Alur Bisnis

| Aturan Alur Bisnis | Disimpan / Ditegakkan Di |
| --- | --- |
| Role `admin`, `teknisi`, `pelanggan`; jabatan teknisi `Junior/Senior/Master` | Spatie `roles` + `model_has_roles`; kolom `users.jabatan` (tanpa kolom `role`/`permission` di `users`) |
| Password sementara wajib diganti saat login pertama | Kolom `users.must_change_password` + Middleware `EnsurePasswordChanged` |
| Nomor WhatsApp wajib untuk akun pelanggan | Kolom `users.whatsapp` + Form Request (`RegisterPelangganRequest`, Manajemen Akun) |
| Kategori HP 3 tingkat; Merk bisa dinonaktifkan | Tabel `platforms` → `merks` (`merks.is_active`) → `tipe_hps` |
| Tracking Cepat Guest hanya kode service & tahap | Query public hanya memilih `kode_service` & `tahap` (mengabaikan `deleted_at`) |
| Urutan tahap utama & kembali ke Diagnosa (part tambahan / gagal QC) | Kolom `servis.tahap`, Service transisi tahap + `servis_tahap_logs` + `DB::transaction`/`lockForUpdate` |
| Hapus struk (soft delete) hanya Admin di Proses Diagnosa dengan alasan | `servis.deleted_at` (`SoftDeletes`), `servis.alasan_hapus`, `servis.dihapus_oleh_id`, Policy + pengecekan `tahap === 'diagnosa'` |
| Persetujuan Admin & Pelanggan + Diwakilkan Admin | `servis.keputusan_admin`, `keputusan_pelanggan`, `diwakilkan_admin` + Policy/Service |
| Syarat masuk Perbaikan (DP diterima jika wajib + semua part sudah dikeluarkan) | Pengecekan atomik di Service dalam `DB::transaction` + `lockForUpdate` terhadap `servis.status_pembayaran` & `servis_parts.status_stok` |
| Pelanggan tidak bisa batal setelah bayar DP | Pengecekan `servis.status_pembayaran !== 'dp'` & `pembayarans` di Service/Policy |
| Pembatalan Admin mengembalikan DP & tidak masuk keuntungan/kerugian | `pembayarans` (`jenis = 'refund_dp'`), `servis.dibatalkan_oleh = 'admin'`, filter query laporan |
| Pembatalan Pelanggan dengan biaya diagnosa dibagi sesuai komisi | `servis.biaya_diagnosa`, `pembayarans` (`jenis = 'biaya_diagnosa'`), snapshot komisi pada `servis` |
| Laporan kerusakan memakai harga beli, label dikunci setelah Selesai | `laporan_kerusakans.harga_beli_snapshot`, `label`, `servis.tahap !== 'selesai'` di Policy/Service |
| Part rusak tidak kembali ke stok siap jual; part batal layak kembali ke stok | `servis_parts.status_stok` (`dikembalikan` vs `rusak`) + `mutasi_stoks` dalam `DB::transaction` + `lockForUpdate` |
| Garansi dihitung sejak unit diserahkan | `servis.garansi_nilai`, `garansi_satuan`, `garansi_mulai_at` |
| Sisa potongan teknisi dibawa ke servis selesai berikutnya | `users.sisa_potongan` + `servis.potongan_sisa_lama` & `servis.sisa_potongan_baru` |
| Hak lihat per tahap & privasi harga beli antar teknisi | Policy & View/Resource Transformer (kolom sensitif tidak dikirim ke view/API peran yang tidak berhak) |

---

## 5. Data yang Harus Disalin (Snapshot) & Riwayat yang Disimpan

1. **Snapshot saat Pembuatan Servis (`servis`):**
   - Menyalin seluruh persentase dari `pengaturan_persentases`: `persentase_jasa_snapshot`, `komisi_teknisi_snapshot`, `komisi_layanan_snapshot`, serta porsi `kr_teknisi_snapshot`/`kr_layanan_snapshot`, `kb_teknisi_snapshot`/`kb_layanan_snapshot`, `kk_teknisi_snapshot`/`kk_layanan_snapshot`. Perubahan pengaturan oleh Admin tidak memengaruhi servis yang sudah ada.
2. **Snapshot pada Item Part Servis (`servis_parts`):**
   - Menyalin `nama_part_snapshot`, `harga_beli_snapshot`, dan `harga_jual_snapshot` dari `spareparts` agar perubahan harga master sparepart di kemudian hari tidak mengubah tagihan maupun hitungan modal servis lama.
3. **Snapshot pada Laporan Kerusakan (`laporan_kerusakans`):**
   - Menyalin `harga_beli_snapshot`, `persen_teknisi_snapshot`, dan `persen_layanan_snapshot`, serta membekukan `nominal_teknisi` dan `nominal_layanan`.
4. **Pembekuan Keuangan (`servis`):**
   - Saat servis berstatus `selesai`, seluruh angka akhir (`total_part_jual`, `total_part_modal`, `biaya_jasa`, `total_tagihan`, `komisi_teknisi_bruto`, `tanggungan_kerusakan_teknisi`, `potongan_sisa_lama`, `komisi_teknisi_diterima`, `sisa_potongan_baru`, `tanggungan_kerusakan_layanan`, `hasil_layanan`, `keuangan_dibekukan_at`) dibekukan.
5. **Riwayat Audit:**
   - `pembayarans`: mencatat setiap pembayaran DP, pelunasan, biaya diagnosa, dan pengembalian DP.
   - `servis_tahap_logs`: mencatat setiap perubahan tahap, gagal QC, pengajuan part tambahan, dan pembatalan.
   - `mutasi_stoks`: mencatat setiap pergerakan stok keluar, kembali, rusak, dan penambahan stok.

---

## 6. Daftar Model, Factory, dan Seeder yang Dibutuhkan

### Models (`app/Models/`):
- `User` *(sudah ada)*
- `PengaturanPersentase`
- `Platform`
- `Merk`
- `TipeHp`
- `Sparepart` *(dengan `SoftDeletes`)*
- `Servis` *(dengan `SoftDeletes` + Enum casts untuk `tahap`, `status_pembayaran`, `kategori`, dll.)*
- `ServisPart`
- `Pembayaran`
- `LaporanKerusakan`
- `ServisTahapLog`
- `MutasiStok`
*(Tabel pivot `sparepart_tipe_hp` dan tabel bawaan Spatie/Laravel tidak dibuatkan model sendiri.)*

### Factories (`database/factories/`):
- `UserFactory` *(sudah ada, perlu tambah state jabatan teknisi jika diperlukan)*
- `PlatformFactory`, `MerkFactory`, `TipeHpFactory`
- `SparepartFactory`
- `ServisFactory` *(dengan state tahap: `diagnosa()`, `persetujuan()`, `perbaikan()`, `qc()`, `penyerahan()`, `selesai()`, `batal()`)*
- `ServisPartFactory`, `PembayaranFactory`, `LaporanKerusakanFactory`

### Seeders (`database/seeders/`):
- **Seeder Wajib (aman dijalankan berulang, tidak menimpa data yang diubah):**
  - `RolePermissionSeeder` *(sudah ada)*
  - `AdminAwalSeeder` *(sudah ada)*
  - `PengaturanPersentaseSeeder` *(membuat baris awal `35%`, `75/25`, `KR 20/80`, `KB 50/50`, `KK 0/100` hanya jika tabel masih kosong)*
  - `PlatformSeeder` *(opsional wajib: `Android`, `iOS` dengan `firstOrCreate`)*
- **Seeder Demo (khusus lokal/testing, tidak dipanggil otomatis dari `DatabaseSeeder` produksi):**
  - `DemoDataSeeder` *(contoh akun teknisi/pelanggan, merk/tipe HP, sparepart, dan contoh transaksi servis)*

---

## 7. Urutan Migration & Tahap Pembuatannya

1. **Tahap 1–3 *(Sudah Ada)*:**
   - `0001_01_01_000000_create_users_table`
   - `0001_01_01_000001_create_cache_table`
   - `0001_01_01_000002_create_jobs_table`
   - `2026_12_01_000001_add_whatsapp_and_must_change_password_to_users_table`
   - `2026_12_01_035336_create_permission_tables`
2. **Tahap 4B / Tahap 5 (Manajemen Akun & Pengaturan Persentase):**
   - `add_jabatan_and_sisa_potongan_to_users_table`
   - `create_pengaturan_persentases_table`
3. **Tahap 5 / Tahap 6 (Master Kategori HP & Stok Sparepart):**
   - `create_platforms_table`
   - `create_merks_table`
   - `create_tipe_hps_table`
   - `create_spareparts_table`
   - `create_sparepart_tipe_hp_table`
   - `create_mutasi_stoks_table`
4. **Tahap 6–7 (Penerimaan Servis, Tracking Cepat, & Diagnosa):**
   - `create_servis_table`
   - `create_servis_parts_table`
   - `create_servis_tahap_logs_table`
5. **Tahap 8–10 (Persetujuan, Pembayaran, Kerusakan, QC, & Selesai):**
   - `create_pembayarans_table`
   - `create_laporan_kerusakans_table`

---

## 8. Hal yang Belum Jelas — Pertanyaan untuk Anda

Sebelum kita masuk ke migration dan implementasi backend, mohon konfirmasi hal-hal berikut:

1. **Penentuan Nominal DP Wajib saat Diagnosa:** Apakah nominal DP wajib diisi bebas oleh Teknisi (sesuai desain `teknisi_diagnosa`), atau dihitung otomatis dari persentase tertentu (misalnya 50% seperti tampilan `admin_persetujuan`)?
2. **Biaya Jasa jika Servis Tanpa Sparepart (`Tidak Membutuhkan Part`):** Rumus di `docs/alur-bisnis.md` adalah `Jasa = Total harga jual part disetujui × Persentase jasa`. Jika servis tidak menggunakan sparepart sama sekali, apakah biaya jasa otomatis `Rp0` atau ada input biaya jasa manual?
3. **Pembulatan Biaya Jasa:** Kita sudah menetapkan pembulatan integer rupiah ke terdekat (`0,5` ke atas) dan untuk komisi/kerusakan: *hitung bagian teknisi dulu, layanan = total - teknisi*. Apakah perhitungan `Biaya Jasa = Total part × Persentase jasa` juga memakai pembulatan ke rupiah terdekat (`0,5` ke atas)?
4. **Alur Input Part Tambahan:** Saat Teknisi mengajukan part tambahan di tahap Perbaikan dan servis kembali ke Diagnosa → Persetujuan, apakah Teknisi langsung mengisi part tambahannya saat mengajukan (lalu ditinjau di Diagnosa/Persetujuan), atau hanya menekan tombol kembali ke Diagnosa lalu mengisi part tambahan pada form Diagnosa?
5. **Checklist QC:** Apakah daftar 6 poin checklist QC bersifat tetap di aplikasi/view, atau perlu disimpan per poin di database?
6. **Penolakan Unit di Penerimaan:** Jika Admin menolak HP saat penerimaan (karena tipe tidak terdaftar atau sparepart kosong), apakah cukup tidak membuat data servis sama sekali, atau perlu disimpan log penolakannya?
