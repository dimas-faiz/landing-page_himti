<?php /** @var array $galleries */ ?>
<section class="section" id="galeri">
    <div class="section-heading reveal">
        <span>DOKUMENTASI</span>
        <h2>Galeri</h2>
    </div>
    <div class="gallery-grid">
        <?php foreach ($galleries as $g): ?>
            <figure class="reveal" data-src="<?= h($g['image_url']) ?>">
                <img src="<?= h($g['image_url']) ?>" alt="<?= h($g['caption'] ?? 'Dokumentasi HIMTI') ?>" loading="lazy">
                <figcaption><?= h($g['caption'] ?? '') ?></figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
</section>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true">
    <button class="lightbox-close" id="lightbox-close" aria-label="Tutup">
        <i class="fa-solid fa-xmark"></i>
    </button>
    <img id="lightbox-img" src="" alt="">
</div>