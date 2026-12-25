<?php
/**
 * @var string $pageTitle
 * @var array $items
 */
require_once __DIR__ . '/../layouts/header.php';
$wishlistItems = $items ?? $wishlist ?? [];
?>

<style>
    .wishlist-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .wishlist-header h2 {
        margin: 0;
        color: #0f172a;
        font-size: 24px;
    }
    .wishlist-count {
        font-size: 14px;
        color: #64748b;
    }

    /* Lưới hiển thị các thiết bị yêu thích */
    .wishlist-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 20px;
        margin-top: 16px;
        align-items: stretch;
    }

    /* Từng thẻ sản phẩm */
    .wishlist-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .wishlist-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.09);
    }

    /* Khung hình ảnh (giống trang chủ) */
    .product-thumb {
        width: 100%;
        height: 170px;
        border-radius: 8px;
        overflow: hidden;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .product-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }
    .wishlist-card:hover .product-thumb img {
        transform: scale(1.05);
    }
    .no-image-box {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-align: center;
        gap: 4px;
    }
    .no-image-box span.icon {
        font-size: 24px;
        opacity: 0.7;
    }

    /* Tên danh mục nhỏ ở trên */
    .wishlist-category {
        font-size: 12.5px;
        color: #64748b;
        margin-bottom: 6px;
    }

    /* Tên sản phẩm: cố định tối thiểu 2 dòng để phần giá luôn thẳng hàng */
    .wishlist-title {
        font-size: 15.5px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.45;
        min-height: 2.9em;
        margin: 0 0 12px 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Khu vực giá mua & giá thuê */
    .wishlist-prices {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.7;
        margin-bottom: 16px;
    }
    .wishlist-prices .price-sale {
        color: #2980b9;
        font-weight: 700;
    }
    .wishlist-prices .price-rent {
        color: #e67e22;
        font-weight: 700;
    }

    /* Cụm 2 nút bấm luôn nằm sát đáy card */
    .wishlist-actions {
        margin-top: auto;
        display: flex;
        gap: 10px;
    }
    .wishlist-actions .btn-primary-action {
        flex: 1;
        text-align: center;
        background: #2980b9;
        color: #ffffff;
        padding: 9px 12px;
        border-radius: 7px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        border: none;
        cursor: pointer;
        transition: background 0.2s;
    }
    .wishlist-actions .btn-primary-action:hover {
        background: #1f6fa5;
    }
    .wishlist-actions .btn-remove {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 9px 14px;
        border-radius: 7px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s;
    }
    .wishlist-actions .btn-remove:hover {
        background: #fee2e2;
        border-color: #f87171;
    }

    .wishlist-empty {
        text-align: center;
        padding: 48px 20px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        color: #64748b;
    }
</style>

<div class="wishlist-header">
    <h2><?= htmlspecialchars($pageTitle ?? 'Thiết bị yêu thích của tôi') ?></h2>
    <div class="wishlist-count">
        Đã lưu: <strong><?= count($wishlistItems) ?></strong> thiết bị
    </div>
</div>

<?php if (!empty($wishlistItems)): ?>
    <div class="wishlist-grid">
        <?php foreach ($wishlistItems as $item): ?>
            <?php
                $rawImage = trim($item['image'] ?? '');
                $hasImage = false;
                $imgSrc   = '';

                if ($rawImage !== '') {
                    $hasImage = true;
                    $imgSrc = preg_match('/^https?:\/\//i', $rawImage)
                        ? $rawImage
                        : '/DOANBe1/public/uploads/' . rawurlencode($rawImage);
                }

                $productId = $item['product_id'] ?? $item['id'] ?? 0;
                $priceSale = (float)($item['price_sale'] ?? 0);
                $priceRent = (float)($item['price_rent_1_month'] ?? 0);
            ?>
            <div class="wishlist-card">
                <div class="product-thumb">
                    <?php if ($hasImage): ?>
                        <img src="<?= htmlspecialchars($imgSrc) ?>"
                             alt="<?= htmlspecialchars($item['name'] ?? '') ?>"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="no-image-box" style="display: none;">
                            <span class="icon">🖼️</span>
                            <span>No Image</span>
                        </div>
                    <?php else: ?>
                        <div class="no-image-box">
                            <span class="icon">🖼️</span>
                            <span>No Image</span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($item['category_name'])): ?>
                    <div class="wishlist-category"><?= htmlspecialchars($item['category_name']) ?></div>
                <?php endif; ?>

                <h3 class="wishlist-title"><?= htmlspecialchars($item['name'] ?? '') ?></h3>

                <div class="wishlist-prices">
                    <div>Giá mua: <span class="price-sale"><?= number_format($priceSale) ?> đ</span></div>
                    <div>Giá thuê: <span class="price-rent"><?= number_format($priceRent) ?> đ/tháng</span></div>
                </div>

                <div class="wishlist-actions">
                    <a href="/DOANBe1/product/detail/<?= (int)$productId ?>" class="btn-primary-action">
                        Chọn mua / thuê
                    </a>
                    <a href="/DOANBe1/wishlist/remove/<?= (int)$productId ?>" class="btn-remove"
                       onclick="return confirm('Bỏ thiết bị này khỏi danh sách yêu thích?');">
                        Bỏ thích
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="wishlist-empty">
        <p style="margin-bottom: 14px; font-size: 15px;">Bạn chưa lưu thiết bị yêu thích nào.</p>
        <a href="/DOANBe1/product" style="color: #2563eb; font-weight: 700; text-decoration: none;">
            Khám phá thiết bị &rarr;
        </a>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>