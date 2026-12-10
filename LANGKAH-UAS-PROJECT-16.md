# UAS Project Akhir 16 - KursusKu (Audit Log, Foto Course, Analytics)

Melanjutkan proyek `kursusku-laravel` (Bootstrap tema gelap, role Admin/Operator).

## 0. Persiapan
1. Jalankan Laragon (Apache/Nginx + MySQL), buka folder proyek di VS Code.
2. Pastikan `.env` mengarah ke database `kursusku-laravel`. Cadangkan database lebih dulu (phpMyAdmin > Export).
3. Salin semua file dari paket ini ke folder proyek (timpa file yang sama).

## 1. Perintah yang dijalankan
```bash
php artisan migrate          # membuat tabel activity_logs + kolom courses.image
php artisan storage:link     # agar foto di storage/app/public tampil di browser
php artisan optimize:clear
php artisan test --filter=Uas16Test
```
Migration baru (migration lama tidak diubah):
- `2026_12_08_000001_create_activity_logs_table.php`
- `2026_12_08_000002_add_image_to_courses_table.php`

## 2. Fitur 1 - Audit Log
| Bagian | File |
|---|---|
| Model | `app/Models/ActivityLog.php` |
| Pencatat (helper) | `app/Services/ActivityLogger.php` -> `ActivityLogger::log('CREATE', 'Course', $id, 'deskripsi')` |
| Controller halaman log | `app/Http/Controllers/ActivityLogController.php` (filter action, module, user, tanggal, paginate 15) |
| Route | `GET /admin/activity-logs` (`auth` + `role:admin`) di `routes/web.php` |
| View | `resources/views/admin/activity-logs/index.blade.php` |
| Menu | tautan "Audit Log" di `partials/navbar.blade.php` (hanya Admin) |

Log dicatat SETELAH aksi berhasil pada: `CourseController` (store/update/destroy), `ParticipantController` (update/destroy), `EnrollmentController` (store/destroy) dan pendaftaran publik (user_id kosong = visitor).
Operator mencatat log lewat aksi yang memang boleh ia lakukan (tambah Enrollment, edit Participant); halaman log sendiri 403 untuk Operator.

## 3. Fitur 2 - Foto Course
- Kolom `image` (nullable) + `fillable` di model `Course`; accessor `image_url` (memakai `public/images/default-course.svg` bila belum ada foto).
- Validasi di `StoreCourseRequest` / `UpdateCourseRequest`: `image`, `mimes:jpg,jpeg,png,webp`, `max:2048` (2 MB).
- `CourseController`: simpan ke disk `public` folder `courses`; ganti foto -> file lama dihapus setelah update sukses; hapus Course -> file foto ikut dihapus; edit tanpa pilih foto -> foto lama tetap. Ada opsi centang "Hapus foto saat ini".
- Form tambah/edit: `enctype="multipart/form-data"`, preview foto (lama/baru).
- Tampil di: daftar Course (thumbnail), halaman detail (foto besar), dan katalog Beranda (kartu Course open + tombol Daftar).

## 4. Fitur 3 - Advanced Analytics
`app/Services/DashboardAnalytics.php` (semua dari query COUNT/GROUP BY/ORDER BY), tampil di dashboard Admin dan Operator (`dashboard/_analytics.blade.php`).
- 4 KPI: Total Enrollment, Course Paling Diminati, Rata-rata Enrollment/Course, Pemakaian Total Kuota (total enrollment / jumlah semua kuota).
- Grafik 1 (bar): Enrollment per Course (maks. 8 teratas, urut terbesar).
- Grafik 2 (garis): Trend Enrollment 6 bulan terakhir, urut bulan terlama -> terbaru.
- Library: Chart.js 4.4.7 via CDN jsDelivr (perlu internet saat demo).

## 5. Pengujian manual (sesuai tabel di dokumen)
| Pengujian | Hasil |
|---|---|
| Admin membuat Course | Audit CREATE tercatat |
| Admin mengubah Participant / Course | Audit UPDATE tercatat |
| Admin menghapus data | Audit DELETE tercatat |
| Operator melakukan aktivitas | Nama Operator tercatat |
| Audit Log difilter | Data sesuai filter |
| Admin/Operator lihat course | Tampil kursus beserta foto & detail |
| Dashboard dibuka | KPI berasal dari database |
| Grafik pertama / kedua | Data sesuai database |
| Data database berubah | Dashboard ikut berubah |

Akun bawaan: `admin@kursusku.test / Admin12345`, `operator@kursusku.test / Operator12345`.
Tes otomatis: `php artisan test --filter=Uas16Test` (16 tes).

## 6. Pemeriksaan akhir & pengumpulan
```bash
php artisan migrate:status
php artisan route:list
git add .
git commit -m "UAS Project Akhir 16: audit log, foto course, analytics dashboard"
git push
```
Batas pengumpulan 10 Desember 2026 pukul 23.59, wajib push ke GitHub masing-masing, dan video demo maksimal 5 menit (urutan demo ada di panduan PDF).
