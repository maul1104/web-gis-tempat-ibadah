<?php
require_once __DIR__ . '/../app/config/init.php';

$page_title = 'FAQ';
?>

<?php require_once __DIR__ . '/../layouts/public/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/public/navbar.php'; ?>

<section class="sp" style="padding-top:140px;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="slbl">FAQ</span>
            <h2 class="stitle">
                Pertanyaan yang <span class="gt">Sering Diajukan</span>
            </h2>

            <p class="ssub mx-auto">
                Kumpulan pertanyaan yang sering ditanyakan oleh masyarakat mengenai Web GIS Persebaran Tempat Ibadah Kota Merauke.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="accordion acco" id="faqAccordion">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button
                                class="accordion-button"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq1">

                                Apa fungsi Web GIS Tempat Ibadah?
                            </button>
                        </h2>

                        <div
                            id="faq1"
                            class="accordion-collapse collapse show"
                            data-bs-parent="#faqAccordion">

                            <div class="accordion-body">
                                Web GIS Tempat Ibadah digunakan untuk menampilkan persebaran lokasi tempat ibadah di Kota Merauke dalam bentuk peta digital sehingga masyarakat dapat menemukan lokasi tempat ibadah dengan mudah.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq2">

                                Apakah masyarakat harus login untuk menggunakan sistem?
                            </button>
                        </h2>

                        <div
                            id="faq2"
                            class="accordion-collapse collapse"
                            data-bs-parent="#faqAccordion">

                            <div class="accordion-body">
                                Tidak. Seluruh masyarakat dapat melihat peta, informasi, jadwal ibadah, galeri, dan detail tempat ibadah tanpa login.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq3">

                                Siapa yang dapat login ke sistem?
                            </button>
                        </h2>

                        <div
                            id="faq3"
                            class="accordion-collapse collapse"
                            data-bs-parent="#faqAccordion">

                            <div class="accordion-body">
                                Login hanya diperuntukkan bagi Super Admin dan Admin Tempat Ibadah yang telah terdaftar pada sistem.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq4">

                                Apakah data lokasi tempat ibadah dapat dipercaya?
                            </button>
                        </h2>

                        <div
                            id="faq4"
                            class="accordion-collapse collapse"
                            data-bs-parent="#faqAccordion">

                            <div class="accordion-body">
                                Ya. Data lokasi dan informasi tempat ibadah dikelola oleh administrator sistem dan diverifikasi sebelum ditampilkan kepada masyarakat.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq5">

                                Bagaimana cara menuju lokasi tempat ibadah?
                            </button>
                        </h2>

                        <div
                            id="faq5"
                            class="accordion-collapse collapse"
                            data-bs-parent="#faqAccordion">

                            <div class="accordion-body">
                                Pada halaman detail tempat ibadah tersedia tombol <strong>Rute ke Lokasi</strong> yang akan mengarahkan pengguna ke Google Maps untuk mendapatkan petunjuk arah menuju lokasi tempat ibadah.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq6">

                                Apakah jadwal ibadah selalu diperbarui?
                            </button>
                        </h2>

                        <div
                            id="faq6"
                            class="accordion-collapse collapse"
                            data-bs-parent="#faqAccordion">

                            <div class="accordion-body">
                                Jadwal ibadah diperbarui oleh Admin Tempat Ibadah masing-masing sehingga masyarakat dapat memperoleh informasi terbaru mengenai kegiatan dan jadwal ibadah.
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12">

                <div class="gc p-5 text-center">

                    <i class="fa-solid fa-circle-question mb-3"
                       style="font-size:60px;color:var(--pur);"></i>

                    <h4>Masih Ada Pertanyaan?</h4>

                    <p class="mb-4" style="color:var(--tx2);">
                        Jika Anda masih memiliki pertanyaan mengenai sistem ini,
                        silakan hubungi administrator.
                    </p>

                    <a href="<?= BASE_URL ?>/kontak.php"
                       class="bgrd btn px-4 py-2">
                        Hubungi Kami
                    </a>

                </div>

            </div>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/../layouts/public/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/public/scripts.php'; ?>