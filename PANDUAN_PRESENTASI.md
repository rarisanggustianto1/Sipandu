================================================================================
PEGANGAN SIDANG & PRESENTASI TEKNIS
PANDUAN LENGKAP PRESENTASI & BEDAH SISTEM SIPANDU
Sistem Informasi Posyandu Terpadu Berbasis Multi-Role
(Dinas Kesehatan, Puskesmas, Kader Posyandu, dan Keluarga)
================================================================================

Tujuan Dokumen:
Pegangan komprehensif menghadapi presentasi dan tanya jawab teknis dengan penguji.
Mencakup arsitektur sistem, struktur folder, cara membaca kode dan query SQL,
alur logika (code flow tracing) dari hulu ke hilir untuk seluruh role, pembedahan
method & middleware, relasi database, hingga simulasi tanya jawab sidang.

--------------------------------------------------------------------------------
1. RINGKASAN EKSEKUTIF & IDENTITAS PROYEK
--------------------------------------------------------------------------------

Nama Aplikasi         : SIPANDU (Sistem Informasi Posyandu Terpadu)
Framework Backend     : Laravel (PHP 8.3+) dengan arsitektur modern (bootstrap/app.php)
Database              : PostgreSQL (sipandu_db) dengan pola normalisasi relasional
Frontend              : Laravel Blade, Tailwind CSS, Alpine.js, grafik pertumbuhan dinamis
Konfigurasi Regional  : Timezone Asia/Jakarta (WIB) & Locale Bahasa Indonesia (id)

Hirarki 4 Aktor / Role dalam Sistem:

1. Dinas Kesehatan (Level 1 - Wilayah Kota/Kabupaten)
   Akun        : dinas@gmail.com
   Tugas       : Pemantau wilayah tingkat kota/kabupaten, pengelola data Puskesmas,
                 penyedia materi edukasi kesehatan, dan penerima laporan rekapitulasi bulanan.
   Hak Akses   : Seluruh data agregat kota/kabupaten.

2. Puskesmas (Level 2 - Kecamatan/Kelurahan)
   Akun        : puskesmas@gmail.com
   Tugas       : Pembina teknis Posyandu di tingkat kecamatan, pembuat jadwal kegiatan
                 Posyandu, pengelola akun Kader, dan pengirim laporan bulanan ke Dinas.
   Hak Akses   : Seluruh Posyandu di wilayah kerja binaannya.

3. Kader Posyandu (Level 3 - Lapangan)
   Akun        : kader@gmail.com (atau akun kader masing-masing Posyandu)
   Tugas       : Eksekutor lapangan, pencatat data keluarga dan peserta, pelaksana
                 pemeriksaan antropometri (Balita, Ibu Hamil, Lansia), pencatat
                 imunisasi, serta pengelola status aktif/nonaktif peserta.
   Hak Akses   : Terisolasi ketat khusus hanya untuk Posyandu tempat kader bertugas.

4. Keluarga / Peserta (Level 4 - Masyarakat)
   Akun        : Login menggunakan 16 digit Nomor Kartu Keluarga (No. KK)
   Tugas       : Masyarakat penerima layanan Posyandu yang mengakses Buku Kesehatan
                 (KMS Digital), grafik tumbuh kembang, riwayat pemeriksaan keluarga,
                 jadwal Posyandu, serta ubah identitas anggota keluarga mandiri.
   Hak Akses   : Khusus data anggota keluarga sendiri.

--------------------------------------------------------------------------------
2. ARSITEKTUR FOLDER & FILE PROYEK
--------------------------------------------------------------------------------

Proyek SIPANDU menerapkan arsitektur MVC (Model-View-Controller) yang dipecah
secara modular berdasarkan peran (role) agar kode rapi, aman, dan mudah dirawat:

Sipandu/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/        --> LoginController, Register, Forgot Password
│   │   │   ├── Dinas/       --> DinasDashboard, Puskesmas, Edukasi, LaporanBulanan
│   │   │   ├── Puskesmas/   --> Posyandu, Kader, Kegiatan, LaporanBulanan, Peserta
│   │   │   ├── Kader/       --> Peserta, Pemeriksaan, JadwalKegiatan, Monitoring, Imunisasi
│   │   │   └── Peserta/     --> PesertaDashboard, Keluarga, Peserta, Edukasi, Jadwal
│   │   ├── Middleware/
│   │   │   ├── EnsureUserHasRole.php      --> Gatekeeper hak akses role (RBAC)
│   │   │   └── EnsureUserIsPuskesmas.php  --> Validasi akun nakes Puskesmas
│   │   └── Requests/        --> Form Request Validation (LoginRequest, dsb.)
│   └── Models/
│       ├── User.php         --> Model autentikasi pengguna lintas role
│       ├── Dinas/           --> DinasKesehatan, Edukasi
│       ├── Puskesmas/       --> Puskesmas, Posyandu, LaporanBulanan, Pengaduan
│       ├── Kader/           --> JadwalKegiatan, Pemeriksaan, PemeriksaanBalita/Bumil/Lansia, Imunisasi
│       └── Peserta/         --> Keluarga, Peserta
├── bootstrap/app.php        --> Pusat inisialisasi Laravel (Routing & Alias Middleware)
├── config/app.php           --> Pengaturan Timezone ('Asia/Jakarta') & Locale ('id')
├── database/migrations/     --> Skema tabel & relasi Foreign Key PostgreSQL
├── resources/views/
│   ├── layouts/             --> Kerangka utama (app.blade.php, guest.blade.php, sidebar)
│   ├── components/          --> Komponen reusable (health-card, monitoring-chart, buttons)
│   ├── auth/                --> Halaman login, register, lupa password
│   └── dinas/, puskesmas/, kader/, peserta/ --> Tampilan terpisah per role
└── routes/
    ├── web.php              --> Pintu masuk rute utama & Multi-Role Redirection
    └── modules/             --> auth.php, dinas.php, puskesmas.php, kader.php, peserta.php

--------------------------------------------------------------------------------
3. PANDUAN CARA MEMBACA KODE, SIMBOL PHP, & QUERY SQL
--------------------------------------------------------------------------------

A. Konsep Dasar HTTP & Arsitektur Booting Laravel
   • GET /login vs POST /login:
     - Metode GET dipakai browser untuk meminta tampilan halaman (hanya membaca,
       seperti membuka halaman form login).
     - Metode POST dipakai untuk mengirimkan data input form (seperti email/No. KK
       dan password) dari browser ke server agar diproses dan divalidasi.
   • Alur public/index.php -> bootstrap/app.php:
     - public/index.php adalah satu-satunya gerbang depan (Front Controller) yang
       menerima request HTTP sambil menyembunyikan folder sensitif (app/, .env).
     - File ini memanggil bootstrap/app.php untuk memuat peta rute (routes/web.php)
       dan mendaftarkan alias middleware kustom ('role' dan 'puskesmas').
   • Notasi NamaController@namaMethod:
     - Simbol @ dibaca "di dalam / menjalankan fungsi". Contoh: LoginController@store
       berarti membuka file LoginController.php dan menjalankan method store().

B. Cara Membaca Simbol Sintaks PHP & Laravel di Depan Penguji
   • [LoginController::class, 'store']
     Cara baca: "Panggil file LoginController.php dan jalankan fungsi store() di dalamnya."
   • $request->user()->posyandu_id
     Cara baca: Tanda panah objek (->) dibaca dari kiri ke kanan:
     "Ambil data $request yang masuk -> cek objek user() yang sedang login -> ambil nilai kolom posyandu_id miliknya."
   • Peserta::forPosyandu($id)
     Cara baca: Titik dua ganda (::) memanggil method statis atau local query scope
     langsung dari class Model Peserta tanpa perlu membuat instance baru.
   • fn ($q) => $q->where('no_kk', $noKk)
     Cara baca: Arrow function untuk kondisi relasi:
     "Di mana (fn) pada tabel relasi tersebut, kolom no_kk bernilai sama dengan input $noKk."
   • match ($user->role) { ... }
     Cara baca: Percabangan modern PHP 8 (pengganti switch-case):
     "Cocokkan isi kolom role user; jika 'kader', langsung alihkan ke kader.dashboard."

C. Rumus 4 Langkah (R-M-C-V) Menelusuri Kode di Editor Saat Sidang
   Jika penguji meminta Anda membuka kode sumber secara langsung saat demo:
   1. R - Route (routes/modules/*.php)
      Buka file rute modul terkait (misal routes/modules/kader.php). Tunjukkan URL-nya dan middleware pelindungnya.
   2. M - Middleware (app/Http/Middleware/*.php)
      Jika ditanya keamanan akses, buka EnsureUserHasRole.php dan tunjukkan pengecekan role serta abort(403).
   3. C - Controller (app/Http/Controllers/...)
      Klik nama Controller di file rute (Ctrl + Klik) untuk melompat ke method index(), create(), atau store().
   4. V - View & Model (resources/views/... & app/Models/...)
      Tunjukkan query Eloquent pada Model dan perintah return view(...) di akhir Controller.

D. Cara Membaca Relasi Eloquent (ERD)
   • belongsTo (Milik dari)     : Tabel anak menyimpan Foreign Key induknya (Peserta belongsTo Keluarga).
   • hasMany (Memiliki banyak)  : Satu induk punya banyak anak (Keluarga hasMany Peserta).
   • hasOne (Memiliki satu)     : Relasi 1-ke-1 ke tabel detail medis (pemeriksaan_balita/bumil/lansia).
   • belongsToMany (Banyak-ke-banyak): Pakai tabel pivot peserta_kegiatan untuk mencatat absensi peserta.

E. Padanan Perintah Eloquent PHP & Raw Query SQL (PostgreSQL)

   1. Login Keluarga Berdasarkan No. KK (LoginController.php):
      Kode PHP:
        User::where('role', 'keluarga')
            ->whereHas('keluarga', fn ($q) => $q->where('no_kk', $noKk))
            ->first();
      Query SQL Mentah:
        SELECT * FROM "users" WHERE "role" = 'keluarga'
          AND EXISTS (SELECT 1 FROM "keluarga"
            WHERE "keluarga"."id" = "users"."keluarga_id"
              AND "no_kk" = '1802111002700001')
        LIMIT 1;

   2. Isolasi Data Posyandu Kader (Multi-Tenancy Scoping):
      Kode PHP:
        Peserta::forPosyandu($posyanduId)->orderBy('nama')->paginate(15);
      Query SQL Mentah:
        SELECT * FROM "peserta"
        WHERE EXISTS (SELECT 1 FROM "keluarga"
          WHERE "keluarga"."id" = "peserta"."keluarga_id"
            AND "posyandu_id" = 1)
        ORDER BY "nama" ASC LIMIT 15 OFFSET 0;

   3. Otomatisasi Absensi Pertemuan Posyandu (Pivot Sync):
      Kode PHP:
        $kegiatan->peserta()->syncWithoutDetaching([
            $peserta->id => ['status_kehadiran' => 'hadir']
        ]);
      Query SQL Mentah:
        INSERT INTO "peserta_kegiatan" ("kegiatan_id", "peserta_id", "status_kehadiran")
        VALUES (5, 2, 'hadir')
        ON CONFLICT ("kegiatan_id", "peserta_id")
        DO UPDATE SET "status_kehadiran" = 'hadir';

--------------------------------------------------------------------------------
4. BEDAH ALUR EKSEKUSI STEP-BY-STEP (CODE FLOW TRACING)
--------------------------------------------------------------------------------

================================================================================
SKENARIO 1: ALUR LOGIN UNIVERSAL (SEMUA ROLE: DINAS, PUSKESMAS, KADER, KELUARGA)
================================================================================

Ringkasan Alur (Flow Tracing):
  Form Login (@csrf)
    -> routes/modules/auth.php (POST /login)
    -> LoginRequest::rules() (Validasi Input)
    -> LoginController::store() (Cek Email vs No. KK)
    -> Auth::attempt() / authenticateFamily() -> Hash::check()
    -> routes/web.php (GET / -> match $user->role)
    -> Middleware (EnsureUserHasRole / EnsureUserIsPuskesmas)
    -> Dashboard Controller & View Blade Masing-masing Role

Rincian Langkah Demi Langkah (Logic & File yang Berjalan):

1. Tampilan Form Login [resources/views/auth/login.blade.php]
   Pengguna (Dinas, Puskesmas, Kader, atau Keluarga) membuka GET /login, lalu
   mengisi kolom "login" (Email untuk Dinas/Puskesmas/Kader, atau 16 digit No. KK
   untuk Keluarga) dan "password", lalu klik tombol Masuk. Form mengirim data
   beserta token keamanan @csrf.

2. Pintu Masuk Rute [routes/modules/auth.php]
   Request diterima pada rute Route::post('login', [LoginController::class, 'store'])
   setelah melewati middleware guest (memastikan belum punya sesi login) dan
   ValidateCsrfToken (memastikan request sah berasal dari form aplikasi).

3. Validasi Input Awal [app/Http/Requests/LoginRequest.php]
   Sebelum masuk ke Controller, Laravel menjalankan method rules() untuk memastikan
   field "login" dan "password" wajib diisi dan bertipe string. Jika kosong,
   request langsung dikembalikan ke form login dengan pesan error.

4. Pengecekan Logic Login [app/Http/Controllers/Auth/LoginController.php]
   Masuk ke method store(LoginRequest $request). Sistem membaca nilai input $login,
   lalu menjalankan percabangan: filter_var($login, FILTER_VALIDATE_EMAIL):
   • Jalur A - Petugas (Dinas, Puskesmas, Kader):
     Karena input berformat Email (hasilnya true), sistem menjalankan:
     Auth::attempt(['email' => $login, 'password' => $password], $remember)
   • Jalur B - Masyarakat (Keluarga):
     Karena input bukan Email melainkan 16 digit No. KK (hasilnya false), sistem
     memanggil method privat $this->authenticateFamily($noKk, $password, $remember).
     Method ini mencari user ber-role 'keluarga' yang berelasi dengan no_kk tersebut
     via whereHas('keluarga', fn($q) => $q->where('no_kk', $noKk)).

5. Verifikasi Password & Pembuatan Sesi [Database: users & sessions]
   Laravel mencocokkan password input dengan hash Bcrypt di database menggunakan
   Hash::check().
   • Jika salah: dikembalikan ke halaman login (back()->withErrors(...)).
   • Jika benar: sistem memanggil $request->session()->regenerate() (membuat ID
     sesi baru untuk keamanan dari pembajakan sesi), lalu me-redirect ke
     route('home') (GET /).

6. Penentu Arah Role [routes/web.php]
   Di rute GET /, sistem membaca role pengguna aktif ($user = auth()->user())
   lalu menjalankan percabangan match ($user->role):
   • 'dinas_kesehatan' atau 'dinas'     -> redirect()->route('dinas.dashboard')
   • 'tenaga_kesehatan' atau 'puskesmas'-> cek $user->puskesmas_id, lalu ke
                                           redirect()->route('puskesmas.dashboard')
   • 'kader' atau 'kader_posyandu'      -> redirect()->route('kader.dashboard')
   • 'keluarga' atau 'peserta'          -> redirect()->route('peserta.dashboard')

7. Penjagaan Hak Akses [app/Http/Middleware/EnsureUserHasRole.php]
   Sebelum dashboard dibuka, request wajib lolos dari middleware modul masing-masing:
   • Dinas     : routes/modules/dinas.php     (middleware auth + role:dinas)
   • Puskesmas : routes/modules/puskesmas.php (middleware auth + role:puskesmas + puskesmas)
   • Kader     : routes/modules/kader.php     (middleware auth + role:kader)
   • Keluarga  : routes/modules/peserta.php   (middleware auth + role:keluarga)
   Di method handle(), jika role cocok, diteruskan lewat return $next($request).
   Jika ada user mencoba membuka URL milik role lain, langsung ditolak dengan abort(403).

8. Eksekusi Controller & Tampilan Dashboard Tujuan
   Masing-masing controller mengambil data sesuai cakupannya lalu me-render View:
   • Dinas     : DinasDashboardController@index      -> dinas/dashboard.blade.php
   • Puskesmas : Puskesmas\DashboardController@index -> puskesmas/dashboard.blade.php
   • Kader     : Kader\DashboardController@index     -> kader/dashboard.blade.php
   • Keluarga  : PesertaDashboardController          -> peserta/dashboard.blade.php

================================================================================
SKENARIO 2: ALUR KADER MENCATAT HASIL PEMERIKSAAN BALITA
================================================================================

Ringkasan Alur (Flow Tracing):
  Form Pemeriksaan -> PemeriksaanController::store() -> Cek status_aktif
  -> Auto-Match Jadwal Hari Ini -> DB::transaction() (Header + Detail + Pivot)
  -> Kartu Kesehatan & Laporan Bulanan Otomatis Ter-update!

Rincian Langkah Demi Langkah:
1. Kader membuka GET /kader/pemeriksaan/create?peserta_id=1. View menggunakan
   Alpine.js untuk menampilkan kolom antropometri balita (BB, TB, Lingkar Kepala,
   Status Gizi) lalu mengirim form ke POST /kader/pemeriksaan.
2. Di app/Http/Controllers/Kader/PemeriksaanController.php method store(),
   sistem memvalidasi input numerik dan memastikan:
   - Peserta milik Posyandu kader tersebut.
   - $peserta->status_aktif == true (jika dinonaktifkan, ditolak).
3. Pencocokan Jadwal Otomatis:
   Sistem mencari jadwal kegiatan Posyandu pada tanggal pemeriksaan via
   JadwalKegiatan::forPosyandu($posyanduId)->whereDate('tanggal_kegiatan', ...)->first().
   Jika status jadwal masih 'terjadwal', otomatis diubah menjadi 'berlangsung'.
4. Transaksi Atomik (DB::transaction):
   a) INSERT ke tabel induk 'pemeriksaan' (peserta_id, kegiatan_id, tanggal).
   b) INSERT detail medis ke tabel 'pemeriksaan_balita' (BB, TB, LK, gizi).
   c) Absensi otomatis ke tabel pivot 'peserta_kegiatan' via
      $kegiatan->peserta()->syncWithoutDetaching([$peserta->id => ['status_kehadiran' => 'hadir']]).
5. Hasil: Grafik berat badan pada kartu kesehatan peserta langsung naik dan jumlah
   hadir/pemeriksaan pada laporan kegiatan tidak lagi bernilai 0.

================================================================================
SKENARIO 3: ALUR AKTIVASI / MENONAKTIFKAN STATUS PESERTA
================================================================================

Ringkasan Alur (Flow Tracing):
  Tombol di health-card.blade.php -> PATCH /kader/peserta/{id}/toggle-status
  -> PesertaController::toggleStatus() -> Update status_aktif (true/false)

Rincian Logika:
• Tombol Nonaktifkan / Aktifkan diletakkan di dalam Kartu Kesehatan / Detail
  Identitas peserta (resources/views/components/health-card.blade.php).
• Saat dinonaktifkan (status_aktif = false), peserta tetap ada di daftar Posyandu
  dan riwayat kesehatannya tetap bisa dilihat di Kartu Kesehatan, namun tombol
  Catat Pemeriksaan disembunyikan dan ditolak jika dipaksa di PemeriksaanController.
• Kader dapat mengaktifkan kembali statusnya kapan saja lewat 1 klik tombol
  "Aktifkan Kembali Peserta".

================================================================================
SKENARIO 4: ALUR JADWAL POSYANDU HINGGA LAPORAN BULANAN PUSKESMAS & DINAS
================================================================================

Ringkasan Alur (Flow Tracing):
  Puskesmas\KegiatanController::store() -> Cek Anti-Duplikasi Jadwal
  -> Kader Catat Pemeriksaan -> LaporanBulananController::buildReportData()
  -> Kirim ke Dinas Kesehatan

Rincian Logika:
1. Di form pembuatan jadwal Puskesmas (resources/views/puskesmas/kegiatan/form.blade.php),
   tombol submit otomatis didisable setelah klik pertama untuk mencegah double-click.
2. Di Puskesmas\KegiatanController@store, sistem mengecek apakah sudah ada jadwal
   dengan posyandu_id, tanggal_kegiatan, dan nama_kegiatan yang sama. Jika ada, ditolak.
3. Di Puskesmas\LaporanBulananController, fungsi buildReportData() merekap
   seluruh kegiatan Posyandu yang statusnya 'selesai' maupun yang sudah memiliki
   pemeriksaan berjalan (orWhereHas('pemeriksaans')) sehingga angka laporan akurat.
4. Saat Puskesmas menekan "Kirim ke Dinas", status laporan menjadi 'dikirim' dan
   langsung dapat dibaca oleh Dinas Kesehatan secara real-time.

--------------------------------------------------------------------------------
5. BEDAH SISTEM KEAMANAN & MIDDLEWARE
--------------------------------------------------------------------------------

1. EnsureUserHasRole.php (role:...)
   Lokasi: app/Http/Middleware/EnsureUserHasRole.php
   Tugas : Memvalidasi hak akses setiap rute modular. Mendukung Role Aliasing:
           dinas <-> dinas_kesehatan, puskesmas <-> tenaga_kesehatan,
           kader <-> kader_posyandu, keluarga <-> peserta.
           Jika role tidak cocok, langsung memutus request dengan HTTP 403 Forbidden.

2. EnsureUserIsPuskesmas.php (puskesmas)
   Lokasi: app/Http/Middleware/EnsureUserIsPuskesmas.php
   Tugas : Memastikan akun tidak hanya ber-role tenaga kesehatan, tetapi juga
           terikat secara sah dengan kolom puskesmas_id.

3. Data Isolation (Multi-Tenant Scoping)
   Model Peserta mendefinisikan local scope scopeForPosyandu($query, $posyanduId)
   yang menyaring data melalui relasi keluarga. Seluruh query pada controller Kader
   wajib memakai scope ini sehingga Kader Posyandu A tidak akan pernah bisa melihat
   atau mengubah data Posyandu B.

--------------------------------------------------------------------------------
6. STRUKTUR DATABASE & HUBUNGAN RELASI MODEL (ERD)
--------------------------------------------------------------------------------

Hierarki wilayah bertingkat:
dinas_kesehatan -> puskesmas -> posyandu -> keluarga -> peserta

Model Eloquent                 Tabel Database          Relasi Utama
----------------------------   ---------------------   -------------------------------------------------
User                           users                   belongsTo(Puskesmas), belongsTo(Posyandu), belongsTo(Keluarga)
Puskesmas                      puskesmas               hasMany(Posyandu), hasMany(LaporanBulanan), belongsTo(DinasKesehatan)
Posyandu                       posyandu                belongsTo(Puskesmas), hasMany(Keluarga), hasMany(JadwalKegiatan)
Keluarga                       keluarga                belongsTo(Posyandu), hasMany(Peserta), hasOne(User)
Peserta                        peserta                 belongsTo(Keluarga), hasMany(Pemeriksaan), hasMany(Imunisasi)
JadwalKegiatan                 kegiatan                belongsTo(Posyandu), hasMany(Pemeriksaan), belongsToMany(Peserta)
Pemeriksaan                    pemeriksaan             belongsTo(Peserta), belongsTo(JadwalKegiatan), hasOne(Balita/Bumil/Lansia)
PemeriksaanBalita/Bumil/Lansia pemeriksaan_balita/dll  belongsTo(Pemeriksaan) (Detail medis spesifik tiap kategori sasaran)

--------------------------------------------------------------------------------
7. SIMULASI PERTANYAAN SIDANG & KUNCI JAWABAN
--------------------------------------------------------------------------------

Q1: "Bagaimana cara sistem mengamankan hak akses agar Kader tidak bisa membuka
     halaman Puskesmas atau Dinas?"
Jawaban:
Sistem menerapkan middleware berlapis. Seluruh rute internal dilindungi middleware
auth untuk memastikan sesi aktif, lalu dikelompokkan berdasarkan modul di
routes/modules/ dan diproteksi middleware role:... (EnsureUserHasRole.php).
Middleware memeriksa $request->user()->role dan mencocokkannya dengan parameter
rute. Jika Kader mencoba membuka URL /dinas atau /puskesmas, sistem memutus
eksekusi dengan abort(403, 'Unauthorized').

Q2: "Mengapa akun keluarga bisa login menggunakan No. KK, sementara petugas
     menggunakan Email? Di mana kodenya?"
Jawaban:
Kode tersebut berada di App\Http\Controllers\Auth\LoginController.php pada method
store() menggunakan teknik Dual Identifier Authentication. Sistem memeriksa input
dengan filter_var($login, FILTER_VALIDATE_EMAIL). Jika berformat email, sistem
menjalankan standar Auth::attempt(). Jika berupa angka 16 digit No. KK, sistem
memanggil method privat authenticateFamily() yang mencari relasi keluarga
berdasarkan no_kk lalu memverifikasi password dengan Hash::check().

Q3: "Bagaimana data kesehatan balita, ibu hamil, dan lansia disimpan? Mengapa
     tidak dijadikan satu tabel saja?"
Jawaban:
Kami menerapkan normalisasi database dengan pola Header-Detail (Class Table
Inheritance). Tabel induk pemeriksaan menyimpan metadata umum transaksi (tanggal,
peserta, kegiatan), sedangkan variabel medis spesifik dipecah ke tabel
pemeriksaan_balita, pemeriksaan_bumil, dan pemeriksaan_lansia. Tujuannya mencegah
pemborosan kolom NULL (sparse columns), menjaga integritas tipe data, dan
memudahkan penambahan kategori sasaran baru di masa depan.

Q4: "Jika kader mencatat pemeriksaan, bagaimana data tersebut bisa otomatis masuk
     ke laporan bulanan Puskesmas dan Dinas?"
Jawaban:
Alurnya berantai: saat Kader menyimpan pemeriksaan di PemeriksaanController@store,
data langsung terikat pada kegiatan_id jadwal Posyandu dan mencatat kehadiran
peserta di tabel pivot peserta_kegiatan. Saat Puskesmas membuat laporan di
Puskesmas\LaporanBulananController@store, fungsi buildReportData() mengagregasi
seluruh data pertemuan Posyandu binaannya dalam bulan tersebut. Begitu status
laporan diubah menjadi dikirim, Dinas Kesehatan dapat langsung meninjaunya secara
real-time.

Q5: "Apa yang terjadi jika peserta posyandu dinonaktifkan? Apakah datanya hilang
     dari database?"
Jawaban:
Data tidak dihapus (Soft Deactivation), melainkan menggunakan kolom boolean
status_aktif pada tabel peserta. Riwayat kesehatan tetap tersimpan utuh dan dapat
diakses kapan saja. Pembatasan hanya berlaku pada penginputan pemeriksaan baru
selama status nonaktif, dan Kader dapat mengaktifkannya kembali satu kali klik
lewat tombol "Aktifkan Kembali Peserta".

Q6: "Bagaimana Anda mencegah data Posyandu satu tertukar dengan Posyandu lain di
     akun Kader?"
Jawaban:
Menggunakan prinsip Multi-Tenancy Scoping lewat local query scope
Peserta::forPosyandu($request->user()->posyandu_id). Setiap query SQL otomatis
menyertakan filter WHERE posyandu_id = ? sehingga secara sistematis Kader hanya
dapat mengakses data wilayah Posyandu tempatnya bertugas.

--------------------------------------------------------------------------------
8. URUTAN REKOMENDASI ALUR DEMO SAAT PRESENTASI (10 - 15 MENIT)
--------------------------------------------------------------------------------

1. Akun Dinas Kesehatan (dinas@gmail.com):
   Tunjukkan dashboard wilayah (jumlah Puskesmas, Posyandu, total warga terpantau),
   menu manajemen Puskesmas, dan fitur unggah materi Edukasi.

2. Akun Puskesmas (puskesmas@gmail.com):
   Tunjukkan pengelolaan unit Posyandu, pembuatan jadwal kegiatan Posyandu, dan
   pembuatan akun petugas Kader.

3. Akun Kader Posyandu (kader@gmail.com):
   Tunjukkan jadwal kegiatan hari ini, demonstrasikan fitur aktivasi kembali
   peserta nonaktif, catat pemeriksaan baru untuk Balita, tunjukkan grafik
   pertumbuhan berat badan yang langsung naik otomatis, lalu selesaikan pertemuan
   dengan catatan evaluasi.

4. Akun Keluarga / Peserta (Login No. KK: 1802111002700001):
   Tekankan kemudahan masyarakat login tanpa email cukup dengan 16 digit No. KK.
   Tunjukkan Buku Kesehatan (KMS Digital), grafik tumbuh kembang anak, dan
   jadwal Posyandu berikutnya.

5. Kembali ke Puskesmas & Dinas (Penutupan End-to-End):
   Tunjukkan laporan bulanan di Puskesmas yang otomatis ter-update dari input
   Kader tadi, kirim laporan ke Dinas, lalu buka di akun Dinas Kesehatan untuk
   membuktikan integrasi data real-time.
================================================================================
