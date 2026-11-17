<style>
    /* Membuat halaman mengambil tinggi penuh layar */
    html,
    body {
        height: 100%;
        margin: 0;
    }

    body {
        display: flex;
        flex-direction: column;
    }

    /* Bagian konten utama akan mengisi sisa ruang */
    .page-wrapper {
        flex: 1 0 auto;
    }

    /* Footer selalu di paling bawah dengan aksen warna */
    footer.footer {
        flex-shrink: 0;
        border-top: 3px solid #0d6efd;
        /* Garis aksen warna biru di bagian atas footer */
        background-color: #5dd4ff;
        /* Warna latar belakang footer */
        padding: 1rem 0;
    }
</style>

<!-- KONTEN UTAMA HALAMAN ANDA -->
<div class="page-wrapper">
    <!-- Isi halaman admin / tabel / konten utama di sini -->
</div>

<!-- FOOTER DI PALING BAWAH -->
<footer class="footer footer-transparent d-print-none">
    <div class="container-xl">
        <div class="row text-center align-items-center flex-row-reverse">
            <div class="col-lg-auto ms-lg-auto">
                <ul class="list-inline list-inline-dots mb-0">
                    <li class="list-inline-item">
                        <a href="#" class="link-secondary">Documentation</a>
                    </li>
                    <li class="list-inline-item">
                        <a href="#" class="link-secondary">License</a>
                    </li>
                    <li class="list-inline-item">
                        <a href="#" class="link-secondary">Source code</a>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                <ul class="list-inline list-inline-dots mb-0">
                    <li class="list-inline-item">
                        Copyright © 2026 <a href="#" class="text-primary fw-bold">Your company</a>. All rights
                        reserved.
                    </li>
                    <li class="list-inline-item">
                        <a href="#" class="link-secondary">v1.0.0</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>
