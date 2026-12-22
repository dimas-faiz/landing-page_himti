<?php /** @var array $leaders */ ?>
<section class="section" id="pengurus">
    <div class="section-heading reveal">
        <span>STRUKTUR ORGANISASI</span>
        <h2>Kepengurusan</h2>
    </div>
    <div class="card-grid">
        <?php foreach ($leaders as $l): ?>
            <article class="person-card reveal">
                <?php if (!empty($l['photo_url'])): ?>
                    <img src="<?= h($l['photo_url']) ?>" alt="<?= h($l['name']) ?>">
                <?php else: ?>
                    <div class="photo-placeholder">H</div>
                <?php endif; ?>
                <h3><?= h($l['name']) ?></h3>
                <p><?= h($l['position']) ?></p>
                <small><?= h($l['period'] ?? '') ?></small>
            </article>
        <?php endforeach; ?>
    </div>
</section>