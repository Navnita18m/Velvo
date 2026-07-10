<?php
// =============================================
// VELVO HOME PAGE
// =============================================
$pageTitle = 'Shop the Future';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

// ---- Featured Products ----
$featured = $pdo->query(
    "SELECT p.*, c.name AS cat_name, c.slug AS cat_slug
     FROM products p
     JOIN categories c ON p.category_id = c.id
     WHERE p.is_featured = 1
     ORDER BY p.created_at DESC
     LIMIT 8"
)->fetchAll();

// ---- All Categories ----
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// ---- New Arrivals (4 newest) ----
$newArrivals = $pdo->query(
    "SELECT p.*, c.name AS cat_name, c.slug AS cat_slug
     FROM products p
     JOIN categories c ON p.category_id = c.id
     ORDER BY p.created_at DESC
     LIMIT 4"
)->fetchAll();

// ---- Wishlist set (for logged-in user) ----
$userWishlist = [];
if (isUserLoggedIn()) {
    $ws = $pdo->prepare("SELECT product_id FROM wishlist WHERE user_id = ?");
    $ws->execute([$_SESSION['user_id']]);
    $userWishlist = array_column($ws->fetchAll(), 'product_id');
}
?>

<!-- HERO SLIDER -->
<section class="hero-slider" aria-label="Featured promotions" id="heroSlider">

    <!-- Slide 1 — Summer Fashion -->
    <div class="slide active" data-slide="0">
        <img src="../image/banner11.jpeg" alt="Summer Fashion Sale" class="slide-img" loading="eager"/>
        <div class="slide-overlay"></div>
        <div class="slide-content">
            <span class="slide-tag">🔥 Summer Sale</span>
            <h2>New Season,<br/>New You</h2>
            <p>Discover the latest trends in fashion with up to 50% off on top brands. Limited time offer!</p>
            <div class="slide-cta">
                <a href="products.php" class="btn btn-primary btn-lg" id="hero-shop-now">Shop Now</a>
                <a href="products.php?category=women" class="btn btn-lg" style="color:#fff;border:2px solid rgba(255,255,255,.5);background:transparent;" id="hero-womens">Women's Collection</a>
            </div>
        </div>
    </div>

    <!-- Slide 2 — Electronics -->
    <div class="slide" data-slide="1">
        <img src="../image/banner22.jpeg" alt="Electronics Deals" class="slide-img" loading="lazy"/>
        <div class="slide-overlay"></div>
        <div class="slide-content">
            <span class="slide-tag">📱 Tech Deals</span>
            <h2>Cutting-Edge<br/>Electronics</h2>
            <p>From smartwatches to noise-cancelling headphones — upgrade your tech game today.</p>
            <div class="slide-cta">
                <a href="products.php?category=electronics" class="btn btn-accent btn-lg" id="hero-electronics">Explore Electronics</a>
            </div>
        </div>
    </div>

    <!-- Slide 3 — Beauty -->
    <div class="slide" data-slide="2">
        <img src="../image/banner3.jpeg" alt="Beauty Picks" class="slide-img" loading="lazy"/>
        <div class="slide-overlay"></div>
        <div class="slide-content">
            <span class="slide-tag">💄 Beauty Picks</span>
            <h2>Glow Up<br/>This Season</h2>
            <p>Premium skincare, makeup &amp; fragrances curated just for you. Look radiant every day.</p>
            <div class="slide-cta">
                <a href="products.php?category=beauty" class="btn btn-success btn-lg" id="hero-beauty">Shop Beauty</a>
            </div>
        </div>
    </div>

    <!-- Slider Controls -->
    <button class="slider-btn slider-prev" id="sliderPrev" aria-label="Previous slide">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
    </button>
    <button class="slider-btn slider-next" id="sliderNext" aria-label="Next slide">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
    </button>
    <div class="slider-dots" id="sliderDots">
        <span class="dot active" data-dot="0" aria-label="Slide 1"></span>
        <span class="dot" data-dot="1" aria-label="Slide 2"></span>
        <span class="dot" data-dot="2" aria-label="Slide 3"></span>
    </div>
</section>

<!--  TRUST STRIP -->
<section style="padding:32px 0; background:#fff; border-bottom:1px solid var(--border-light);">
    <div class="container">
        <div class="trust-strip fade-in">
            <div class="trust-items">
                <div class="trust-item">
                    <div class="trust-item-icon">🚚</div>
                    <div>
                        <div class="trust-item-title">Free Delivery</div>
                        <div class="trust-item-sub">On orders above ₹999</div>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-item-icon">↩️</div>
                    <div>
                        <div class="trust-item-title">Easy Returns</div>
                        <div class="trust-item-sub">30-day return policy</div>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-item-icon">🔒</div>
                    <div>
                        <div class="trust-item-title">Secure Payments</div>
                        <div class="trust-item-sub">100% safe checkout</div>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-item-icon">🌟</div>
                    <div>
                        <div class="trust-item-title">Premium Quality</div>
                        <div class="trust-item-sub">Curated products only</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--  SHOP BY CATEGORY -->
<section class="section">
    <div class="container">
        <div class="section-header fade-in">
            <div>
                <h2 class="section-title">Shop by Category</h2>
                <p class="section-subtitle">Explore our wide range of curated collections</p>
            </div>
            <a href="products.php" class="section-link">View All →</a>
        </div>
        <div class="categories-grid fade-in">
            <?php foreach ($categories as $cat):
                $cnt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
                $cnt->execute([$cat['id']]);
                $count = $cnt->fetchColumn();
            ?>
                <a href="products.php?category=<?= urlencode($cat['slug']) ?>"
                   class="category-card"
                   id="cat-<?= htmlspecialchars($cat['slug']) ?>">
                    <div class="cat-icon"><?= $cat['icon'] ?></div>
                    <span class="cat-name"><?= htmlspecialchars($cat['name']) ?></span>
                    <span class="cat-count"><?= $count ?> items</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PROMO BANNERS -->
<section style="padding: 0 0 60px;">
    <div class="container">
        <div class="promo-grid fade-in">
            <!-- Men's Fashion -->
            <a href="products.php?category=men" class="promo-banner" id="promo-men">
                <img src="../image/jacket.jpeg" alt="Men's Fashion Collection"/>
                <div class="promo-content">
                    <h3>Men's Collection</h3>
                    <p>Shirts, jackets &amp; blazers</p>
                    <span class="btn btn-ghost btn-sm" style="width:fit-content; color:#fff; border-color:rgba(255,255,255,.5); background:rgba(255,255,255,.15);">Shop Now →</span>
                </div>
            </a>

            <!-- Women's Fashion -->
            <a href="products.php?category=women" class="promo-banner" id="promo-women">
                <img src="../image/banner5.jpeg" alt="Women's Fashion"/>
                <div class="promo-content">
                    <h3>Women's Fashion</h3>
                    <p>Dresses, kurtas &amp; more</p>
                    <span class="btn btn-ghost btn-sm" style="width:fit-content; color:#fff; border-color:rgba(255,255,255,.5); background:rgba(255,255,255,.15);">Shop Now →</span>
                </div>
            </a>

            <!-- Electronics -->
            <a href="products.php?category=electronics" class="promo-banner" id="promo-electronics">
                <img src="../image/headphone.webp" alt="Electronics &amp; Gadgets"/>
                <div class="promo-content">
                    <h3>Electronics</h3>
                    <p>Gadgets &amp; accessories</p>
                    <span class="btn btn-ghost btn-sm" style="width:fit-content; color:#fff; border-color:rgba(255,255,255,.5); background:rgba(255,255,255,.15);">Shop Now →</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- FEATURED PRODUCTS-->
<section class="section" style="background:#fff;">
    <div class="container">
        <div class="section-header fade-in">
            <div>
                <h2 class="section-title">Featured Products</h2>
                <p class="section-subtitle">Hand-picked products just for you</p>
            </div>
            <a href="products.php" class="section-link">View All Products →</a>
        </div>

        <?php if (empty($featured)): ?>
            <div class="empty-state fade-in">
                <div class="empty-icon">🛍️</div>
                <h3>No featured products yet</h3>
                <p>Add products from the admin panel and mark them as featured to see them here.</p>
                <a href="../admin/add_product.php" class="btn btn-primary">Add Products</a>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($featured as $p):
                    $finalPrice = discountedPrice($p['price'], $p['discount']);
                    $inWishlist = in_array($p['id'], $userWishlist);
                ?>
                <div class="product-card fade-in">
                    <div class="product-img-wrap">
                        <img src="<?= htmlspecialchars(getProductImage($p['image'])) ?>"
                             alt="<?= htmlspecialchars($p['name']) ?>"
                             loading="lazy"/>

                        <?php if ($p['discount'] > 0): ?>
                            <span class="discount-badge">-<?= $p['discount'] ?>%</span>
                        <?php endif; ?>

                        <!-- Wishlist -->
                        <form method="POST" action="add_wishlist.php">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>"/>
                            <button type="submit"
                                    class="wishlist-btn <?= $inWishlist ? 'wishlisted' : '' ?>"
                                    aria-label="<?= $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' ?>"
                                    title="<?= $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' ?>">
                                <svg width="16" height="16" viewBox="0 0 24 24"
                                     fill="<?= $inWishlist ? 'currentColor' : 'none' ?>"
                                     stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                            </button>
                        </form>
                    </div><!-- /.product-img-wrap -->

                    <div class="product-body">
                        <span class="product-category"><?= htmlspecialchars($p['cat_name']) ?></span>
                        <h3 class="product-name">
                            <a href="product_details.php?id=<?= $p['id'] ?>">
                                <?= htmlspecialchars($p['name']) ?>
                            </a>
                        </h3>
                        <div class="product-rating">
                            <?= renderStars($p['rating']) ?>
                            <span class="reviews-count">(<?= $p['reviews_count'] ?>)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current"><?= formatPrice($finalPrice) ?></span>
                            <?php if ($p['discount'] > 0): ?>
                                <span class="price-original"><?= formatPrice($p['price']) ?></span>
                                <span class="price-savings">Save <?= formatPrice($p['price'] - $finalPrice) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="product-actions">
                            <form method="POST" action="add_to_cart.php" style="flex:1;">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>"/>
                                <input type="hidden" name="quantity" value="1"/>
                                <button type="submit" class="btn btn-accent btn-full">
                                    🛒 Add to Cart
                                </button>
                            </form>
                            <a href="product_details.php?id=<?= $p['id'] ?>" class="btn btn-outline">View</a>
                        </div>
                    </div><!-- /.product-body -->
                </div><!-- /.product-card -->
                <?php endforeach; ?>
            </div><!-- /.products-grid -->
        <?php endif; ?>

        <div class="text-center mt-32 fade-in">
            <a href="products.php" class="btn btn-primary btn-lg">Browse All Products</a>
        </div>
    </div>
</section>

<!--   DEAL OF THE DAY BANNER-->
<section style="padding:0 0 60px;">
    <div class="container">
        <div class="fade-in" style="
            background: linear-gradient(135deg, #f9e8ed 0%, #fef3e2 100%);
            border-radius: 16px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 260px;
            position: relative;
            border: 1.5px solid #ecd9d4;
        ">
            <div style="
                display:flex; flex-direction:column; justify-content:center;
                padding:48px 52px; color:var(--text); z-index:2; position:relative;
            ">
                <span style="font-size:.75rem; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--primary); margin-bottom:10px;">🔥 Deal of the Day</span>
                <h2 style="font-size:2rem; font-weight:800; line-height:1.25; margin-bottom:12px; color:var(--text);">
                    Watch Collection<br/>Up to <span style="color:var(--primary);">40% Off</span>
                </h2>
                <p style="color:var(--text-light); font-size:.95rem; margin-bottom:24px; line-height:1.6;">
                    Premium timepieces for every occasion. Limited stock available — grab yours now!
                </p>
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a href="products.php" class="btn btn-primary btn-lg" id="deal-shop-now">Shop the Deal</a>
                    <a href="products.php?sort=discount" class="btn btn-outline btn-lg" id="deal-all-deals">All Deals</a>
                </div>
            </div>
            <!-- Right image -->
            <div style="position:relative; overflow:hidden; min-height:260px;">
                <img src="../image/watch.png"
                     alt="Watch Collection Deal"
                     style="position:absolute; bottom:0; right:0; max-width:320px; max-height:300px;
                            object-fit:contain; filter:drop-shadow(0 20px 40px rgba(0,0,0,.4));
                            transition:transform .5s ease;"
                     onmouseover="this.style.transform='scale(1.05)'"
                     onmouseout="this.style.transform='scale(1)'"
                     loading="lazy"/>
            </div>
        </div>
    </div>
</section>

<!--  NEW ARRIVALS -->
<section class="section">
    <div class="container">
        <div class="section-header fade-in">
            <div>
                <h2 class="section-title">New Arrivals</h2>
                <p class="section-subtitle">Fresh drops you'll love</p>
            </div>
            <a href="products.php?sort=newest" class="section-link">See More →</a>
        </div>

        <?php if (empty($newArrivals)): ?>
            <div class="empty-state fade-in">
                <div class="empty-icon">📦</div>
                <h3>No products yet</h3>
                <p>New arrivals will appear here once products are added.</p>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($newArrivals as $p):
                    $finalPrice = discountedPrice($p['price'], $p['discount']);
                    $inWishlist = in_array($p['id'], $userWishlist);
                ?>
                <div class="product-card fade-in">
                    <div class="product-img-wrap">
                        <img src="<?= htmlspecialchars(getProductImage($p['image'])) ?>"
                             alt="<?= htmlspecialchars($p['name']) ?>"
                             loading="lazy"/>
                        <span class="featured-badge">NEW</span>

                        <!-- Wishlist -->
                        <form method="POST" action="add_wishlist.php">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>"/>
                            <button type="submit"
                                    class="wishlist-btn <?= $inWishlist ? 'wishlisted' : '' ?>"
                                    aria-label="<?= $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' ?>">
                                <svg width="16" height="16" viewBox="0 0 24 24"
                                     fill="<?= $inWishlist ? 'currentColor' : 'none' ?>"
                                     stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                            </button>
                        </form>
                    </div><!-- /.product-img-wrap -->

                    <div class="product-body">
                        <span class="product-category"><?= htmlspecialchars($p['cat_name']) ?></span>
                        <h3 class="product-name">
                            <a href="product_details.php?id=<?= $p['id'] ?>">
                                <?= htmlspecialchars($p['name']) ?>
                            </a>
                        </h3>
                        <div class="product-rating">
                            <?= renderStars($p['rating']) ?>
                            <span class="reviews-count">(<?= $p['reviews_count'] ?>)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current"><?= formatPrice($finalPrice) ?></span>
                            <?php if ($p['discount'] > 0): ?>
                                <span class="price-original"><?= formatPrice($p['price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="product-actions">
                            <form method="POST" action="add_to_cart.php" style="flex:1;">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>"/>
                                <input type="hidden" name="quantity" value="1"/>
                                <button type="submit" class="btn btn-accent btn-full">🛒 Add to Cart</button>
                            </form>
                            <a href="product_details.php?id=<?= $p['id'] ?>" class="btn btn-outline">View</a>
                        </div>
                    </div>
                </div><!-- /.product-card -->
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!--  NEWSLETTER BANNER -->
<section style="padding:60px 0 0;">
    <div class="container">
        <div class="fade-in" style="
            background: linear-gradient(135deg, var(--primary) 0%, #c45a72 100%);
            border-radius: 16px;
            padding: 60px 52px;
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        ">
            <!-- decorative circles -->
            <div style="position:absolute;width:300px;height:300px;background:rgba(255,255,255,.06);border-radius:50%;top:-80px;left:-80px;pointer-events:none;"></div>
            <div style="position:absolute;width:200px;height:200px;background:rgba(255,255,255,.06);border-radius:50%;bottom:-60px;right:-60px;pointer-events:none;"></div>

            <div style="position:relative;z-index:2;max-width:560px;margin:0 auto;">
                <span style="font-size:2.4rem;margin-bottom:12px;display:block;">📧</span>
                <h2 style="font-size:1.85rem;font-weight:800;margin-bottom:10px;">Stay in the Loop</h2>
                <p style="font-size:1rem;opacity:.85;margin-bottom:32px;line-height:1.6;">
                    Subscribe to get the latest deals, new arrivals and exclusive offers delivered right to your inbox.
                </p>
                <form style="display:flex;gap:0;max-width:420px;margin:0 auto;border-radius:10px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.2);"
                      action="#" method="POST" id="newsletterForm">
                    <input type="email"
                           name="email"
                           placeholder="Enter your email address"
                           required
                           aria-label="Email address"
                           id="newsletterEmail"
                           style="flex:1;padding:14px 18px;border:none;font-size:.95rem;font-family:var(--font);outline:none;"/>
                    <button type="submit"
                            id="newsletterSubmit"
                            style="background:#F97316;color:#fff;border:none;padding:14px 24px;font-weight:700;font-size:.9rem;cursor:pointer;font-family:var(--font);white-space:nowrap;transition:background .2s;"
                            onmouseover="this.style.background='#EA6C0A'"
                            onmouseout="this.style.background='#F97316'">
                        Subscribe
                    </button>
                </form>
                <p style="font-size:.78rem;opacity:.7;margin-top:14px;">No spam, ever. Unsubscribe at any time.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
