<?php
$currentpage = 'products';

require_once __DIR__ . '/../../database/app.php';
require_once __DIR__ . '/../../database/database.php';

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/auth-admin.php';

$stmt = $con->prepare("SELECT * FROM products ORDER BY id DESC");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';

$categories = [
    'shirt'      => $text['shirts'],
    'pant'       => $text['pants'],
    'jacket'     => $text['jackets'],
    'coat'       => $text['coats'],
    'sweatshirt' => $text['sweatshirts'],
];
?>

<main class="container py-4">
    <section class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="fw-bold mb-1"><?= $text['products'] ?></h1>
            <p class="text-muted mb-0"><?= $text['manage_products'] ?></p>
        </div>
        <a href="create.php" class="btn btn-primary"><?= $text['new_product'] ?></a>
    </section>

 <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
            <?= htmlspecialchars($flash['msg']) ?>
        </div>
    <?php endif; ?>

    <section class="card admin-products__card">
        <div class="card-body">

            <?php if (!$products): ?>
                <p class="mb-0"><?= $text['no_products'] ?></p>
            <?php else: ?>
               <div class="admin-products__table-wrapper" style="overflow-x: auto;">
                <table class="table align-middle admin-products__table">
                    <thead>
                        <tr>
                            <th><?= $text['image'] ?></th>
                            <th><?= $text['product_name'] ?></th>
                            <th><?= $text['category'] ?></th>
                            <th><?= $text['price'] ?></th>
                            <th><?= $text['size'] ?></th>
                            <th><?= $text['stock'] ?></th>
                            <th><?= $text['actions'] ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td>
                                    <img
                                    src="<?= htmlspecialchars($p['image']) ?>"
                                    alt="<?= htmlspecialchars($p['name']) ?>"
                                    class="admin-products__thumb"
                                    style="width: 70px !important; height: 70px !important; object-fit: contain;">
                                </td>
                                <td><?= htmlspecialchars($p['name']) ?></td>
                                <td><?= htmlspecialchars($categories[$p['category']] ?? $p['category']) ?></td>
                                <td>R$ <?= number_format($p['price'], 2, ',', '.') ?></td>
                                <td><?= htmlspecialchars($p['size']) ?></td>
                                <td><?= (int) $p['stock'] ?></td>
                                <td>
                                    <a href="edit.php?id=<?= (int) $p['id'] ?>" class="btn-solid btn-sm theme-primary admin-products__button"><?= $text['edit'] ?></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            <?php endif; ?>

        </div>
    </section>
</main>

<?php
  require_once __DIR__ . '/../../includes/footer.php';
?>