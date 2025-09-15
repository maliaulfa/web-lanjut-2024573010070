# Laporan Modul 1: Perkenalan Laravel
**Mata Kuliah:** Workshop Web Lanjut   
**Nama:** Malia Ulfa   
**NIM:** 2024573010070   
**Kelas:** TI 2C

---

## Abstrak 
Laporan ini membahas framework Laravel sebagai salah satu framework PHP modern berbasis MVC. Tujuan laporan adalah memperkenalkan konsep dasar Laravel, struktur project, komponen utama, serta alur kerja MVC. Dengan laporan ini diharapkan mahasiswa mampu memahami gambaran awal penggunaan Laravel.

---

## 1. Pendahuluan
**Apa itu laravel?**
 Laravel adalah framework web PHP yang bersifat open-source berbasis arsitektur MVC (Model-View-Controller). Framework ini menyediakan sintaks yang elegan dan fitur lengkap sehingga memudahkan pengembangan aplikasi web.  

**Karakteristik utama laravel:**
- MVC(*Model-View-Controller*): Memisahkan logika aplikasi (controller), data (model), dan tampilan (view).  
- Opinionated framework: Menyediakan aturan/pola baku agar pengembangan lebih terstruktur.  
- Ekosistem lengkap: Mendukung database migration, ORM, templating engine, autentikasi, testing, dan banyak fitur modern lainnya.  

**Untuk jenis aplikasi apa Laravel cocok?**
Laravel cocok untuk membangun aplikasi web modern, seperti:  
- Sistem informasi akademik  
- E-commerce / toko online  
- Aplikasi API backend  
- Aplikasi dengan autentikasi pengguna dan manajemen data kompleks 

---

## 2. Komponen Utama Laravel (ringkas)
Tuliskan penjelasan singkat (1–3 kalimat) untuk tiap komponen berikut:
- Blade (templating): Engine templating untuk membuat tampilan web dengan sintaks sederhana dan mendukung layouting.  
- Eloquent (ORM): Menghubungkan model dengan tabel database sehingga query dapat ditulis dengan sintaks PHP yang mudah dipahami.  
- Routing: Menentukan URL aplikasi dan aksi (controller/function) yang dijalankan ketika URL diakses.  
- Controllers: Tempat menulis logika aplikasi untuk mengatur interaksi antara model dan view.  
- Migrations & Seeders: Mengatur skema database dari waktu ke waktu serta menyediakan data awal.  
- Artisan CLI: Command Line Interface bawaan Laravel untuk perintah otomatis seperti `serve`, `make:model`, `migrate`, dll.  
- Testing (PHPUnit): Framework bawaan untuk menulis dan menjalankan unit test agar aplikasi tetap stabil.  
- Middleware: Lapisan pengaman untuk memproses request sebelum diteruskan ke controller.

---

## 3. Berikan penjelasan untuk setiap folder dan files yang ada didalam struktur sebuah project laravel.
- app/ → Kode utama aplikasi (Models, Controllers, Middleware).  
- bootstrap/ → File inisialisasi framework.  
- config/ → Konfigurasi aplikasi (database, cache, session, mail, dll).  
- database/ → Berisi migration, seeder, dan factory.  
- public/ → Folder yang dapat diakses browser, berisi `index.php` dan asset publik.  
- resources/ → File view (Blade), CSS, JS, dan file bahasa.  
- routes/ → Berisi definisi route (`web.php`, `api.php`).  
- storage/ → Menyimpan log, cache, file upload, dan session.. 
- tests/ → Menyimpan file untuk unit testing.  
- vendor/ → Berisi semua dependency dari Composer.  
- .env → File konfigurasi environment seperti database, app key, dll.  
- artisan → File CLI Laravel untuk menjalankan berbagai perintah. 

---

## 4. Diagram MVC dan Cara kerjanya
![Diagram mVC](./gambar/DiagramMVC.png)

**Penjelasan alur MVC:**  
1. *User* mengirim request melalui browser.  
2. *Routing* menentukan controller mana yang dipanggil.  
3. *Controller* memproses request d
an memanggil *Model* untuk mengakses database.  
4. *Model* mengirim data kembali ke controller.  
5. **Controller* meneruskan data ke *View*.  
6. *View* menampilkan data ke user melalui browser.  

---

## 6. Kelebihan & Kekurangan (refleksi singkat)
**Kelebihan Laravel:**  
- Sintaks mudah dipahami dan elegan.  
- Dokumentasi lengkap dan komunitas besar.  
- Mendukung banyak fitur modern secara bawaan (auth, ORM, templating, migration, testing).  
- Arsitektur MVC yang terstruktur dan rapi.  

**Kekurangan / Tantangan bagi pemula:**  
- Cukup berat untuk aplikasi sederhana.  
- Membutuhkan pemahaman PHP modern dan OOP.  
- Bagi pemula, butuh waktu untuk memahami alur MVC sepenuhnya. 

---

## 7. Referensi
- Dokumentasi Resmi Laravel — https://laravel.com/docs  
- Sanjaya, R. *Framework Laravel: Belajar Cepat Web Programming* — https://books.google.com/  
- Ulas.in: *Mengenal Laravel dan Cara Kerjanya* — https://www.ulas.in/komputer/mengenal-laravel  


---