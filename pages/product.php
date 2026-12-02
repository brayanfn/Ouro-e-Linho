<?php

require_once __DIR__ . '/../database/app.php';
require_once __DIR__ . '/../database/database.php';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$id = $_GET['id'];

$sql = "SELECT *
        FROM products
        WHERE id = :id";

$stmt = $con->prepare($sql);
$stmt->execute([
    ':id' => $id
]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

$sqlRelated = "SELECT * FROM products WHERE category = :category AND id != :id LIMIT 4";
$stmtRelated = $con->prepare($sqlRelated);
$stmtRelated->execute([
    ':category' => $product['category'],
    ':id' => $id
]);
$related = $stmtRelated->fetchAll(PDO::FETCH_ASSOC);

?>

<main>
    <ul class="nav nav__categories py-6">
        <li class="nav-item">
            <a class="nav-link" href="catalog.php"><?= $text['general'] ?></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" aria-current="page" href="catalog.php?category=pant"><?= $text['pants'] ?></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="catalog.php?category=shirt"><?= $text['shirts']?></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="catalog.php?category=jacket"><?= $text['jackets']?></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="catalog.php?category=coat"><?= $text['coats']?></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="catalog.php?category=sweatshirt"><?= $text['sweatshirts']?></a>
        </li>
    </ul>
    <div class="container product-detail">
        <section class="product-detail__visual">
            <div class="product-detail__visual-content">
                <?php if(!empty($product['image'])):?>
                    <div class="product-detail__img-wrapper py-2">
                        <img src="<?= htmlspecialchars($product['image']) ?>">
                    </div>
                    <?php else: ?>
                        <div class="product-detail__img-placeholder py-2">
                            <p class="product-detail__text">
                                <?= $text['no_image_is_set_to_this_product'] ?>
                            </p>
                        </div>
                    <?php endif; ?>
            </div>
        </section>
        <section class="hero-section">
            <div class="container text-center py-6 hero-container">
                <div class="product-detail__content">
                    <span class="product-detail__title py-2">
                        <?= htmlspecialchars($product['name']) ?>
                    </span>
                    <p class="product-detail__price py-2">
                        R$ <?= htmlspecialchars($product['price']) ?>
                    </p>
                    <div class="product-detail__action d-flex flex-column gap-3">
                        <div class="product-detail__select">
                            <label for="size" class="form-label"><?= $text['size'] ?></label>
                            <select class="form-control" type="select" id="size" name = "size" min = "0" step="0.001" required>
                                <option value="" selected disabled><?= $text['select_a_size'] ?></option>
                                <option value="PP">PP</option>   
                                <option value="P">P</option>
                                <option value="M">M</option>
                                <option value="G">G</option>
                                <option value="GG">GG</option>
                                <option value="XG">XG</option>
                            </select>
                        </div>
                        <form action="<?= BASE_URL ?>/pages/cart.php" method="POST">
                            <input type="hidden" name="add" value="<?= $product['id'] ?>">
                            <button class="product-detail__cart btn btn-solid theme-primary"><?= $text['put_in_cart'] ?></button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <section class="container product-detail__body py-8">
        <div class="product-detail__description">
            <p>
                <?= htmlspecialchars($product['description']) ?>
            </p>
        </div>
        <div class="container product-detail__related-products">
            <h2> Produtos Semelhantes </h2>
            <div class="container text-center py-6" data-bs-theme="light">
                <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); column-gap: 10px;">
                    <?php foreach ($related as $item): ?>
                        <section class="card card-product h-100 py-6">
                            <?php if(!empty($item['image'])):?>
                                <div class="card-product__img-wrapper">
                                    <img src="<?= htmlspecialchars($item['image']) ?>" class="card-product__img">
                                </div>
                                <?php else: ?>
                                    <div class="card-product__img-placeholder">
                                        <p class="card-text card-product__text">
                                            <?= $text['no_image_is_set_to_this_product'] ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            <div class="card-body card-product__body">
                                <h5 class="card-title card__name">
                                    <?= htmlspecialchars($item['name']) ?>
                                </h5>
                                <p class="card-text card-product__price">
                                    R$ <?= htmlspecialchars($item['price']) ?>
                                </p>
                            </div>
                            <div class="card-action card-product__actions">
                                <a href="product.php?id=<?= $item['id'] ?>" class="btn btn-solid theme-primary card-product__button">
                                <?= $text['buy'] ?>
                                </a>
                            </div>
                        </section>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php' ?>
