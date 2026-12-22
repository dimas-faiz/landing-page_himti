<?php
/** @var array $profile */
/** @var array $visions */
?>
<section class="section" id="about">
    <div class="about-header reveal">
        <?php if (!empty($profile['logo_url'])): ?>
            <img src="<?= h($profile['logo_url']) ?>" alt="Logo <?= h($profile['title'] ?? 'HIMTI') ?>" class="org-logo">
        <?php endif; ?>
        <div class="section-heading">
            <span>ABOUT US</span>
            <h2><?= h($profile['title'] ?? 'Mengenal HIMTI UNDIRA') ?></h2>
        </div>
    </div>

    <p class="reveal">
        <?= nl2br(h($profile['description'] ?? 'Informasi profil organisasi akan ditampilkan di sini setelah dikelola melalui panel admin.')) ?>
    </p>

    <?php if (!empty($profile['history'])): ?>
        <h3 class="reveal">Sejarah</h3>
        <p class="reveal"><?= nl2br(h($profile['history'])) ?></p>
    <?php endif; ?>

    <?php if (!empty($visions)): ?>
        <div class="card-grid" style="margin-top: 48px;">
            <?php foreach ($visions as $v): ?>
                <article class="content-card reveal">
                    <small><?= h(ucfirst($v['type'])) ?></small>
                    <p><?= nl2br(h($v['content'])) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>