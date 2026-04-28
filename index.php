<?php
$page_title = 'Magic Brush — L\'excellence du toilettage pour vos animaux';
require_once 'includes/header.php';
require_once 'includes/db.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 3");
$featured_products = $stmt->fetchAll();
?>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-blob hero-blob-1"></div>
    <div class="hero-blob hero-blob-2"></div>
    <div class="hero-blob hero-blob-3"></div>

    <div class="container hero-inner">
        <div class="hero-layout">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="ph-fill ph-star" style="color:#F5C842;"></i>
                    +2 000 animaux heureux
                </div>
                <h1>Le soin qu'ils <span>méritent vraiment</span></h1>
                <p class="hero-desc">Découvrez notre gamme exclusive de brosses de toilettage premium. Pensées pour leur bien-être, conçues pour votre confort.</p>
                <div class="hero-cta">
                    <a href="catalogue.php?espece=chien" class="btn btn-secondary">
                        <i class="ph-fill ph-dog"></i> Pour les chiens
                    </a>
                    <a href="catalogue.php?espece=chat" class="btn btn-outline">
                        <i class="ph-fill ph-cat"></i> Pour les chats
                    </a>
                </div>
                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-num">2 000+</div>
                        <div class="hero-stat-label">Clients satisfaits</div>
                    </div>
                    <div>
                        <div class="hero-stat-num">50+</div>
                        <div class="hero-stat-label">Produits premium</div>
                    </div>
                    <div>
                        <div class="hero-stat-num">4.9★</div>
                        <div class="hero-stat-label">Note moyenne</div>
                    </div>
                </div>
            </div>

            <div class="hero-image-wrap">
                <img src="assets/img/hero-dog.png" alt="Chien toiletté avec Magic Brush" class="hero-img">
            </div>
        </div>
    </div>
</section>

<!-- ===== CATÉGORIES ===== -->
<section class="section" style="background:var(--white);">
    <div class="container">
        <div class="section-header reveal">
            <div class="section-tag">Nos Collections</div>
            <h2>Trouvez la brosse <span class="gradient-text">idéale</span></h2>
            <p class="section-subtitle">Nos outils s'adaptent à chaque type de pelage et à chaque animal</p>
        </div>

        <div class="cat-grid">
            <div class="cat-card cat-teal reveal reveal-delay-1">
                <div class="cat-card-bg"></div>
                <div class="cat-card-deco">🐕</div>
                <div class="cat-card-content">
                    <span class="cat-card-icon"><i class="ph-fill ph-dog"></i></span>
                    <h3>Chiens</h3>
                    <p>Brosses pour poils courts, longs ou épais. Du Labrador au Caniche.</p>
                    <a href="catalogue.php?espece=chien" class="btn btn-outline">Voir la sélection</a>
                </div>
            </div>

            <div class="cat-card cat-coral reveal reveal-delay-2">
                <div class="cat-card-bg"></div>
                <div class="cat-card-deco">🐈</div>
                <div class="cat-card-content">
                    <span class="cat-card-icon"><i class="ph-fill ph-cat"></i></span>
                    <h3>Chats</h3>
                    <p>Gants de massage et brosses anti-poils morts. Du Maine Coon au Siamois.</p>
                    <a href="catalogue.php?espece=chat" class="btn btn-outline">Voir la sélection</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== PRODUITS VEDETTES ===== -->
<section class="section">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:var(--spacing-lg);" class="reveal">
            <div>
                <div class="section-tag" style="text-align:left;">Best-Sellers</div>
                <h2>Les préférés de nos <span class="gradient-text">clients</span></h2>
            </div>
            <a href="catalogue.php" class="btn btn-outline-dark">Tout voir <i class="ph ph-arrow-right"></i></a>
        </div>

        <div class="product-grid">
            <?php foreach ($featured_products as $index => $product): ?>
            <div class="product-card reveal reveal-delay-<?= $index + 1 ?>">
                <?php if ($index === 0): ?>
                <span class="product-badge">Bestseller</span>
                <?php elseif ($index === 2): ?>
                <span class="product-badge" style="background:linear-gradient(135deg,#5BBFAD,#3d9e8c);">Nouveau</span>
                <?php endif; ?>

                <div class="product-img-wrapper">
                    <img src="<?= htmlspecialchars($product['image_principale']) ?>"
                         alt="<?= htmlspecialchars($product['nom']) ?>"
                         onerror="this.src='https://placehold.co/400x400/F0F7F6/5BBFAD?text=Magic+Brush'">
                </div>
                <div class="product-info">
                    <div class="product-category"><?= htmlspecialchars(ucfirst($product['espece'])) ?></div>
                    <h3 class="product-title">
                        <a href="produit.php?id=<?= $product['id'] ?>"><?= htmlspecialchars($product['nom']) ?></a>
                    </h3>
                    <div class="stars">
                        <i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star-half"></i>
                    </div>
                    <div class="product-price"><?= number_format($product['prix'], 2, ',', ' ') ?> €</div>
                    <button class="btn-cart js-add-to-cart"
                            data-id="<?= $product['id'] ?>"
                            data-name="<?= htmlspecialchars($product['nom']) ?>"
                            data-price="<?= $product['prix'] ?>"
                            data-img="<?= htmlspecialchars($product['image_principale']) ?>">
                        <i class="ph ph-shopping-bag"></i> Ajouter au panier
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== AVANTAGES BENTO ===== -->
<section class="section" style="background:var(--white);">
    <div class="container">
        <div class="section-header reveal">
            <div class="section-tag">Pourquoi nous choisir</div>
            <h2>L'excellence à chaque <span class="gradient-text">coup de brosse</span></h2>
        </div>

        <div class="bento-grid">
            <div class="bento-card reveal reveal-delay-1">
                <div class="bento-icon bento-icon-teal">
                    <i class="ph ph-shield-check"></i>
                </div>
                <h3>Qualité Premium</h3>
                <p>Matériaux certifiés, durables et 100% sûrs pour votre animal de compagnie.</p>
            </div>
            <div class="bento-card reveal reveal-delay-2">
                <div class="bento-icon bento-icon-coral">
                    <i class="ph ph-truck"></i>
                </div>
                <h3>Livraison Rapide</h3>
                <p>Expédition sous 24h. Livraison en 2 à 3 jours ouvrés partout en France.</p>
            </div>
            <div class="bento-card reveal reveal-delay-3">
                <div class="bento-icon bento-icon-gold">
                    <i class="ph ph-hand-heart"></i>
                </div>
                <h3>Confort Garanti</h3>
                <p>Designs ergonomiques pensés pour un toilettage en douceur et sans stress.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
