<?php

declare(strict_types=1);

/** @var array<int, array<string, mixed>> $categories */
?>
<section class="home-categories-band">
    <div class="container">
        <p class="band-label">Catégories</p>
        <div class="band-links">
            <?php foreach ($categories as $categorie) : ?>
                <a href="/categorie/<?= (int) $categorie['id'] ?>">
                    <?= htmlspecialchars((string) $categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="home-ways-to-wear">
    <div class="container">
        <h2>Quatre façons de s'habiller</h2>

        <?php if (!empty($categories)) : ?>
            <div class="categories-grid">
                <?php foreach ($categories as $categorie) : ?>
                    <?php
                    $id = (int) $categorie['id'];
                    $nom = htmlspecialchars((string) $categorie['nom'], ENT_QUOTES, 'UTF-8');
                    $description = htmlspecialchars((string) ($categorie['description'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $image = htmlspecialchars((string) ($categorie['image'] ?? ''), ENT_QUOTES, 'UTF-8');
                    ?>
                    <article class="category-card">
                        <a href="/categorie/<?= $id ?>">
                            <?php if ($image !== '') : ?>
                                <img src="/<?= ltrim($image, '/') ?>" alt="<?= $nom ?>">
                            <?php endif; ?>
                            <h3><?= $nom ?></h3>
                            <?php if ($description !== '') : ?>
                                <p><?= $description ?></p>
                            <?php endif; ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p>Aucune catégorie disponible pour le moment.</p>
        <?php endif; ?>
    </div>
</section>
