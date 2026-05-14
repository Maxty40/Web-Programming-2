<?php
$hal = $_GET['hal'] ?? 'home';

$dropdown_text = 'My Studies';

if ($hal == 'levels_list') {
    $dropdown_text = 'Level';
} elseif ($hal == 'study_list') {
    $dropdown_text = 'Studies';
}

?>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Portofolio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= ($hal == 'home') ? 'active' : '' ?>" aria-current="page" href="index.php?hal=home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($hal == 'about') ? 'active' : '' ?>" href="index.php?hal=about">About Me</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($hal == 'contact') ? 'active' : '' ?>" href="index.php?hal=contact">Contact Me</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo $dropdown_text; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item <?= ($hal == 'levels_list') ? 'active' : '' ?>" href="index.php?hal=levels_list">Level</a></li>
                        <li><a class="dropdown-item <?= ($hal == 'study_list') ? 'active' : '' ?>" href="index.php?hal=study_list">Studies</a></li>
                    </ul>
                </li>
                <?php
                if (!isset($_SESSION['USER'])) {
                ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($hal == 'login') ? 'active' : '' ?>" href="index.php?hal=login">Login</a>
                    </li>
                <?php
                } else {
                ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= $_SESSION['USER']['Username'] . ' - (' . $_SESSION['USER']['Role'] . ')' ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <?php
                            if ($_SESSION['USER']['Role'] == 'Admin') {
                            ?>
                                <li><a class="dropdown-item" href="#">Kelola User</a></li>
                            <?php } ?>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php
                }
                ?>
            </ul>
            <form class="d-flex" role="search">
                <input class="form-control me-2" type="search" name="keyword" placeholder="Search" aria-label="Search" />
                <button class="btn btn-outline-success" type="submit">Search</button>
                <input type="hidden" name="hal" value="study_search" />
            </form>
        </div>
    </div>
</nav>