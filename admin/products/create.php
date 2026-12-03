<?php

$currentpage = 'products';

require_once __DIR__ . '/../../database/app.php';
require_once __DIR__ . '/../../database/database.php';

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/auth-admin.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$sizes = ['PP', 'P', 'M', 'G', 'GG', 'XG'];

$stmt = $con->prepare("
    SELECT COLUMN_TYPE
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'products'
    AND COLUMN_NAME = 'category'
");

$stmt->execute();

$columnType = $stmt->fetchColumn();

preg_match_all("/'([^']+)'/", $columnType, $matches);

$categories = $matches[1];

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';

?>

<main class="container py-4">
    <section class="mb-4">
        <h1 class="fw-bold mb-1">
            <?= $text['new_product'] ?>
        </h1>
        <p class="text-muted mb-0"><?= $text['create_product'] ?></p>
    </section>

    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
            <?= htmlspecialchars($flash['msg']) ?>
        </div>
    <?php endif; ?>

    <section class="card">
        <div class="card-body">

            <form action="store.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="name" class="form-label"><?= $text['product_name'] ?></label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label"><?= $text['product_description'] ?></label>
                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="price" class="form-label"><?= $text['price'] ?></label>
                            <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="category" class="form-label"><?= $text['category'] ?></label>
                            <select class="form-control" id="category" name="category" required>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= htmlspecialchars($category) ?>">
                                        <?= htmlspecialchars(ucfirst($category)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="size" class="form-label"><?= $text['size'] ?></label>
                            <select class="form-control" id="size" name="size" required>
                                <?php foreach ($sizes as $size): ?>
                                    <option value="<?= $size ?>"><?= $size ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="stock" class="form-label"><?= $text['stock'] ?></label>
                            <input type="number" min="0" step="1" class="form-control" id="stock" name="stock" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label"><?= $text['image'] ?></label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/png, image/jpeg, image/webp">
                </div>
                <button type="submit" class="btn btn-primary"><?= $text['register_product'] ?></button>

            </form>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/../../includes/footer.php';
?>