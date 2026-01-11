# 🏥 RS Mini — Sistem Informasi Rumah Sakit (Mini Project)

Mini project **Laravel + Tailwind CSS v4 + DaisyUI** dengan **Login + Dashboard** sebagai fondasi untuk pengembangan modul rumah sakit (Pasien, Dokter, Poli, Kunjungan, Rekam Medis, dll).

---

## ✨ Fitur
- ✅ Login (Laravel session auth)
- ✅ Remember me
- ✅ Throttle login (5x percobaan / menit per email + IP)
- ✅ UI modern dengan DaisyUI (Login & Dashboard)
- ✅ Seeder akun demo admin

---

## 🧰 Tech Stack
- **Backend:** Laravel
- **Frontend:** Tailwind CSS v4 + DaisyUI
- **Bundler:** Vite

---

## ✅ Requirements
Pastikan sudah terinstall:
- **PHP >= 8.2**
- **Composer**
- **Node.js >= 18** (disarankan 20) + npm
- Database (pilih salah satu): **MySQL / PostgreSQL / SQLite**

Cek versi:
```bash
php -v
composer -V
node -v
npm -v
```

---

## 🚀 Cara Menjalankan (Clone → Install → Run)

### 1) Clone repository
```bash
git clone <URL_REPO_KAMU> rs-mini
cd rs-mini
```
> Ganti `<URL_REPO_KAMU>` dengan URL repository GitHub kamu.

---

### 2) Install dependency backend (PHP)
```bash
composer install
```

Jika ada masalah autoload:
```bash
composer dump-autoload
```

---

### 3) Setup environment
Buat file `.env` dari `.env.example`, lalu generate app key:

**macOS / Linux / Git Bash**
```bash
cp .env.example .env
php artisan key:generate
```

**Windows PowerShell**
```powershell
Copy-Item .env.example .env
php artisan key:generate
```

---

### 4) Setup Database (pilih salah satu)

#### ✅ Opsi A — SQLite (Paling gampang untuk clone & run)
Buat file SQLite:

**Windows PowerShell**
```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

**macOS / Linux**
```bash
touch database/database.sqlite
```

Edit `.env`:
```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Migrasi + seed akun demo:
```bash
php artisan migrate --seed
```

---

#### ✅ Opsi B — MySQL / MariaDB
Buat database kosong (contoh: `rs_mini`), lalu edit `.env`:
```env
APP_NAME="RS Mini"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rs_mini
DB_USERNAME=root
DB_PASSWORD=
```

Migrasi + seed:
```bash
php artisan migrate --seed
```

---

#### ✅ Opsi C — PostgreSQL
Buat database kosong (contoh: `rs_mini`), lalu edit `.env`:
```env
APP_NAME="RS Mini"
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=rs_mini
DB_USERNAME=postgres
DB_PASSWORD=
```

Migrasi + seed:
```bash
php artisan migrate --seed
```

---

### 5) Install dependency frontend (Node)
```bash
npm install
```

---

### 6) Jalankan Vite (WAJIB agar Tailwind/DaisyUI tampil)
```bash
npm run dev
```
> Biarkan terminal ini tetap berjalan selama development.

---

### 7) Jalankan Laravel server
Buka terminal baru:
```bash
php artisan serve
```

Akses:
- Login: `http://localhost:8000/login`
- Dashboard: `http://localhost:8000/dashboard`

---

## 👤 Akun Demo
Seeder otomatis membuat akun dokter:
- Email: `doctor@rs.test`
- Password: `password`

Seeder otomatis membuat akun apoteker:
- Email: `pharmacist@rs.test`
- Password: `password`

---

## 🧯 Troubleshooting

### UI polos / DaisyUI tidak muncul
1) Pastikan `npm run dev` masih berjalan  
2) Pastikan layout Blade memanggil Vite:
```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```
3) Clear cache Laravel:
```bash
php artisan optimize:clear
```

### Reset database dari nol
```bash
php artisan migrate:fresh --seed
```

### Port bentrok
```bash
php artisan serve --port=8081
```

---

## 📦 Build production (opsional)
```bash
npm run build
```

---

## 📜 License
MIT
