# LabInventory — Sistem Manajemen Inventaris Laboratorium

Repositori praktikum mata kuliah **Konstruksi dan Evolusi Perangkat Lunak (KEPL) 2026**.

## Identitas Mahasiswa
- **Nama**: Danny Setiawan
- **NIM**: 24/541304/SV/24894
- **Kelas**: AA
- **Program Studi**: D-IV Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi UGM
- **Dosen Pengampu**: Galih Malela Damaraji, S.Pd., M.Eng.

## Deskripsi Proyek
**LabInventory** adalah aplikasi web berbasis Laravel untuk mengelola pencatatan inventaris peralatan laboratorium secara terstruktur. Proyek ini dikembangkan secara bertahap mengikuti praktik *Software Construction & Evolution*:
- Manajemen repositori dengan **Git Flow** (`main`, `dev`, `feature/*`) dan *branch protection*.
- Standar pesan komit menggunakan **Conventional Commits**.
- Otomasi *Continuous Integration* (CI) melalui **GitHub Actions**.

## Menjalankan Secara Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Pengujian
```bash
php artisan test
./vendor/bin/pint --test
```
