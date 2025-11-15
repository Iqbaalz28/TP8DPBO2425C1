# TP8DPBO2425C1
Ini adalah proyek aplikasi web sederhana yang dibangun menggunakan **PHP Native** dengan fokus pada penerapan pola arsitektur **Model-View-Controller (MVC)**. Aplikasi ini berfungsi sebagai sistem *Create, Read, Update, Delete* (CRUD) untuk mengelola data **Dosen (Lecturers)** dan **Jurusan (Departments)**. Tujuan utama dari proyek ini adalah untuk mempraktikkan refaktorisasi kode prosedural (spaghetti code) menjadi kode yang terstruktur, bersih, dan mudah dikelola (maintainable) dengan memisahkan logika bisnis, logika data, dan tampilan.

## 🙏🏻 Janji
Saya Iqbal Rizky Maulana dengan NIM 2408622 mengerjakan Tugas Praktikum 8 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## 📘 Fitur Utama
* **Data Dosen (Lecturers)**
    * Menampilkan semua data dosen.
    * Menambah data dosen baru.
    * Mengubah (edit) data dosen yang sudah ada.
    * Menghapus data dosen.
* **Data Jurusan (Departments)**
    * Menampilkan semua data jurusan.
    * Menambah data jurusan baru.
    * Mengubah (edit) data jurusan yang sudah ada.
    * Menghapus data jurusan.
* **Relasi Data**
    * Setiap Dosen terhubung dengan satu Jurusan (Relasi *Foreign Key*).
 
## 🗄️ Struktur Direktori
Struktur folder proyek ini dirancang untuk memisahkan tanggung jawab (Separation of Concerns) sesuai dengan pola MVC.
```
├───app
│   ├───Controllers
│   │       BaseController.php
│   │       DepartmentController.php
│   │       LecturerController.php
│   │       
│   ├───Database
│   │       tp_mvc25.sql
│   │       
│   ├───Models
│   │       DepartmentModel.php
│   │       LecturerModel.php
│   │       
│   └───Views
│       ├───department
│       │       create.php
│       │       edit.php
│       │       index.php
│       │       
│       ├───layouts
│       │       footer.php
│       │       header.php
│       │       
│       └───lecturer
│               create.php
│               edit.php
│               index.php
│
├───config
│       Config.php
│       Database.php
│
└───public
        .htaccess
        bootstrap.bundle.min.js
        bootstrap.min.css
        bootstrap.min.js
        index.php
        jquery.min.js
        popper.min.js
```

## 🧠 Konsep OOP & MVC yang Diterapkan
Aplikasi ini menerapkan beberapa konsep inti Object-Oriented Programming (OOP) dan pola arsitektur MVC.

1.  **Model-View-Controller (MVC)**
    * **Model:** (`app/Models/`) Bertanggung jawab atas semua interaksi dengan database (query, insert, update, delete). Contoh: `LecturerModel.php`.
    * **View:** (`app/Views/`) Bertanggung jawab hanya untuk menampilkan data ke pengguna (HTML/UI). Tidak ada logika database di sini. Contoh: `lecturer/index.php`.
    * **Controller:** (`app/Controllers/`) Bertindak sebagai "polisi lalu lintas" yang menerima *request* dari pengguna, meminta data ke Model, dan mengirimkan data tersebut ke View untuk ditampilkan.

2.  **Encapsulation (Enkapsulasi)**
    * Kelas `Database.php` membungkus (mengenkapsulasi) logika koneksi **PDO** yang kompleks. Properti seperti `$dbh` (database handler) dan `$stmt` (statement) bersifat `private` sehingga tidak dapat diakses dari luar kelas secara sembarangan.

3.  **Inheritance (Pewarisan)**
    * `LecturerController` dan `DepartmentController` mewarisi (meng-`extends`) `BaseController`. Ini memungkinkan mereka untuk menggunakan kembali metode yang sama, seperti `view()` dan `redirect()`, tanpa harus menuliskannya berulang kali (*Don't Repeat Yourself*).

4.  **Abstraction (Abstraksi)**
    * Controller tidak perlu tahu *bagaimana* Model mengambil data. Controller hanya memanggil metode seperti `$this->lecturerModel->getAllLecturers()`. Logika SQL yang rumit (termasuk `JOIN`) diabstraksikan di dalam Model.

5.  **Front Controller (Router)**
    * Semua permintaan dari browser dipaksa masuk melalui satu file, yaitu `public/index.php`. File ini bertindak sebagai *router* yang mem-parsing URL dan memutuskan Controller serta *method* mana yang harus dieksekusi.
      
## 💾 Struktur Database
🏢 Tabel: departments
| Field                | Type         | Keterangan            |
| -------------------- | ------------ | --------------------- |
| `id`                 | INT (PK)     | ID unik untuk jurusan |
| `name`               | VARCHAR(100) | Nama lengkap jurusan  |
| `head_of_department` | VARCHAR(100) | Nama kepala jurusan   |

👤 Tabel: lecturers
| Field           | Type         | Keterangan                               |
| --------------- | ------------ | ---------------------------------------- |
| `id`            | INT (PK)     | ID unik untuk dosen                      |
| `name`          | VARCHAR(100) | Nama lengkap dosen                       |
| `nidn`          | VARCHAR(50)  | Nomor Induk Dosen Nasional               |
| `phone`         | VARCHAR(20)  | Nomor telepon                            |
| `join_date`     | DATE         | Tanggal mulai bergabung                  |
| `department_id` | INT (FK)     | ID jurusan (Merujuk ke `departments.id`) |

## ⚙️ Flow Program
1. Request:
   Pengguna mengakses URL .../public/lecturer/edit/1

2. Routing:
   .htaccess → mengarahkan request ke public/index.php

3. Router (index.php):
   - Controller : LecturerController
   - Method     : edit
   - Parameter  : 1

4. Controller:
   LecturerController->edit(1)
   - Memanggil Model:
     -> $this->lecturerModel->getLecturerById(1)
     -> $this->departmentModel->getAllDepartments()

5. Model:
   - Menjalankan query SQL:
     -> Ambil data dosen ID 1
     -> Ambil semua data jurusan
   - Mengembalikan hasil ke Controller

6. View:
   Controller memanggil:
   -> view('lecturer/edit', $data)

7. Response:
   View digabung:
   -> header.php + lecturer/edit.php + footer.php
   Hasil HTML dikirim ke browser pengguna

## 📸 Dokumentasi 
https://github.com/user-attachments/assets/a68e5135-5cbe-4e73-891c-f82958296c0e




