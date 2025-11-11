# 📅 Fungsi `date()` dalam PHP

## 🧩 Deskripsi
Fungsi `date()` di PHP digunakan untuk menampilkan **tanggal dan waktu** sesuai dengan format yang diinginkan.  
Fungsi ini membaca **waktu dari server** dan mengembalikannya sebagai string.

---

## 🧠 Sintaks
```php
date(format, timestamp);
```

- **format** → pola tampilan tanggal/waktu yang ingin digunakan (wajib).
- **timestamp** → waktu dalam bentuk *Unix timestamp* (opsional).  
  Jika tidak diisi, PHP akan otomatis menggunakan waktu **sekarang** (`time()`).

---

## 📘 Contoh Dasar
```php
<?php
echo date("d/m/Y");      // 04/11/2025
echo "<br>";
echo date("d F Y");      // 04 November 2025
echo "<br>";
echo date("H:i:s");      // 16:32:10
?>
```

---

## 🗓️ Tabel Format Umum

| Karakter | Keterangan | Contoh |
|-----------|-------------|---------|
| `d` | Hari dalam 2 digit | 01–31 |
| `D` | Nama hari singkat | Mon, Tue |
| `l` (huruf L kecil) | Nama hari penuh | Monday |
| `m` | Nomor bulan (2 digit) | 01–12 |
| `M` | Nama bulan singkat | Jan–Dec |
| `F` | Nama bulan lengkap | January–December |
| `y` | Tahun 2 digit | 25 |
| `Y` | Tahun 4 digit | 2025 |
| `H` | Jam (24 jam) | 00–23 |
| `h` | Jam (12 jam) | 01–12 |
| `i` | Menit | 00–59 |
| `s` | Detik | 00–59 |
| `a` | am / pm (huruf kecil) | am |
| `A` | AM / PM (huruf besar) | PM |

---

## 💡 Contoh Format Lengkap
```php
<?php
echo "Sekarang: " . date("l, d F Y - H:i:s A");
?>
```

**Output:**
```
Selasa, 04 November 2025 - 16:45:22 PM
```

---

## 🇮🇩 Format Bahasa Indonesia (Manual)
Secara default, PHP menampilkan nama hari dan bulan dalam bahasa Inggris.  
Untuk menampilkannya dalam **bahasa Indonesia**, gunakan array penerjemah:

```php
<?php
$bulan = [
  'January'=>'Januari','February'=>'Februari','March'=>'Maret',
  'April'=>'April','May'=>'Mei','June'=>'Juni','July'=>'Juli',
  'August'=>'Agustus','September'=>'September',
  'October'=>'Oktober','November'=>'November','December'=>'Desember'
];

$hari = [
  'Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa',
  'Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'
];

echo $hari[date("l")] . ", " . date("d ") . $bulan[date("F")] . date(" Y");
?>
```

**Output:**
```
Selasa, 04 November 2025
```

---

## 🕓 Mengatur Zona Waktu
Agar waktu sesuai lokasi Indonesia:
```php
<?php
date_default_timezone_set("Asia/Jakarta");
echo date("H:i:s");
?>
```

---

## 🧰 Contoh Penggunaan dalam Aplikasi
**Menampilkan tanggal update terakhir pada katalog produk:**
```php
<p>Terakhir diperbarui: <strong><?php echo date("d F Y, H:i"); ?></strong></p>
```

**Output:**
```
Terakhir diperbarui: 04 November 2025, 16:45
```

---

## 📎 Catatan
- Jika ingin hasil dinamis sesuai pengguna global, pertimbangkan menggunakan `setlocale()` dan `strftime()` (untuk bahasa lokal).
- Fungsi `date()` **menggunakan waktu server**, jadi pastikan konfigurasi waktu server sudah benar.

---

## 🧭 Referensi
- [PHP Manual – date()](https://www.php.net/manual/en/function.date.php)  
- [W3Schools – PHP Date/Time Functions](https://www.w3schools.com/php/php_date.asp)
