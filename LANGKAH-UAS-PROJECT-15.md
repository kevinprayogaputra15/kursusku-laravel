# KursusKu — UAS Project Akhir 15 (Role Admin/Operator + Registrasi Publik Visitor)

Lanjutan dari proyek login/Profil Saya. Hasil akhir:

1. **Role Admin & Operator** dengan hak akses berbeda pada route, tombol, dan aksi CRUD.
2. **Halaman pendaftaran publik** `/daftar` (tanpa login) → Participant + Enrollment, tervalidasi di server,
   tanpa duplikasi, dengan upload foto dan default avatar.

## Hak akses

| Fitur | Visitor | Operator | Admin |
| --- | :-: | :-: | :-: |
| Form pendaftaran publik `/daftar` | ✔ | ✔ | ✔ |
| Dashboard (tampilan berbeda) | ✘ | ✔ (Menu Operator) | ✔ (Menu Admin) |
| Lihat Course (index/detail) | ✘ | ✔ | ✔ |
| Tambah / Edit / Hapus Course | ✘ | ✘ (403) | ✔ |
| Lihat data Participant + foto | ✘ | ✔ | ✔ |
| Edit Participant / ganti foto | ✘ | ✔ | ✔ |
| Hapus Participant | ✘ | ✘ (403) | ✔ |
| Input Enrollment (staf) & laporan | ✘ | ✔ | ✔ |
| Hapus Enrollment | ✘ | ✘ (403) | ✔ |

Akun bawaan (dibuat seeder):

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@kursusku.test | Admin12345 |
| Operator | operator@kursusku.test | Operator12345 |

## Langkah pemasangan (Laragon / Windows)

### Langkah 0 — Amankan titik awal
```
cd C:\laragon\www\kursusku-laravel
git add .
git commit -m "chore: checkpoint sebelum UAS 15"
```

### Langkah 1 — Timpa file
1. Hentikan `composer run dev` / `php artisan serve` bila sedang jalan.
2. Ekstrak zip ini **langsung ke folder proyek** (folder yang berisi file `artisan`). Pilih **Replace / Timpa**.
3. Buka terminal **di folder proyek**.

### Langkah 2 — Bersihkan cache
```
php artisan optimize:clear
```

### Langkah 3 — Migrasi (2 migrasi baru, JANGAN pakai `migrate:fresh`)
```
php artisan migrate
```
- `add_photo_to_participants_table` → kolom `photo` di tabel participants.
- `set_admin_operator_roles_on_users_table` → role lama `user` menjadi `operator`.

### Langkah 4 — Buat akun Admin & Operator
```
php artisan db:seed --class=UserSeeder
```
(Aman diulang. Data course/participant lama tidak berubah.)

### Langkah 5 — Tautan penyimpanan foto
```
php artisan storage:link
```
Jika muncul error "link already exists", hapus dulu folder/shortcut `public\storage` lalu ulangi.

### Langkah 6 — (Opsional) Data contoh
```
php artisan db:seed --class=CourseSeeder
php artisan db:seed --class=ParticipantSeeder
```
Pastikan minimal ada 1 course berstatus **open** dan 1 berstatus **closed** untuk pengujian.

### Langkah 7 — Cek route & jalankan tes
```
php artisan route:list --name=registration
php artisan route:list --name=courses
php artisan test
```
Tes baru: `RoleAuthorizationTest` dan `PublicRegistrationTest`
(butuh ekstensi PHP **GD** aktif untuk upload gambar palsu; di Laragon biasanya sudah aktif).

### Langkah 8 — Jalankan aplikasi
```
php artisan serve
```
atau buka `http://kursusku-laravel.test` (auto virtual host Laragon). Tidak perlu `npm run build`
(JS Ajax cek kursi sudah ada di build lama).

### Langkah 9 — Uji manual (tabel pengujian soal)

| # | Pengujian | Cara | Hasil yang diharapkan |
| - | --- | --- | --- |
| 1 | Visitor membuka form | Buka `/daftar` saat belum login | Berhasil |
| 2 | Daftar course open | Isi form lengkap → Daftar | Berhasil, pesan sukses |
| 3 | Course closed | Paksa kirim course closed (atau ubah status lalu coba) | Ditolak |
| 4 | Email baru | Daftar dengan email belum ada | Participant baru dibuat |
| 5 | Email lama | Daftar lagi dengan email yang sama, course berbeda | Participant lama dipakai |
| 6 | Course sama 2× | Daftar email & course yang sama | Ditolak |
| 7 | Upload JPG/PNG | Pilih foto gambar | Berhasil |
| 8 | Bukan gambar | Pilih PDF/DOCX | Ditolak |
| 9 | Ganti foto | Login → Participant → Edit / Foto | Foto baru tampil |
| 10 | Tanpa foto | Participant tanpa foto | Default avatar tampil |
| 11 | Admin buka Participant | Login admin → menu Participant | Foto tampil |

Uji role:
- Login **operator** → coba buka `/courses/create` → harus **403**; tombol Tambah/Edit/Hapus Course tidak muncul.
- Login **admin** → semua tombol CRUD muncul dan berfungsi.

### Langkah 10 — Bukti & upload GitHub
1. Ambil screenshot ke folder `evidence/uas-15/` (dashboard admin, dashboard operator, 403 operator,
   form /daftar, error validasi, hasil sukses, halaman Participant dengan foto & default avatar, hasil `php artisan test`).
2. Upload:
```
git add .
git commit -m "feat: UAS 15 role admin/operator dan registrasi publik"
git push
```

## Daftar file

| File | Status |
| --- | --- |
| `database/migrations/2026_12_03_000001_add_photo_to_participants_table.php` | baru |
| `database/migrations/2026_12_03_000002_set_admin_operator_roles_on_users_table.php` | baru |
| `app/Http/Middleware/EnsureUserHasRole.php` | baru (alias `role`) |
| `bootstrap/app.php` | timpa (alias middleware, redirect ke dashboard) |
| `app/Models/User.php`, `Participant.php` | timpa (role helper, initials, photo_url) |
| `app/Http/Controllers/PublicRegistrationController.php` | baru |
| `app/Http/Requests/PublicRegistrationRequest.php` | baru |
| `app/Http/Controllers/ParticipantController.php` | baru |
| `app/Http/Controllers/EnrollmentController.php`, `DashboardController.php`, `Auth/LoginController.php` | timpa |
| `routes/web.php` | timpa |
| `resources/views/registration/create.blade.php` | baru |
| `resources/views/participants/{index,show,edit}.blade.php` | baru |
| `resources/views/dashboard/{admin,operator,_shared}.blade.php` | baru (menggantikan `dashboard.blade.php`) |
| `resources/views/components/participant-photo.blade.php` | baru |
| `resources/views/partials/navbar.blade.php`, `home.blade.php`, `courses/*`, `enrollments/index.blade.php` | timpa |
| `public/images/default-avatar.svg` | baru |
| `database/seeders/UserSeeder.php`, `AdminUserSeeder.php`, `DatabaseSeeder.php`, `database/factories/UserFactory.php` | timpa |
| `tests/Feature/RoleAuthorizationTest.php`, `PublicRegistrationTest.php` | baru |
| `tests/Feature/AuthTest.php`, `CourseCrudTest.php`, `CourseSearchTest.php` | timpa (login sebagai admin) |

## Catatan keamanan singkat
- Validasi di server (FormRequest), bukan hanya atribut HTML `required`.
- Foto dibatasi `jpg,jpeg,png,webp` maks. 2 MB dan disimpan dengan nama acak di `storage/app/public/participants`.
- Visitor **tidak bisa** mengganti foto/nama Participant lama lewat form publik (mencegah penyalahgunaan email orang lain);
  penggantian foto hanya lewat staf (admin/operator).
- Ada pengaman unique `(participant_id, course_id)` di database, kuota course dicek, dan form dibatasi `throttle`.

## Troubleshooting
| Masalah | Solusi |
| --- | --- |
| Foto tidak tampil (ikon rusak) | Jalankan `php artisan storage:link`; pastikan akses lewat host yang sama dengan `APP_URL`. |
| Operator masih bisa lihat tombol admin | `php artisan optimize:clear` lalu `php artisan view:clear`. |
| 403 untuk akun lama | Jalankan `php artisan db:seed --class=UserSeeder` atau set role lewat tinker: `User::where('email','...')->update(['role'=>'admin'])`. |
| Tes upload gagal "GD extension" | Aktifkan `extension=gd` di php.ini Laragon, restart. |
