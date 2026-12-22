<?php
/** @var array $settings */
/** @var string $name */
?>
<section class="hero" id="home">
    <canvas id="particle-canvas"></canvas>
    <div class="hero-content page-enter">
        <span class="hero-label">
            <i class="fa-solid fa-code"></i>
            Himpunan Mahasiswa Teknik Informatika
        </span>
        <h1><?= h($name) ?><br><span id="typewriter"></span></h1>
        <p class="hero-desc">
            Menjadi wadah bagi mahasiswa Teknik Informatika Universitas Dian Nusantara untuk
            mengembangkan potensi, menyalurkan aspirasi, serta membangun kolaborasi di bidang teknologi.
        </p>
        <div class="hero-actions">
            <a class="btn-primary magnetic" href="#about">
                <i class="fa-solid fa-circle-info"></i> Kenali HIMTI
            </a>
            <a class="btn-outline-white magnetic" href="#aspirasi">
                <i class="fa-regular fa-comment-dots"></i> Sampaikan Aspirasi
            </a>
        </div>
    </div>
    <div class="hero-scroll">
        <div class="scroll-dot"></div>
        <span>SCROLL</span>
    </div>
</section>