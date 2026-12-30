# FinanceFlow Project Skills

Pedoman utama untuk semua perubahan frontend dan backend di proyek ini.

## Frontend

- Gunakan Laravel Blade, Tailwind CSS v4, dan asset pipeline Vite yang sudah tersedia.
- Seluruh halaman publik dan halaman terautentikasi harus memakai shell mobile-first dengan `w-full max-w-[480px]`, terpusat di desktop, dan tidak overflow di layar kecil.
- Jangan membuat breakpoint desktop yang menyebabkan konten di dalam shell 480px menjadi terlalu sempit. Gunakan satu kolom untuk form, kartu, dan daftar kecuali ada alasan UX yang jelas.
- Pertahankan gaya visual FinanceFlow: hijau gelap `#17231d`, mint `#4e9f75`/`#78c695`, latar lembut `#f5f8f6`, radius besar, dan tipografi Plus Jakarta Sans.
- Gunakan skala UI yang compact dan proporsional: ukuran teks dasar sekitar `15px`, tombol/form sekitar `14px`, padding tombol secukupnya, dan hindari heading atau tombol yang memenuhi layar mobile.
- Gunakan semantic HTML, label input yang terhubung dengan `for`/`id`, focus state yang terlihat, autocomplete yang sesuai, dan tombol dengan `type` eksplisit.
- Reuse layout dan komponen Blade yang ada. Jangan menduplikasi navigasi, shell, atau token warna tanpa kebutuhan.
- Untuk kategori transaksi, gunakan input teks dengan `datalist` berisi saran umum (Makan, Transportasi, Belanja, Tagihan, Gaji, Lainnya), sehingga pengguna tetap bisa memilih atau mengetik kategori sendiri.
- Setiap perubahan UI harus diuji pada viewport sekitar 375px, 480px, dan desktop. Pastikan tidak ada horizontal overflow.

## Backend

- Ikuti struktur Laravel yang sudah ada: routes tipis, controller untuk alur bisnis, model untuk relasi/casting, dan migration untuk perubahan database.
- Validasi semua input pengguna di server menggunakan Form Request atau validasi controller yang jelas. Jangan mengandalkan validasi HTML saja.
- Gunakan route model binding, policy/auth middleware, dan mass-assignment protection (`$fillable`/`$guarded`) sesuai kebutuhan.
- Simpan nominal sebagai tipe numerik database yang tepat; format Rupiah hanya di view/presenter.
- Gunakan transaksi database untuk operasi yang mengubah beberapa record dan pastikan operasi delete/update terotorisasi.
- Fitur report harus membatasi data berdasarkan `user_id`, menerima filter tanggal yang tervalidasi, dan menjaga export tetap kompatibel dengan Excel tanpa membocorkan data pengguna lain.
- Pengaturan sumber data harus disimpan per user. Mode database memakai tabel transaksi lokal; mode Google Sheets tidak boleh dianggap aktif sebelum autentikasi Google/API benar-benar dikonfigurasi dan diuji.
- Jangan menaruh secret, credential, atau konfigurasi environment di source code. Gunakan `.env` dan `config/`.
- Pertahankan kompatibilitas dengan endpoint dan route yang sudah dipakai view. Perubahan kontrak harus disertai pembaruan semua consumer.

## Quality gate

- Sebelum selesai, cek Blade syntax, route yang dipakai, dan perubahan file dengan `git diff` bila repository Git tersedia.
- Jalankan test Laravel yang relevan dan `npm.cmd run build` bila perubahan menyentuh CSS/JS. Jika environment memblokir command, laporkan secara eksplisit.
- Hindari perubahan di luar scope. Dokumentasikan keputusan UI/backend yang tidak biasa di commit atau komentar singkat.
