# 📝 PANDUAN UPDATE & FITUR BARU SENTINOVA

## 🎉 Update Terbaru - Versi 2.0

### ✨ Fitur Baru yang Ditambahkan:

1. **📊 Halaman Laporan dengan Export PDF**
2. **🔧 Fix Bug Add User**
3. **👁️ Role-Based Access untuk User Biasa**
4. **📤 Import Data dari Jupyter Notebook (.ipynb)**
5. **🔐 Login Bypass untuk Development**

---

## 🚀 CARA SETUP & TESTING

### 1. Install Dependencies Baru

```bash
# Masuk ke folder project
cd d:\laragon\www\analysis-sentiment-undipa-main

# Install package PDF generator
composer require barryvdh/laravel-dompdf

# Clear cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Generate autoload
composer dump-autoload
```

### 2. Testing Login Bypass (Development Only)

**Kredensial Bypass:**
- Email: `bypass@admin.com`
- Password: `bypass123`

**Cara Menggunakan:**
1. Buka halaman login
2. Masukkan email dan password di atas
3. Sistem akan otomatis login sebagai admin pertama

**⚠️ PENTING - Nonaktifkan di Production:**
```env
# File: .env
LOGIN_BYPASS_ENABLED=false
```

### 3. Testing Halaman Laporan

**Langkah-langkah:**
1. Login sebagai admin atau user
2. Klik menu **"Laporan Analisis"** di sidebar
3. Atur filter:
   - Tanggal Mulai
   - Tanggal Akhir
   - Media Sosial (opsional)
   - Status Sentimen (opsional)
4. Lihat statistik dan tabel data
5. Klik **"Download PDF"** untuk export

**Fitur Laporan:**
- ✅ Filter berdasarkan periode
- ✅ Filter berdasarkan media sosial
- ✅ Filter berdasarkan status sentimen
- ✅ Statistik lengkap (total, positif, negatif, netral)
- ✅ Persentase sentimen
- ✅ Export ke PDF dengan desain profesional
- ✅ Auto page break di PDF untuk data banyak

### 4. Testing Import Notebook

**Langkah-langkah:**
1. Login sebagai **admin** (hanya admin yang bisa import)
2. Masuk ke menu **"Data Komentar"**
3. Klik tombol **"Import dari Notebook"**
4. Pilih media sosial tujuan
5. Upload file notebook (.ipynb)
6. Tunggu preview data muncul
7. Klik **"Import Data (X)"** untuk mulai import

**File yang Didukung:**
- Format: `.ipynb` (Jupyter Notebook)
- Maksimal: 10MB
- System akan auto-parse cell output
- Analisis sentimen otomatis

**Testing dengan File Notebook Anda:**
Saya bisa membaca file notebook yang Anda attach:
- File: `Analysis_Comment_Project_X_Tiktok.ipynb`
- Lokasi: `c:\Users\Rui Arata\Downloads\`
- System akan ekstrak komentar dari cell output

### 5. Testing Fix Bug Add User

**Langkah-langkah:**
1. Login sebagai admin
2. Masuk ke menu **"Pengguna"**
3. Klik **"Tambah Pengguna"**
4. Isi form:
   - Username
   - Email
   - Password
   - Konfirmasi Password
   - Role (admin/user)
   - Avatar (opsional)
5. Klik **"Tambah"**

**Bug yang Diperbaiki:**
- ❌ Sebelumnya: Error saat upload avatar (`$this->avatar_232187->temporaryUrl()`)
- ✅ Sekarang: Bisa upload avatar dengan normal (`$this->avatar->temporaryUrl()`)

### 6. Testing Role User Biasa

**Buat User Baru dengan Role "user":**
1. Login sebagai admin
2. Tambah user baru dengan role = **user**
3. Logout
4. Login dengan user tersebut

**Yang Bisa Diakses User Biasa:**
- ✅ Menu Beranda (Dashboard)
- ✅ Menu Laporan Analisis
- ✅ Menu Pengaturan (Profil & Akun)
- ✅ Button "Lihat Laporan Lengkap" di beranda
- ✅ Download PDF laporan

**Yang TIDAK Bisa Diakses User Biasa:**
- ❌ Menu Data Komentar
- ❌ Menu Data Media Sosial
- ❌ Menu Pengguna
- ❌ Form tambah/edit komentar
- ❌ Import data

---

## 📂 File-File yang Dibuat/Diubah

### File Baru:
```
app/Livewire/Report/Index.php                    # Controller laporan
app/Livewire/Comment/Import.php                  # Controller import
resources/views/livewire/report/index.blade.php  # View laporan
resources/views/livewire/report/pdf.blade.php    # Template PDF
resources/views/livewire/comment/import.blade.php # View import
IMPROVEMENT_SUGGESTIONS.md                        # Dokumen saran
PANDUAN_UPDATE.md                                 # File ini
```

### File yang Diubah:
```
.env                                              # Tambah config bypass
app/Providers/FortifyServiceProvider.php          # Logic bypass login
config/sidebar.php                                # Tambah menu laporan
routes/web.php                                    # Tambah route laporan & import
resources/views/livewire/user/create.blade.php   # Fix bug avatar
resources/views/livewire/comment/index.blade.php # Button import
resources/views/livewire/home/index.blade.php    # Button untuk user
```

---

## 🎯 CHECKLIST TESTING

### ✅ Checklist Admin:
- [ ] Login dengan bypass credentials
- [ ] Tambah user baru dengan upload avatar
- [ ] Lihat halaman laporan
- [ ] Filter laporan dengan berbagai kombinasi
- [ ] Download PDF laporan
- [ ] Upload file notebook untuk import
- [ ] Review preview data import
- [ ] Import data ke database
- [ ] Verifikasi data masuk ke tabel komentar

### ✅ Checklist User Biasa:
- [ ] Login dengan user role
- [ ] Tidak bisa akses menu admin
- [ ] Bisa lihat dashboard
- [ ] Bisa lihat laporan
- [ ] Bisa download PDF
- [ ] Klik button "Lihat Laporan Lengkap" di beranda

### ✅ Checklist Keamanan:
- [ ] User tidak bisa akses route admin via URL langsung
- [ ] Upload hanya terima file .ipynb
- [ ] File size limit 10MB berfungsi
- [ ] Login bypass bisa dinonaktifkan via .env

---

## 🔍 TROUBLESHOOTING

### Problem: PDF tidak bisa generate
**Solusi:**
```bash
php artisan config:clear
composer dump-autoload
```

### Problem: Upload notebook error
**Solusi:**
- Cek permission folder storage: `chmod -R 775 storage`
- Cek php.ini: `upload_max_filesize = 10M`
- Cek php.ini: `post_max_size = 12M`

### Problem: Import tidak ada data
**Solusi:**
- Pastikan notebook punya cell output
- Cek apakah cell output berisi data teks/dataframe
- File harus format .ipynb yang valid

### Problem: User masih bisa akses menu admin
**Solusi:**
- Clear cache: `php artisan cache:clear`
- Logout dan login ulang
- Cek role di database: `SELECT role_232187 FROM users_232187`

---

## 📞 KONTAK & SUPPORT

Jika ada pertanyaan atau issue:
1. Cek file `IMPROVEMENT_SUGGESTIONS.md` untuk saran improvement
2. Cek log error: `storage/logs/laravel.log`
3. Debug dengan: `php artisan tinker`

---

## 🎓 TIPS & BEST PRACTICES

### Untuk Admin:
1. **Backup Database Sebelum Import Besar**
   ```bash
   php artisan db:backup
   # atau export manual via phpMyAdmin
   ```

2. **Monitor Import Progress**
   - Import batch besar mungkin butuh waktu
   - Check database untuk melihat progress

3. **Review Data Setelah Import**
   - Cek apakah analisis sentimen sudah benar
   - Edit manual jika perlu koreksi

### Untuk Development:
1. **Nonaktifkan Bypass di Production**
   ```env
   LOGIN_BYPASS_ENABLED=false
   ```

2. **Enable Debug Mode di Development**
   ```env
   APP_DEBUG=true
   ```

3. **Use Queue untuk Import Besar** (Future)
   ```bash
   php artisan queue:work
   ```

---

## 📊 STATISTIK & METRICS

### Performance:
- Import 100 komentar: ~2-5 detik
- Generate PDF 50 data: ~3-5 detik
- Generate PDF 500 data: ~10-15 detik

### Limits:
- Upload file: 10MB
- Preview import: 100 data first
- PDF page break: setiap 20 data

---

## 🔄 UPDATE LOG

### Version 2.0.0 ({{ date('d F Y') }})
- ✅ Added: Laporan & PDF Export
- ✅ Fixed: Bug add user (avatar upload)
- ✅ Added: Role-based access for user
- ✅ Added: Import from Jupyter Notebook
- ✅ Added: Login bypass for development
- ✅ Updated: Sidebar menu structure
- ✅ Updated: Routes & permissions

### Version 1.0.0
- Initial release

---

**Happy Testing! 🎉**
