<?php /** @var array $programs */ ?>
<section class="section soft" id="program">
    <div class="section-heading reveal">
        <span>RENCANA ORGANISASI</span>
        <h2>Program Kerja</h2>
    </div>
    <div class="card-grid">
        <?php foreach ($programs as $p): ?>
            <article class="content-card reveal">
                <?php if (!empty($p['thumbnail_url'])): ?>
                    <img class="card-image" src="<?= h($p['thumbnail_url']) ?>" alt="">
                <?php endif; ?>
                <h3><?= h($p['name']) ?></h3>
                <p><?= h($p['description'] ?? '') ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>