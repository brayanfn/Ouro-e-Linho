<?php

$allowedLanguages = ["en-us", "pt-br"];
if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLanguages)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'en-us';
require_once __DIR__ . '/../lang/' . $lang . '.php';

$isAdmin = isset($_SESSION['user_id']) && ($_SESSION['user_role'] ?? '') === 'admin';

?>

<header>
    <nav class="navbar md:navbar-expand bg-1">
        <div class="container-fluid">
        <a href="<?= BASE_URL ?>/pages/index.php"><img src="<?= BASE_URL ?>/assets/images/logo.svg" alt="Ouro-e-Linho" class="navbar-brand"></a>
            <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer"
                aria-controls="navbarDrawer" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" aria-hidden="true"></span>
            </button>
            <dialog class="drawer drawer-end" tabindex="-1" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
                <div class="drawer-header">
                    <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
                </div>
                <div class="drawer-body mb-2 md:mb-0">
                    <ul class="nav navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="<?= BASE_URL ?>/pages/index.php"><?= $text['home']?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/pages/catalog.php"><?= $text['products']?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" aria-disabled="true"><?= $text['cart']?></a>
                        </li>
                        <?php if ($isAdmin): ?>
                            <li class="nav-item">
                                <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                                    <?= $text['admin_area'] ?>
                                </button>
                                <div class="menu">
                                    <a class="menu-item" href="<?= BASE_URL ?>/admin/products/create.php"><?= $text['new_product'] ?></a>
                                    <a class="menu-item" href="<?= BASE_URL ?>/admin/products/index.php"><?= $text['edit_product'] ?></a>
                                    <a class="menu-item" href="<?= BASE_URL ?>/admin/products/index.php"><?= $text['products'] ?></a>
                                    <a class="menu-item" href="#"><?= $text['orders'] ?></a>
                                </div>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                                <?= $text['profile']?>
                            </button>
                            <div class="menu">
                                <a class="menu-item" href="<?= BASE_URL ?>/pages/<?= isset($_SESSION['user_id']) ? '#' : 'login.php' ?>"><?= $text['account']?></a>
                                <a class="menu-item disabled" href="#"><?= $text['u-orders']?></a>
                                <a class="menu-item disabled" href="#"><?= $text['settings']?></a>                                
                                <hr class="menu-divider">
                                <a class="menu-item" href="<?= BASE_URL ?>/admin/logout.php"><?= $text['leave']?></a>
                            </div>
                        </li>
                    </ul>
                    <form class="hstack gap-2" role="search" action="<?= BASE_URL ?>/pages/catalog.php" method="get">
                        <div style="position: relative; flex: 1;">
                            <input id="searchInput" class="form-control w-100" type="search" name="q"
                                autocomplete="off"
                                data-base-url="<?= BASE_URL ?>"
                                value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                                placeholder="<?= $text['search']?>" aria-label="Search" />
                            <div id="searchResults" hidden
                                style="position: absolute; top: 100%; left: 0; right: 0; z-index: 1050; background: #fff; border: 1px solid #ddd;">
                            </div>
                        </div>
                        <button class="btn-solid btn-icon theme-secondary" type="submit">
                            <svg class="bi" width="16" height="16">
                                <use href="#search"/>
                            </svg>
                        </button>
                    </form>

                    <a href="?lang=en-us" class="btn btn-sm btn-outline-secondary">
                        EN-US
                    </a>
                    <a href="?lang=pt-br" class="btn btn-sm btn-outline-secondary">
                        PT-BR
                    </a>  
                </div>

                
            </dialog>

            
        </div>
    </nav>
</header>