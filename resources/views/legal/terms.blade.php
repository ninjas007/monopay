<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Syarat dan Ketentuan | FinanceFlow</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#f5f8f6] text-[#17231d]">
    <main class="mx-auto max-w-3xl px-5 py-10 sm:px-8 sm:py-16">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-lg font-extrabold">
            <span class="grid size-10 place-items-center rounded-xl bg-[#17231d] text-[#78c695]">F</span>
            FinanceFlow
        </a>

        <article class="mt-10 rounded-3xl border border-[#dce8df] bg-white p-6 shadow-[0_12px_35px_rgba(23,35,29,0.06)] sm:p-10">
            <p class="text-sm font-bold uppercase tracking-[.18em] text-[#4e9f75]">Dokumen hukum</p>
            <h1 class="mt-3 text-3xl font-extrabold sm:text-4xl">Syarat dan Ketentuan</h1>
            <p class="mt-3 text-sm text-[#6f8277]">Terakhir diperbarui: 31 Desember 2026</p>

            <div class="mt-8 space-y-7 leading-7 text-[#52665a]">
                <section>
                    <h2 class="text-xl font-extrabold text-[#17231d]">1. Ketentuan Penggunaan</h2>
                    <p class="mt-2">Dengan mengakses atau menggunakan FinanceFlow melalui https://jualanfile.com, Anda menyetujui syarat dan ketentuan ini. Jika Anda tidak setuju, jangan gunakan layanan ini.</p>
                </section>

                <section>
                    <h2 class="text-xl font-extrabold text-[#17231d]">2. Deskripsi Layanan</h2>
                    <p class="mt-2">FinanceFlow membantu pengguna mencatat, mengelompokkan, dan melihat ringkasan transaksi keuangan pribadi. Layanan dapat menyimpan data di database aplikasi atau, atas pilihan pengguna, di Google Spreadsheet milik pengguna.</p>
                </section>

                <section>
                    <h2 class="text-xl font-extrabold text-[#17231d]">3. Akun dan Keamanan</h2>
                    <p class="mt-2">Anda bertanggung jawab menjaga kerahasiaan akun dan akses Anda. Berikan informasi yang akurat, jangan membagikan akses akun kepada pihak lain, dan segera laporkan penggunaan yang tidak sah.</p>
                </section>

                <section>
                    <h2 class="text-xl font-extrabold text-[#17231d]">4. Integrasi Google</h2>
                    <p class="mt-2">Penggunaan Google Sheets bersifat opsional. Dengan menghubungkan akun Google, Anda memberikan izin terbatas kepada FinanceFlow untuk membaca status otorisasi dan menulis data transaksi ke spreadsheet yang Anda pilih. Anda dapat mencabut akses melalui pengaturan aplikasi atau Google Account Permissions.</p>
                </section>

                <section>
                    <h2 class="text-xl font-extrabold text-[#17231d]">5. Penggunaan yang Dilarang</h2>
                    <p class="mt-2">Anda dilarang menyalahgunakan layanan, melakukan akses tanpa izin, mencoba mengganggu sistem, menyebarkan malware, atau menggunakan aplikasi untuk aktivitas ilegal. Anda juga tidak boleh menggunakan layanan untuk memindahkan, mengakses, atau mengelola dana bank tanpa kewenangan yang sah.</p>
                </section>

                <section>
                    <h2 class="text-xl font-extrabold text-[#17231d]">6. Data dan Backup</h2>
                    <p class="mt-2">Anda tetap bertanggung jawab menjaga salinan data penting. FinanceFlow berusaha menyediakan penyimpanan yang andal, namun tidak menjamin tidak akan terjadi kehilangan data akibat gangguan sistem, kesalahan pengguna, atau kejadian di luar kendali kami.</p>
                </section>

                <section>
                    <h2 class="text-xl font-extrabold text-[#17231d]">7. Batas Tanggung Jawab</h2>
                    <p class="mt-2">FinanceFlow adalah alat pencatatan dan bukan lembaga keuangan, penasihat investasi, atau sistem pembayaran. Layanan disediakan sebagaimana adanya. Kami tidak bertanggung jawab atas keputusan keuangan yang dibuat berdasarkan data atau ringkasan dalam aplikasi.</p>
                </section>

                <section>
                    <h2 class="text-xl font-extrabold text-[#17231d]">8. Penonaktifan dan Penghapusan</h2>
                    <p class="mt-2">Anda dapat mencabut integrasi Google atau mengakhiri penggunaan akun. Kami dapat menonaktifkan atau membatasi akses jika syarat ini dilanggar atau diperlukan untuk keamanan layanan.</p>
                </section>

                <section>
                    <h2 class="text-xl font-extrabold text-[#17231d]">9. Perubahan Ketentuan</h2>
                    <p class="mt-2">Ketentuan ini dapat diperbarui. Tanggal pembaruan akan ditampilkan di halaman ini. Penggunaan layanan setelah perubahan berarti Anda menerima ketentuan yang diperbarui.</p>
                </section>

                <section>
                    <h2 class="text-xl font-extrabold text-[#17231d]">10. Kontak</h2>
                    <p class="mt-2">Untuk pertanyaan atau permintaan terkait layanan dan ketentuan ini, hubungi pemilik melalui informasi kontak yang tersedia pada situs https://jualanfile.com.</p>
                </section>
            </div>

            <div class="mt-10 flex gap-5 border-t border-[#edf2ee] pt-6 text-sm font-semibold">
                <a href="{{ route('privacy-policy') }}" class="text-[#34724f]">Kebijakan Privasi</a>
                <a href="{{ route('home') }}" class="text-[#6f8277]">Kembali ke beranda</a>
            </div>
        </article>
    </main>
</body>
</html>
