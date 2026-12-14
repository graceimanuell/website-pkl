
<section id="project" class="project-section">

    <div class="project-container">

        <p class="section-label">03 — Proyek</p>

        <h2>SMM-WordPress.</h2>

        <p class="project-intro">
            Salah satu proyek yang saya kerjakan selama
            melaksanakan Praktik Kerja Lapangan.
        </p>

        <div class="project-featured">

            <!-- CAROUSEL FOTO PROJECT -->
            <div class="project-image project-carousel"
                 data-images="{{ json_encode([
                    asset('images/project-1/photo-1.png'),
                    asset('images/project-1/photo-2.png'),
                    asset('images/project-1/photo-3.png'),
                    asset('images/project-1/photo-4.png'),
                    asset('images/project-1/photo-5.png'),
                    asset('images/project-1/photo-6.png'),
                    asset('images/project-1/photo-7.png'),
                    asset('images/project-1/photo-8.png'),
                    asset('images/project-1/photo-9.png')
                 ]) }}">

                <img class="project-carousel-image"
                     src="{{ asset('images/project-1/photo-1.png') }}"
                     alt="Social Media Management WordPress">

                <button class="project-carousel-btn prev"
                        type="button"
                        aria-label="Foto sebelumnya">
                    &#10094;
                </button>

                <span class="project-carousel-counter">01 / 09</span>

                <button class="project-carousel-btn next"
                        type="button"
                        aria-label="Foto berikutnya">
                    &#10095;
                </button>

            </div>

            <!-- INFORMASI PROJECT -->
            <div class="project-featured-content">

                <span class="project-number">01 / PROYEK</span>

                <h3>Social Media Management</h3>

                <p class="project-description">
                    Website Social Media Management yang dikembangkan
                    menggunakan WordPress untuk menampilkan layanan
                    pengelolaan media sosial.
                </p>

                <button type="button"
                        class="project-detail-btn"
                        onclick="openProject(0)">
                    Lihat Detail <span>↗</span>
                </button>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     PROJECT DETAIL MODAL
===================================== -->

<div class="project-modal" id="projectModal">

    <div class="project-modal-content">

        <!-- HEADER -->
        <div class="project-modal-header">

            <span class="project-number">DETAIL PROYEK — SMM</span>

            <button type="button"
                    class="project-modal-close"
                    onclick="closeProject()"
                    aria-label="Tutup">
                &times;
            </button>

        </div>

        <h2>Social Media Management</h2>

        <p class="modal-subtitle">
            Pengembangan website untuk layanan pengelolaan media sosial.
        </p>


        <!-- 01. DESKRIPSI DAN FOTO UTAMA -->
        <div class="modal-overview">

            <div class="modal-overview-text">

                <span class="modal-label">01 — DESKRIPSI PROYEK</span>

                <p>
                    Website Social Media Management dikembangkan
                    menggunakan WordPress untuk menyampaikan informasi
                    mengenai layanan pengelolaan media sosial kepada
                    calon klien.
                </p>

                <div class="modal-purpose">

                    <h4>Tujuan Proyek</h4>

                    <p>
                        Memperkenalkan layanan Social Media Management
                        melalui website yang informatif dan mudah dipahami.
                    </p>

                </div>

            </div>

            <div class="modal-overview-image">

                <img src="{{ asset('images/project-1/photo-16.png') }}"
                     alt="Tampilan website Social Media Management">

            </div>

        </div>


        <!-- 02. INFORMASI PROYEK -->
        <div class="modal-section">

            <span class="modal-label">02 — INFORMASI PROYEK</span>

            <div class="modal-info-grid">

                <div>
                    <h4>Tools yang Digunakan</h4>
                    <p>WordPress</p>
                </div>

                <div>
                    <h4>Jenis Proyek</h4>
                    <p>UI Design dan WordPress Development</p>
                </div>

                <div>
                    <h4>Kontribusi Saya</h4>
                    <p>
                        Menyesuaikan tampilan website, menyusun elemen
                        halaman, dan melakukan revisi.
                    </p>
                </div>

            </div>

        </div>


        <!-- 03. ISI HALAMAN WEBSITE -->
        <div class="modal-section">

            <span class="modal-label">03 — ISI HALAMAN WEBSITE</span>

            <div class="modal-page-list">

                <div>
                    <span>01</span>
                    <p>Hero</p>
                </div>

                <div>
                    <span>02</span>
                    <p>Masalah</p>
                </div>

                <div>
                    <span>03</span>
                    <p>Layanan Kami</p>
                </div>

                <div>
                    <span>04</span>
                    <p>Cara Kerja</p>
                </div>

                <div>
                    <span>05</span>
                    <p>Hasil / Portofolio</p>
                </div>

                <div>
                    <span>06</span>
                    <p>Testimoni</p>
                </div>

                <div>
                    <span>07</span>
                    <p>Paket Harga</p>
                </div>

                <div>
                    <span>08</span>
                    <p>FAQ</p>
                </div>

                <div>
                    <span>09</span>
                    <p>CTA Penutup</p>
                </div>

            </div>

        </div>


        <!-- 04. PROSES PENGERJAAN -->
        <div class="modal-section">

            <span class="modal-label">04 — PROSES PENGERJAAN</span>

            <p class="modal-section-description">
                Dokumentasi beberapa tahapan selama proses pengembangan
                website Social Media Management.
            </p>

            <!-- PROCESS CAROUSEL -->
            <div class="modal-process-carousel"
                 data-images="{{ json_encode([
                    asset('images/project-1/process-1.png'),
                    asset('images/project-1/process-2.png'),
                    asset('images/project-1/process-3.png'),
                    asset('images/project-1/process-4.png'),
                    asset('images/project-1/process-5.png'),
                    asset('images/project-1/process-6.png'),
                    asset('images/project-1/process-7.png'),
                    asset('images/project-1/process-8.png'),
                    asset('images/project-1/process-9.png')
                 ]) }}">

                <div class="process-carousel-stage">

                    <img class="process-photo side-photo left-photo"
                         src=""
                         alt="Proses pengerjaan sebelumnya">

                    <img class="process-photo main-photo"
                         src=""
                         alt="Dokumentasi proses pengerjaan">

                    <img class="process-photo side-photo right-photo"
                         src=""
                         alt="Proses pengerjaan berikutnya">

                    <button type="button"
                            class="process-arrow process-prev"
                            aria-label="Foto sebelumnya">
                        &#10094;
                    </button>

                    <button type="button"
                            class="process-arrow process-next"
                            aria-label="Foto berikutnya">
                        &#10095;
                    </button>

                </div>

                <div class="process-carousel-controls">

                    <span class="process-counter">01 / 09</span>

                    <div class="process-dots"></div>

                </div>

            </div>

        </div>


        <!-- 05. PEMBELAJARAN -->
        <div class="modal-section">

            <span class="modal-label">05 — PEMBELAJARAN</span>

            <p>
                Melalui proyek ini, saya memperoleh pengalaman dalam
                mengembangkan website, mengatur elemen halaman, dan
                menyesuaikan tampilan berdasarkan kebutuhan proyek.
            </p>

        </div>

    </div>

</div>
