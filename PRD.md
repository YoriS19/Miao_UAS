# PRD — Miáo

> **Product Requirements Document**
>
> Aplikasi web productivity yang tenang dan terstruktur untuk pelajar dan mahasiswa.

**Status:** v3.0 — disesuaikan dengan implementasi Laravel 13 untuk UAS (Desember 2026)  
**Mata Kuliah:** Pemrograman Internet (26STIE05X020) — Program Studi Teknologi Informasi, Fakultas Teknik, Universitas Udayana  
**Dosen Pengampu:** I Made Sunia Raharja, S.Kom., M.Cs.  
**Tim:** Ni Putu Ayu Sundari (2505551015), Adek Dwi Ardhiyani P. P (2505551159)  
**Target Users:** Pelajar dan mahasiswa  
**Project Type:** Full-stack Web Application  
**Primary Goal:** Membantu pengguna mengetahui apa yang perlu dikerjakan, melihat progres secara jelas, dan menentukan langkah berikutnya secara terstruktur.

**Legenda status** yang dipakai di dokumen ini: ✅ sudah diimplementasikan · 🟡 diimplementasikan tetapi belum diverifikasi penuh · ⏳ direncanakan / belum dikerjakan · ❌ di luar scope.

---

## 0. Ringkasan Perubahan dari Versi Sebelumnya

PRD sebelumnya memakai nama kerja **Project Bloom**. Dokumen ini menggantinya dengan **Miáo** dan menyesuaikan isinya dengan desain Figma, laporan, dan kode yang sudah dibuat.

| Area | Versi sebelumnya (Bloom) | Versi ini (Miáo) |
|---|---|---|
| Nama & identitas | Project Bloom, metafora tumbuh (🌱🌷✨) | Miáo, maskot kucing, tagline *Write it. Break it down. Stay focused.* |
| Visual | Pastel pink/cute | Palet krem–cokelat hangat, font Plus Jakarta Sans |
| Status task | Ready to Start / Growing / Bloomed | **Not Started / In Progress / Completed** (sesuai desain dan laporan) |
| Daily Focus | Pilih tanggal, Plan Tomorrow | Fokus untuk **hari ini**, maksimum 3 task (pilih tanggal dan Plan Tomorrow ditunda) |
| Subtask | Urutan sederhana | **Dapat digeser (drag & drop)**, urutan disimpan di `subtask_position` |
| Arsitektur | Laravel REST API + frontend terpisah | Dua versi: prototipe **HTML/CSS/JS murni** (localStorage) dan **Laravel + Blade + MySQL** (server-rendered) |
| REST API (`/api/...`) | Direncanakan | ⏳ Belum dibuat; yang ada adalah route web Laravel (lihat bagian 22) |
| Focus Timer & Statistik | Optional | ⏳ Belum dikerjakan |
| Data pengguna | — | Setiap user hanya melihat datanya sendiri; akun baru mulai dengan dashboard kosong |
| Deployment | Deploy akhir | Demo lewat **ngrok**; hosting dikerjakan anggota tim (lihat bagian 30) |

### 0.1 Perubahan v3.0 (Desember 2026, persiapan UAS)

| Area | v2.0 (UTS) | v3.0 (UAS) |
|---|---|---|
| Framework | Laravel 10, PHP 8.1–8.3 | **Laravel 13**, **PHP 8.5** (minimal 8.4.1) |
| Settings | Hanya menampilkan username dan email | **Ubah username, email, dan password** |
| Task tanpa subtask | Status selalu Not Started, progress 0% | Tombol **Mark as completed / Reopen task** di Task Detail |
| Dashboard | Daftar teks | Kartu statistik, ring progress, label prioritas, kotak tanggal, daftar yang dapat di-scroll |
| Warna | Krem–cokelat | Krem–cokelat dengan **aksen hijau sage** untuk progres dan status selesai; latar dan teks samar disesuaikan agar tidak menyilaukan |
| Navigasi | Urutan sidebar dan quick bar berbeda | Urutan sama; quick bar ditambah Dashboard |
| Keamanan | Tanpa batas percobaan login | Login dibatasi **5 percobaan per menit** |
| Zona waktu | UTC | **Asia/Makassar** (WITA) |

---

## 1. Product Overview

### 1.1 Product Name

**Miáo** adalah aplikasi web productivity dan task management. Maskotnya kucing yang membawa checklist, merepresentasikan pengalaman yang ramah dan tidak menekan. Tagline produk: **Write it. Break it down. Stay focused.**

### 1.2 Product Description

Miáo membantu pelajar dan mahasiswa untuk:

- mencatat dan mengelola task;
- menentukan deadline, priority, dan category;
- memecah task besar menjadi subtask secara manual dan mengatur urutannya;
- mengetahui status dan progress pekerjaan yang dihitung otomatis;
- memilih maksimal tiga task sebagai fokus hari ini;
- melihat kondisi pekerjaan melalui dashboard.

**Miáo tidak menggunakan AI pada versi proyek ini.** Task breakdown dilakukan oleh pengguna. Sistem bertugas menyimpan, mengorganisasi, menghitung, dan menampilkan data.

> **Know what to do. Know where you are. Know what comes next.**

---

## 2. Background & Problem Statement

Pelajar dan mahasiswa sering memiliki banyak tugas dengan deadline dan tingkat kepentingan yang berbeda. Masalahnya bukan hanya lupa terhadap tugas, tetapi kesulitan melihat seluruh pekerjaan secara terstruktur. Pengelolaan tugas yang dilakukan secara manual atau tersebar pada berbagai media menyulitkan pengguna menentukan pekerjaan yang harus diselesaikan terlebih dahulu.

Masalah utama:

1. Sulit mengetahui kondisi keseluruhan tugas yang dimiliki.
2. Sulit mengetahui tugas mana yang belum dimulai, sedang dikerjakan, atau selesai.
3. Sulit menentukan apa yang perlu menjadi fokus pada hari tertentu.
4. Tugas besar terasa berat karena hanya terlihat sebagai satu pekerjaan.
5. Progress sering diperkirakan secara subjektif.
6. Pengguna membutuhkan sistem yang terstruktur tetapi tidak terlalu kompleks.

### Core Problem

> Bagaimana membantu pelajar dan mahasiswa mengetahui apa yang perlu dikerjakan, melihat seberapa jauh pekerjaan mereka telah selesai, dan memecah pekerjaan besar menjadi langkah-langkah kecil yang lebih jelas?

---

## 3. Target Users

**Primary:** pelajar dan mahasiswa yang memiliki beberapa tugas dengan deadline berbeda, ingin mengetahui progress, membutuhkan prioritas, dan sering bingung memulai tugas besar.

**Secondary:** pengguna umum yang membutuhkan task management sederhana.

---

## 4. Product Goals

| Goal | Pertanyaan yang dijawab |
|---|---|
| **Visibility** | "Aku punya tugas apa saja dan sudah sejauh mana?" |
| **Daily Direction** | "Hari ini aku harus mengerjakan apa?" |
| **Smaller Steps** | Mengubah task besar menjadi subtask yang dikerjakan satu per satu. |
| **Progress Awareness** | Progress dihitung dari data task/subtask, bukan perkiraan. |
| **Calm Productivity** | Pengalaman yang ringan dan tidak membuat pengguna overwhelmed. |

---

## 5. Product Principles

- **Simple:** fungsi utama mudah dipahami.
- **Structured:** task, subtask, deadline, priority, daily focus, dan progress tersusun jelas.
- **Calm:** visual hangat dan lapang membantu pengguna merasa teratur.
- **Action-oriented:** informasi membantu pengguna mengetahui langkah berikutnya.
- **Honest Progress:** progress berasal dari data aktivitas pengguna.

---

## 6. Product Scope

### 6.1 Implemented (Must Have)

**Authentication**
- ✅ Register (username, email, password)
- ✅ Login (username + password)
- ✅ Logout
- ✅ Protected application pages (belum login → diarahkan ke Login)
- ✅ Sesi berakhir saat browser ditutup (konfigurasi `SESSION_EXPIRE_ON_CLOSE`)

**Task Management**
- ✅ Create, Read, Update, Delete Task
- ✅ Task Detail
- ✅ Atribut: Title, Description, Deadline, Priority (Low/Medium/High), Status, Category (Academic/Personal/Work/Other)

**Task Breakdown**
- ✅ Create, Read, Update, Delete Subtask
- ✅ Tandai selesai / belum selesai (checkbox)
- ✅ Urutan subtask dapat digeser (drag & drop) dan tersimpan

**Progress**
- ✅ Progress per task (dari subtask)
- ✅ Overall progress (task selesai / total task)
- ✅ Status task otomatis mengikuti subtask
- ✅ Task tanpa subtask dapat ditandai selesai secara manual (Mark as completed / Reopen task)

**Daily Focus**
- ✅ Pilih maksimal 3 task untuk hari ini
- ✅ Today's Focus tampil di Dashboard

**Dashboard**
- ✅ Greeting + tanggal + ringkasan jumlah task terbuka
- ✅ Kartu statistik: Total tasks, In progress, Completed, Due soon
- ✅ Overall Progress (ring), Today's Focus, Upcoming Deadlines, Active Tasks
- ✅ Upcoming Deadlines dan Active Tasks dapat di-scroll di dalam kartu
- ✅ Quick actions (bar navigasi bawah)

**Responsive UI**
- ✅ Desktop · ✅ Tablet · 🟡 Mobile (lihat Known Issues, bagian 30)

### 6.2 Tambahan yang Tidak Ada di PRD Awal

- ✅ Halaman **Tasks** (daftar semua task) dan **Settings** (ubah username, email, dan password)
- ✅ **Pembatasan percobaan login** (5 kali per menit)
- ✅ **Pencarian** task berdasarkan judul dari top bar
- ✅ **Notifikasi** sederhana (ikon lonceng): task yang jatuh tempo hari ini, besok, atau terlambat
- ✅ **Preview** task secara langsung di halaman Create Task, plus kolom subtask draft
- ✅ **Sidebar** yang dapat dilipat, dan menjadi panel geser di layar kecil
- ✅ Tampilkan/sembunyikan password, notifikasi toast, animasi ringan (progress bar, modal, getar pada pesan error)

### 6.3 Ditunda / Belum Dikerjakan

- ⏳ Pilih tanggal Daily Focus dan **Plan Tomorrow**
- ⏳ **Pomodoro** (fokus 25 menit, istirahat 5 menit, dapat dikaitkan ke task; sesi tersimpan) — direncanakan setelah UAS
- ⏳ **Study Stats**: heatmap kalender belajar (seperti Yeolpumta), total jam per minggu, dan streak — direncanakan setelah UAS
- ⏳ **REST API JSON** (`/api/...`) untuk integrasi frontend terpisah
- ⏳ Filter status pada daftar task (All / Not Started / In Progress / Completed)
- ⏳ Halaman Edit Task terpisah (saat ini Edit memakai dialog/modal)
- ⏳ Geser subtask di layar sentuh (HP)
- ⏳ Lupa password, verifikasi email, foto profil

### 6.4 Out of Scope

AI Assistant, AI Task Breakdown, Chatbot, Habit Tracker kompleks, Finance Tracker, Mood Tracker, Social Features, Chat, Collaboration, Advanced Calendar, Reminder/Notification kompleks, Complex Gamification.

---

## 7. Core Product Loop

```text
PLAN
  ↓
Create Task → Set Priority & Deadline
  ↓
(Optional) Break into Subtasks → Reorder
  ↓
Choose Daily Focus (max 3)
  ↓
DO
  ↓
Work on Task → Complete Subtasks
  ↓
Progress & Status Update Automatically
  ↓
REVIEW
  ↓
See Overall Progress on Dashboard
  ↓
PLAN AGAIN
```

---

## 8. User Journey

1. **Many Things to Do** — user punya banyak tugas dan merasa belum terstruktur.
2. **Organize** — user memasukkan task, deadline, priority, category, dan description.
3. **Break Down** — untuk task besar, user membuat subtask sendiri dan mengatur urutannya.

   ```text
   Buat PPT Workshop
   ✓ Cari & Pahami Materi
   ○ Susun Alur Penjelasan
   ○ Buat PPT
   ```

4. **Plan** — user memilih hingga 3 task sebagai fokus hari ini.
5. **Execute** — Dashboard menampilkan Today's Focus; user mengerjakan task dan mencentang subtask.
6. **Track** — sistem menghitung ulang progress dan status.
7. **Review** — user melihat task selesai, task aktif, dan deadline terdekat.

---

## 9. Detailed User Flow

### 9.1 New User

```text
Landing → Register → (sukses) Login → Dashboard (kosong)
        → Create Task → Task Detail → (opsional) Add Subtask → (opsional) Daily Focus
```

Akun baru **tidak memiliki data apa pun**; Dashboard menampilkan keadaan kosong dengan ajakan membuat task pertama.

### 9.2 Returning User

```text
Login → Dashboard → Today's Focus → Open Task → Task Detail
      → Complete Subtask → Progress Recalculated → Dashboard Updated
```

### 9.3 Create Task

```text
Create Task → isi Title, Description, Category, Priority, Deadline
            → (opsional) Add Subtask (draft) → Create Task
            → validasi → Task Detail
```

Preview di sisi kanan ikut berubah saat form diisi. Jika Title atau Deadline kosong, muncul pesan kesalahan di bawah field dan task tidak disimpan.

### 9.4 Task Breakdown & Reorder

```text
Task Detail → Add Subtask → isi judul → Save → Subtask muncul
            → geser handle ⋮⋮ → urutan baru tersimpan otomatis
```

### 9.5 Complete Subtask

```text
Task Detail → centang subtask → progress dihitung ulang
            → status task diperbarui → Dashboard ikut berubah
```

### 9.6 Edit & Delete

```text
Edit   : tombol Edit / menu "..." → form berisi data lama → Save → data baru tampil
Delete : tombol Delete / menu "..." → konfirmasi → data dihapus (task beserta subtask-nya)
```

### 9.7 Daily Focus

```text
Daily Focus → centang task (maks 3) → Save Focus → tampil di My Focus dan Dashboard
```

Jika mencoba memilih task ke-4, sistem menampilkan pesan *"Select up to 3 tasks"* dan pilihan tidak diterima (dicek di browser dan di server). Untuk menghapus task dari fokus: hilangkan centang lalu Save Focus.

### 9.8 Logout dan Sesi

```text
Logout (sidebar) → sesi dihapus → Login
Browser ditutup  → sesi berakhir → perlu login lagi
```

---

## 10. Information Architecture / Sitemap

```text
MIÁO
│
├── PUBLIC
│   ├── Landing            /
│   ├── Login              /login
│   └── Register           /register
│
└── AUTHENTICATED APP
    ├── Dashboard          /dashboard
    ├── Tasks              /tasks            (pencarian: ?q=)
    │   ├── Create Task    /tasks/create
    │   └── Task Detail    /tasks/{id}       (Edit via dialog, Subtask di halaman yang sama)
    ├── Daily Focus        /daily-focus
    ├── Settings           /settings         (ubah profil dan password)
    └── Logout             (aksi di sidebar)
```

Navigasi (urutan sama di kedua tempat):

- **Sidebar:** Dashboard, Create Task, Tasks, Daily Focus, Settings, Logout.
- **Quick bar** di bawah layar: Dashboard, Create Task, Tasks, Daily Focus, Profile (Settings).

Rencana setelah UAS: di sidebar, di bawah Settings, ditambahkan garis pemisah tipis lalu menu **Pomodoro** dan **Study Stats**. Kedua menu ini tidak masuk quick bar.

---

## 11. Web Screens (Figma)

Desain dibuat di Figma sebagai frame polos, lalu diimplementasikan ke kode.

| No | Frame Figma | Halaman kode |
|---|---|---|
| 1 | Landing | `/` |
| 2 | Login | `/login` |
| 3 | Register | `/register` |
| 4 | Dashboard (isi) | `/dashboard` |
| 5 | Create Task | `/tasks/create` |
| 6 | Task Detail & Add Subtask | `/tasks/{id}` |
| 7 | Daily Focus | `/daily-focus` |

Halaman tambahan tanpa frame Figma: **Tasks** (`/tasks`) dan **Settings** (`/settings`), dibuat dengan komponen yang sama.

---

## 12. Dashboard UI Specification

Halaman utama setelah login.

```text
WEDNESDAY, 9 DECEMBER 2026                                   (maskot)
Good Morning, {username}!     ← sapaan mengikuti jam (Morning / Afternoon / Evening)
You have 4 open tasks. One step at a time.

[ Total tasks ] [ In progress ] [ Completed ] [ Due soon ]      ← kartu statistik dengan ikon

┌ Today's Focus ─────────────── Manage → ┐  ┌ Overall Progress ┐
│ 01  Laporan UAS PI        [High] [Due tomorrow]   60% │  │   ( ring 20% )   │
│ 02  Tugas PCD             [Medium] [In 4 days]    25% │  │ 1 of 5 completed │
└────────────────────────────────────────┘  └──────────────────┘

┌ Upcoming Deadlines ───────────┐  ┌ Active Tasks ────────── See all → ┐
│ [10 DEC] Laporan UAS PI       │  │ Laporan UAS PI                60% │
│          [Due tomorrow] Academic│ │ ██████░░░░                        │
│ (dapat di-scroll)             │  │ [High] 3 of 5 steps  (dapat di-scroll) │
└───────────────────────────────┘  └───────────────────────────────────┘
```

Aturan tampilan:

- **Kartu statistik:** Total tasks, In progress, Completed, dan Due soon (task belum selesai dengan deadline hari ini atau besok).
- **Today's Focus** menampilkan task yang dipilih di Daily Focus untuk hari ini, bernomor 01–03, dengan label prioritas dan sisa waktu. Jika kosong, tampil maskot dan tombol *Pick tasks*.
- **Overall Progress** = task berstatus Completed ÷ total task × 100%, ditampilkan sebagai ring.
- **Upcoming Deadlines:** hingga 10 task belum selesai dengan deadline terdekat, masing-masing dengan kotak tanggal.
- **Active Tasks:** semua task belum selesai (terbaru di atas), dengan progress bar, label prioritas, dan jumlah langkah.
- Upcoming Deadlines dan Active Tasks dibatasi tingginya (±330 px); sisanya di-scroll di dalam kartu agar halaman tidak memanjang.
- **Label sisa waktu:** Overdue, Due today, Due tomorrow, atau *In n days*.
- Task yang sudah Completed tidak tampil di Upcoming Deadlines dan Active Tasks, tetapi tetap tercantum di halaman Tasks dan dihitung di Overall Progress.
- **Empty state** untuk akun baru: kartu menampilkan teks ajakan atau maskot, bukan angka palsu.

---

## 13. Task List UI Specification

Task list memakai **card-based layout**, bukan tabel.

```text
Tasks                                               [ Create Task ]

┌──────────────────────────────────────────┐
│ Project Website                      ... │   ← menu: View / Edit / Delete
│ Academic · Medium · 30 September 2026 · In Progress
│ ███████░░░ 60%                           │
└──────────────────────────────────────────┘
```

- Pencarian lewat kolom *Search your tasks...* di top bar (berdasarkan judul).
- Menu `...` menampilkan View, Edit, dan Delete (Delete meminta konfirmasi).

### Status system

```text
Not Started   → belum ada subtask selesai
In Progress   → sebagian subtask selesai
Completed     → semua subtask selesai
```

Task tanpa subtask: status diatur manual lewat tombol *Mark as completed* / *Reopen task* di Task Detail.

---

## 14. Create Task UI Specification

```text
Create a New Task

Task Title      [ What are you working on?      ]
Description     [ Add a short description...    ]
Category        [ Academic ▼ ]    Priority [ Medium ▼ ]
Deadline        [ Select date ]
                [ Add Subtask ]  → kolom judul subtask draft (dapat dihapus)
                [ Cancel ] [ Create Task ]

Task Preview (kanan)
  Judul · Category · Priority
  Ring progress 0%
  Deadline, "0 / n subtasks completed"
```

Validasi: Title wajib (maks. 150 karakter), Deadline wajib, Category dan Priority harus salah satu nilai yang tersedia.

---

## 15. Task Detail UI Specification

```text
01  Buat PPT Workshop                          [ Edit ] [ Delete ]
    Academic · High Priority · 1 Oktober 2026

Progress
1 / 3 subtasks completed
██████░░░░ 33%

Your Steps                                      [ Add Subtask ]
⋮⋮ ☑ Cari & Pahami Materi      Completed                  ...
⋮⋮ ☐ Susun Alur Penjelasan     In Progress                ...
⋮⋮ ☐ Buat PPT                  Not Started                ...
```

- **⋮⋮** adalah handle untuk menggeser subtask; urutan baru dikirim ke server dan disimpan.
- Menu `...` pada tiap subtask berisi Edit (dialog) dan Delete (konfirmasi).
- Mencentang atau membatalkan centang subtask langsung memperbarui progress dan status.
- Jika task **belum punya subtask**, bagian Progress menampilkan *"No subtasks · Status: …"* dan tombol **Mark as completed** (atau **Reopen task** bila sudah selesai). Begitu subtask pertama ditambahkan, status kembali dihitung dari subtask.
- Subtask yang sudah dicentang diberi latar hijau sage muda.

---

## 16. Daily Focus UI Specification

```text
Daily Focus                                         [ Save Focus ]
Choose up to 3 things to focus on today.

My Focus                         Choose from your Tasks
(task yang sudah disimpan)       Select up to 3 tasks            2 / 3 selected
                                 ☑ Laporan Pemrograman Internet   High · Today
                                 ☑ Cari Artikel Kesehatan         Medium · Today
                                 ☐ Laporan PCD                    Medium · Tomorrow
```

Task yang sudah Completed tidak ditawarkan, kecuali sedang dipilih sebagai fokus.

---

## 17. Authentication UI Specification

- **Login:** Username, Password (dengan tombol tampilkan/sembunyikan), tombol Login, tautan ke Register.
- **Register:** Username, Email, Password, tombol Register, tautan ke Login. Setelah berhasil, pengguna diarahkan ke Login dengan pesan *"Account created. Please login."*
- Menekan **Enter** pada form langsung mengirim form.

| Kondisi | Pesan |
|---|---|
| Ada field kosong | Input belum lengkap |
| Username/password tidak cocok | Username atau Password salah |
| Username atau email sudah ada | Username or email is already used. |
| Password kurang dari 6 karakter | Password must be at least 6 characters. |

Catatan: pencocokan username **tidak membedakan huruf besar/kecil** (`sun` dan `Sun` dianggap sama); password tetap membedakan huruf.

---

## 18. Visual Design Direction

**Style:** minimal, hangat, tenang, dengan sentuhan maskot.

### Color palette

| Peran | Hex |
|---|---|
| Background | `#F6EEDC` (v2: `#FEF5DD`, diturunkan kecerahannya agar tidak menyilaukan) |
| Primary (tombol, sidebar) | `#735143` |
| Text | `#332722` |
| Muted text | `#75675C` (v2: `#A59387`, dipergelap agar kontras minimal 4,5:1) |
| Card / input accent | `#EAD8CC` |
| Sidebar surface | `#E1D5CA` |
| Surface (kartu) | `#FAF5EB` (v2: `#F9F6EE`) |
| Aksen hijau sage | `#A3B18A` |
| Sage muda (latar) | `#E2E2D0` |
| Ikon netral (tombol `•••`) | `#B3B3B3` |

**Aturan aksen sage:** hanya untuk elemen desain yang bermakna *progres* atau *selesai* dan penanda halaman aktif, tidak untuk angka atau teks. Dipakai pada progress bar, ring progress, checkbox, subtask selesai, kotak ikon statistik, kotak tanggal, menu sidebar aktif, ikon quick bar aktif, avatar, panel Task Preview, tombol Add Subtask dan Mark as completed, pilihan task di Daily Focus, serta toast. Teks di atas sage memakai `#332722`. Cokelat tetap menjadi warna identitas (tombol utama, menu, nomor focus, label High).

**Label (chip):** kotak bersudut 8 px tanpa garis. High = cokelat dengan teks krem; Medium dan label waktu = krem dengan teks cokelat; Low = latar `#F6EEDC` bergaris tipis krem dengan teks cokelat; Overdue = gelap.

### Typography
**Plus Jakarta Sans** (Medium, SemiBold, Bold).

### Komponen
Button (primary, ghost, dark, sage), input, select, checkbox, task card, kartu statistik, progress bar, ring progress, label (chip), kotak tanggal, modal/dialog, sidebar, quick bar, toast, menu `...`, kolom pencarian (rounded rectangle). Input di dalam kartu selalu memiliki garis tepi agar terlihat walaupun kosong.

### Aset gambar
`mascot.png` (logo/maskot sudut), `miao.png` (ilustrasi landing), dan ikon: `create_icon`, `dashboard_icon`, `focus_icon`, `setting_icon`, `task_icon`, `user_icon`, `search_icon`, `notification_icon`.

### Responsive
| Lebar layar | Perilaku |
|---|---|
| ≥ 1025 px | Sidebar penuh, grid dua kolom |
| ≤ 1024 px | Sidebar terlipat otomatis (ikon saja), grid menjadi satu kolom |
| ≤ 768 px | Sidebar menjadi panel geser (dibuka lewat `•••`), navigasi landing disembunyikan |
| ≤ 600 px | Top bar membungkus, kolom form menjadi satu, tombol aksi melebar |

### Animasi
Transisi progress bar, muncul/hilang modal dan menu, notifikasi toast, getar pada pesan error, dan efek hover/klik pada tombol. Dikurangi otomatis bagi pengguna dengan preferensi *reduced motion*.

---

## 19. Figma dan Alur Prototipe

Desain dikerjakan sebagai frame polos tanpa auto-layout, lalu dibangun ulang dalam kode dengan layout fleksibel agar responsive.

```text
Landing → Login/Register → Dashboard → Create Task → Task Detail
        → Add/Complete Subtask → Progress Updated → Daily Focus
```

---

## 20. Data Model

### 20.1 CDM

```text
USER 1 ─────< TASK
TASK 1 ─────< SUBTASK
TASK 1 ─────< DAILY_FOCUS
```

`FOCUS_SESSION` belum diimplementasikan; direncanakan setelah UAS sebagai dasar Pomodoro dan heatmap (`tb_focus_sessions`: session_id, user_id, task_id nullable, session_started_at, session_minutes).

### 20.2 Tabel yang diimplementasikan (MySQL)

**users** (tabel bawaan Laravel + kolom `username`; setara `tb_users` pada PDM)

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| username | VARCHAR(50), NOT NULL, UNIQUE | dipakai untuk login |
| name | VARCHAR(255) | diisi sama dengan username |
| email | VARCHAR(255), UNIQUE | |
| email_verified_at | TIMESTAMP, nullable | bawaan Laravel, belum dipakai |
| password | VARCHAR(255) | hash bcrypt |
| remember_token | VARCHAR(100), nullable | bawaan Laravel |
| created_at, updated_at | TIMESTAMP | |

**tb_tasks**

| Kolom | Tipe |
|---|---|
| task_id | BIGINT UNSIGNED PK |
| user_id | BIGINT UNSIGNED FK → users.id (CASCADE) |
| task_title | VARCHAR(150) |
| task_description | TEXT, nullable |
| task_deadline | DATETIME |
| task_priority | ENUM('Low','Medium','High'), default 'Medium' |
| task_status | ENUM('Not Started','In Progress','Completed'), default 'Not Started' |
| task_category | VARCHAR(50), default 'Academic' |
| task_created_at, task_updated_at | TIMESTAMP |

**tb_subtasks**

| Kolom | Tipe |
|---|---|
| subtask_id | BIGINT UNSIGNED PK |
| task_id | BIGINT UNSIGNED FK → tb_tasks.task_id (CASCADE) |
| subtask_title | VARCHAR(150) |
| subtask_is_completed | BOOLEAN |
| subtask_position | SMALLINT UNSIGNED |
| subtask_created_at, subtask_updated_at | TIMESTAMP |

**tb_daily_focus**

| Kolom | Tipe |
|---|---|
| focus_id | BIGINT UNSIGNED PK |
| task_id | BIGINT UNSIGNED FK → tb_tasks.task_id (CASCADE) |
| focus_date | DATE |
| focus_created_at, focus_updated_at | TIMESTAMP |
| | UNIQUE(task_id, focus_date) |

Kepemilikan Daily Focus ditentukan lewat task (task → user), sehingga `tb_daily_focus` tidak menyimpan `user_id`.

Tabel bawaan Laravel 13 lain (`migrations`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`) ikut terbentuk, tetapi tidak dipakai fitur Miáo. Session dan cache memakai driver `file`.

### 20.3 Data Rules

**Progress**

```text
Progress = (Subtask selesai / Total subtask) × 100%
Contoh: 3 / 5 × 100% = 60%
```

Progress dihitung dari subtask dan tidak disimpan sebagai angka terpisah.

**Status task** (disimpan di `task_status`, diperbarui setiap subtask berubah)

```text
Semua subtask selesai (dan ada subtask) → Completed
Sebagian subtask selesai                → In Progress
Belum ada subtask yang selesai          → Not Started
Tanpa subtask                           → status tidak dihitung ulang; diatur manual
```

**Task tanpa subtask:** status diubah lewat *Mark as completed* / *Reopen task*; progress = 100% bila Completed, selain itu 0%. Jika semua subtask sebuah task dihapus, status terakhir dipertahankan.

**Daily Focus:** maksimum 3 task per user per hari, dicek di browser dan di server.

**Urutan subtask:** `subtask_position` mulai dari 1; saat digeser, seluruh urutan ditulis ulang.

**Kepemilikan data:** user hanya dapat melihat dan mengubah task, subtask, dan focus miliknya; akses ke data user lain mengembalikan halaman 404.

---

## 21. CRUD Matrix

| Feature | Create | Read | Update | Delete |
|---|---|---|---|---|
| Akun | ✅ (Register) | ✅ (Settings) | ✅ (username, email, password) | — |
| Task | ✅ | ✅ | ✅ (termasuk Mark as completed) | ✅ |
| Subtask | ✅ | ✅ | ✅ (judul, centang, urutan) | ✅ |
| Daily Focus | ✅ | ✅ | ✅ (ganti pilihan) | ✅ (hilangkan centang, simpan) |
| Focus Session* | ⏳ | ⏳ | — | — |

`*` Direncanakan setelah UAS (Pomodoro).

---

## 22. Routes (Server-Rendered, Laravel)

Aplikasi saat ini memakai route web dengan Blade, bukan REST API JSON.

| Method | URL | Fungsi |
|---|---|---|
| GET | `/` | Landing |
| GET, POST | `/login` | Form dan proses login (POST dibatasi 5 kali per menit) |
| GET, POST | `/register` | Form dan proses register |
| POST | `/logout` | Logout |
| GET | `/dashboard` | Dashboard |
| GET | `/settings` | Settings |
| PUT | `/settings/profile` | Ubah username dan email |
| PUT | `/settings/password` | Ubah password (wajib password lama) |
| GET | `/tasks` | Daftar task (`?q=` untuk pencarian) |
| GET | `/tasks/create` | Form Create Task |
| POST | `/tasks` | Simpan task baru (+ subtask draft) |
| GET | `/tasks/{task}` | Task Detail (`?edit=1` membuka dialog Edit) |
| PUT | `/tasks/{task}` | Update task |
| DELETE | `/tasks/{task}` | Hapus task |
| PATCH | `/tasks/{task}/status` | Mark as completed / Reopen task (hanya task tanpa subtask) |
| POST | `/tasks/{task}/subtasks` | Tambah subtask |
| POST | `/tasks/{task}/subtasks/reorder` | Simpan urutan subtask (JSON) |
| PATCH | `/subtasks/{subtask}` | Ubah judul subtask |
| PATCH | `/subtasks/{subtask}/toggle` | Centang / batal centang |
| DELETE | `/subtasks/{subtask}` | Hapus subtask |
| GET | `/daily-focus` | Halaman Daily Focus |
| POST | `/daily-focus` | Simpan pilihan fokus hari ini |

**REST API (⏳ rencana):** jika frontend dipisah (misalnya React) atau dosen mensyaratkan, endpoint JSON seperti `GET/POST/PUT/DELETE /api/tasks` dapat ditambahkan di atas model dan validasi yang sama.

---

## 23. Technical Direction

### Dua versi implementasi

| | **Miao** (prototipe front-end) | **Miao_UAS** (full-stack) |
|---|---|---|
| Teknologi | HTML, CSS, JavaScript murni | Laravel 13, Blade, JavaScript, MySQL |
| Data | `localStorage` (data demo + akun demo) | MySQL, terpisah per user, mulai kosong |
| Sesi | `sessionStorage` | Session Laravel, berakhir saat browser ditutup |
| Peran | Bahan UTS | Bahan UAS / BAB 3–5 |

### Stack

```text
Design           Figma
Frontend         HTML5, CSS3, JavaScript (vanilla), Blade
Backend          Laravel 13 (PHP 8.5; minimal 8.4.1)
Database         MySQL / MariaDB
Local Dev        Laragon (Apache, MySQL 8, Composer), HeidiSQL
Version Control  Git + GitHub
Demo             ngrok (tunnel)
Hosting          dikerjakan anggota tim (server wajib PHP ≥ 8.4.1)
```

### Struktur proyek Laravel (bagian yang ditambahkan ke kerangka Laravel)

```text
Miao_UAS/
├── app/Models/            User, Task, Subtask, DailyFocus
├── app/Http/Controllers/  AuthController, TaskController, SubtaskController,
│                          FocusController, SettingsController
├── bootstrap/app.php      konfigurasi middleware (trustProxies)
├── database/migrations/   create_users_table (+ kolom username), create_miao_tables
├── resources/views/       landing, login, register, dashboard, focus, settings,
│                          layouts/app, tasks/{index, create, show, _fields}
├── routes/web.php
├── public/{css, js, img}
```

### Penyesuaian khusus Laravel 13
- Struktur Laravel 11 ke atas: tidak ada lagi `app/Http/Kernel.php` dan `RouteServiceProvider`; middleware diatur di `bootstrap/app.php`.
- `bootstrap/app.php`: `trustProxies(at: '*')` agar tautan CSS/gambar memakai HTTPS saat diakses lewat ngrok atau hosting.
- Password di-hash otomatis lewat cast `'password' => 'hashed'` pada model `User`.
- `expire_on_close` dibaca dari `.env` (`SESSION_EXPIRE_ON_CLOSE=true`).
- Zona waktu dibaca dari `.env` (`APP_TIMEZONE=Asia/Makassar`).
- Pengguna yang sudah login dan membuka halaman tamu otomatis diarahkan ke route `dashboard`.
- Route `POST /login` memakai middleware `throttle:5,1`.

---

## 24. Security Requirements

| Kebutuhan | Status |
|---|---|
| Authentication | ✅ |
| Authorization (user hanya mengakses datanya sendiri; selain itu 404) | ✅ |
| Password hashing (bcrypt) | ✅ |
| `APP_DEBUG=false` dan `APP_ENV=production` di server hosting | ⏳ (saat deploy) |
| Server-side validation | ✅ |
| CSRF protection (token pada setiap form) | ✅ |
| SQL injection protection (Eloquent / query terparameter) | ✅ |
| Basic XSS protection (output di-escape oleh Blade; fungsi `esc()` pada versi vanilla) | ✅ |
| Regenerasi session saat login/logout | ✅ |
| Pembatasan percobaan login (rate limiting, 5 kali per menit) | ✅ |
| Ubah password wajib memasukkan password lama | ✅ |
| Lupa password, verifikasi email | ⏳ |

Catatan: pada prototipe vanilla, akun dan password disimpan apa adanya di `localStorage` **hanya untuk demo**; tidak boleh dipakai sebagai sistem sungguhan.

---

## 25. Non-Functional Requirements

- **Responsiveness:** desktop, tablet, mobile (lihat bagian 18).
- **Usability:** fungsi utama dapat dipahami tanpa tutorial; label dan pesan singkat.
- **Maintainability:** kode dipisah per fitur (controller, model, view, file JS), mudah dijelaskan.
- **Reliability:** setiap aksi CRUD memberi umpan balik (toast atau pesan di bawah field); aksi hapus meminta konfirmasi.
- **Performance:** operasi utama ringan untuk penggunaan normal.
- **Accessibility dasar:** label pada ikon dan tombol, fokus keyboard terlihat, dukungan *reduced motion*.

---

## 26. System Design Artifacts

Artefak yang sudah ada di laporan:

- User Journey & User Flow
- Use Case Diagram
- Activity Diagram: Login, Task CRUD, Subtask CRUD & Progress, Daily Focus
- ERD, CDM, PDM
- Class Diagram (user, task, subtask, daily_focus)

Belum dibuat: DFD (Context dan Level 1) dan skema SQL tersendiri (migration Laravel berfungsi sebagai skema).

**Catatan sinkronisasi laporan ↔ kode**

- Pada PDM `tb_daily_focus` terdapat kolom `subtask_position` yang tampaknya salah tempat (kemungkinan tersalin dari `tb_subtasks`). Kode tidak memakainya; sebaiknya dihapus dari PDM, atau diganti `focus_position` bila urutan fokus diperlukan.
- Pada narasi ERD (bagian 2.3) terdapat kata terpotong "dail" yang seharusnya `daily_focus`.
- `tb_users` di PDM diimplementasikan sebagai tabel `users` bawaan Laravel dengan tambahan kolom `username` (NOT NULL, UNIQUE).
- Tipe semua PK dan FK di kode adalah `BIGINT UNSIGNED`, bukan `INT`.
- `tb_daily_focus` memiliki constraint `UNIQUE(task_id, focus_date)`.
- CDM di laporan UTS masih berisi tipe data dan FK (seharusnya hanya entitas, atribut, dan relasi).
- Class diagram perlu menyesuaikan struktur MVC Laravel (model dan controller beserta method-nya).
- Fitur baru v3.0 (Settings, Mark as completed) perlu ditambahkan ke use case dan activity diagram.

---

## 27. Assignment Mapping

| Bab | Isi | Sumber |
|---|---|---|
| BAB 1 — Pendahuluan | Latar belakang, masalah, solusi, tujuan, scope | Bagian 1–6 |
| BAB 2 — Perancangan | Use case, activity diagram, ERD, CDM, PDM, class diagram | Bagian 20–26 |
| BAB 3 — Implementasi Front End | UI/UX, responsive, screenshot setiap fitur CRUD | **Miao_UAS** (screenshot diambil ulang dari versi v3.0) |
| BAB 4 — Implementasi Back End | Folder project workflow, source code CRUD, spesifikasi data (HeidiSQL), dashboard hosting | **Miao_UAS** (Laravel 13 + MySQL) |
| BAB 5 — Demo | Screenshot demo setiap fitur CRUD (sebelum–sesudah, beserta data di database) | Demo lokal / hosting |

**Milestone:** UTS = BAB 1–3 + demo front-end. UAS = BAB 1–5, presentasi, dan demo front-end + back-end di kelas. Tenggat laporan UAS: 15 Desember 2026, 23.59 (terlambat = nilai 50%).

---

## 28. Development Status & Roadmap

```text
SELESAI
  Planning (PRD, user journey, user flow)
  System design (use case, activity, CDM, ERD, PDM, class diagram) — perlu revisi untuk UAS
  UI/UX Figma (7 halaman)
  Frontend prototipe vanilla (landing, auth, dashboard, tasks, create, detail, daily focus)
  Backend Laravel (auth, task CRUD, subtask CRUD + reorder, daily focus, progress)
  Upgrade ke Laravel 13 + PHP 8.5
  Settings: ubah username, email, password
  Mark as completed untuk task tanpa subtask
  Redesain dashboard, aksen hijau sage, perbaikan kontras dan input
  Pembatasan percobaan login, zona waktu WITA
  Database MySQL (4 tabel Miáo)
  Demo lewat ngrok

SEDANG / PERLU VERIFIKASI
  Pengujian alur lengkap di dua akun pada versi Laravel 13
  Responsive mobile pada perangkat HP sungguhan
  Deployment ke hosting (anggota tim)
  Revisi laporan BAB 2 dan penulisan BAB 4–5

SETELAH UAS
  Pomodoro (timer + riwayat sesi)
  Study Stats (heatmap kalender, total jam, streak)
  Geser subtask di layar sentuh
  Pilih tanggal Daily Focus / Plan Tomorrow
  REST API JSON
```

---

## 29. Acceptance Criteria

### Authentication
- [x] Register
- [x] Login
- [x] Logout
- [x] Protected pages
- [x] Sesi berakhir saat browser ditutup 🟡
- [x] Ubah username, email, dan password (Settings)
- [x] Pembatasan percobaan login

### Task
- [x] Create
- [x] Read
- [x] Update
- [x] Delete (dengan konfirmasi)
- [x] Detail
- [x] Mark as completed / Reopen (task tanpa subtask)

### Subtask
- [x] Create
- [x] Read
- [x] Update
- [x] Delete
- [x] Complete/Uncomplete
- [x] Reorder (drag & drop) 🟡

### Progress
- [x] Perhitungan progress otomatis
- [x] Overall progress di Dashboard
- [x] Progress dan status ikut berubah setelah subtask berubah

### Daily Focus
- [x] Tambah task ke fokus (hari ini)
- [x] Lihat Today's Focus
- [x] Maksimum 3 task/hari
- [ ] Pilih tanggal ⏳

### UI
- [x] Responsive desktop
- [x] Responsive tablet
- [ ] Responsive mobile (🟡 perlu verifikasi pada versi Laravel)
- [x] Empty state (Dashboard dan daftar kosong)
- [x] Feedback sukses/error (toast dan pesan validasi)

### Final System
- [x] Database terintegrasi (MySQL)
- [x] CRUD berjalan
- [x] Backend terintegrasi
- [ ] RESTful API tersedia ⏳
- [x] Authentication dan authorization berjalan
- [ ] Deployment permanen di hosting ⏳ (dikerjakan anggota tim)

---

## 30. Deployment, Demo, dan Known Issues

### Menjalankan secara lokal

Syarat: PHP 8.5.13 (minimal 8.4.1, build Thread Safe untuk Apache Laragon), Composer 2, MySQL.

```text
1. Laragon → Start All (MySQL hidup)
2. Terminal Laragon, masuk ke folder Miao_UAS
3. composer install                 (pertama kali saja)
4. copy .env.example .env  lalu  php artisan key:generate   (pertama kali saja)
5. php artisan migrate              (pertama kali / setelah ada migration baru)
6. php artisan serve                → http://127.0.0.1:8000
```

### Demo ke perangkat lain (ngrok)

```text
Terminal 1: php artisan serve
Terminal 2: ngrok http 8000      → bagikan alamat https yang muncul
```

Catatan: laptop dan kedua terminal harus tetap hidup; paket gratis menampilkan halaman peringatan sebelum situs dan memiliki batas bandwidth/permintaan (cek syarat terbaru di dokumentasi ngrok).

### Hosting

Dikerjakan anggota tim. Syarat minimal di server:

- PHP **8.4.1 atau lebih baru** (idealnya 8.5.13), karena `composer.lock` dibuat dengan PHP 8.5.
- `.env` dibuat di server, lalu `php artisan key:generate`, `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` diisi alamat situs.
- `php artisan migrate --force` lalu `php artisan config:cache`.
- `.env` dan `APP_KEY` tidak boleh diunggah ke repositori publik.

Pilihan layanan yang pernah dipertimbangkan:

Railway (ada MySQL bawaan, Dockerfile didukung), InfinityFree (gratis tetapi tanpa SSH, semua manual), Render (database gratis berupa PostgreSQL, bukan MySQL). Syarat dan harga berubah-ubah; cek langsung di situs masing-masing sebelum memilih. Domain kustom memerlukan pembelian domain dan pengaturan DNS.

### Known Issues & Limitations

1. 🟡 **Responsive mobile (Miao_UAS):** pada v2.0, tampilan lewat HP/ngrok belum responsif, diduga karena CSS dimuat lewat HTTP pada halaman HTTPS. Pada v3.0, `trustProxies(at: '*')` sudah dipasang di `bootstrap/app.php`; perlu diverifikasi ulang di HP sungguhan.
2. Geser subtask memakai HTML5 drag & drop sehingga **belum berfungsi di layar sentuh**.
3. Username **tidak membedakan huruf besar/kecil** (collation MySQL `_ci`).
4. Password minimal 6 karakter adalah aturan tambahan dan perlu dicantumkan di laporan.
7. Laravel 13 tidak dapat berjalan di PHP di bawah 8.4.1 dengan `composer.lock` saat ini.
5. Daily Focus hanya untuk hari ini.
6. Prototipe vanilla menyimpan data di browser (hilang bila data browser dihapus; tidak bisa dibagikan antarperangkat).

---

## 31. Definition of Done

Miáo dianggap selesai apabila:

1. Authentication berjalan (register, login, logout, sesi).
2. CRUD Task dan CRUD Subtask berjalan.
3. Data tersimpan di database dan terpisah per user.
4. Progress dan status otomatis sesuai data subtask.
5. Daily Focus dapat digunakan dengan batas 3 task.
6. Frontend responsive di desktop, tablet, dan mobile.
7. Tidak ada error kritis pada alur utama.
8. Aplikasi dapat didemonstrasikan (lokal, ngrok, atau hosting).
9. BAB 1–5 dapat dilengkapi berdasarkan hasil implementasi.

---

## 32. Final Product Statement

> **Miáo membantu pelajar dan mahasiswa mengubah pekerjaan yang terasa banyak dan tidak terstruktur menjadi langkah-langkah yang lebih jelas, sehingga pengguna dapat mengetahui apa yang harus dilakukan hari ini, memahami seberapa jauh progress mereka, dan bergerak maju satu langkah pada satu waktu. Write it. Break it down. Stay focused.**
