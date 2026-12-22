<?php /** @var array $divisions */ ?>
<section class="section soft" id="divisi">
    <div class="section-heading reveal">
        <span>BIDANG KERJA</span>
        <h2>Divisi HIMTI</h2>
    </div>
    <div class="card-grid">
        <?php foreach ($divisions as $d): ?>
            <article class="content-card reveal">
                <div class="division-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <h3><?= h($d['name']) ?></h3>
                <p><?= h($d['description'] ?? '') ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>