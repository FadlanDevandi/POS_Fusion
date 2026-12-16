<?php
$path = trim(service('uri')->getPath(), '/');
$segments = $path === '' ? [] : explode('/', $path);

if (!empty($segments) && strtolower($segments[0]) === 'index.php') {
    array_shift($segments);
}

$seg1 = $segments[0] ?? 'dashboard';
$seg2 = $segments[1] ?? '';

$peran = (string) session()->get('peran');
$namaUser = (string) (
    session()->get('nama_lengkap')
    ?: session()->get('nama_pengguna')
    ?: 'Pengguna'
);

$isMenuActive = static function (
    string $targetSeg1,
    ?string $targetSeg2 = null
) use ($seg1, $seg2): bool {
    if ($seg1 !== $targetSeg1) {
        return false;
    }

    if ($targetSeg2 !== null) {
        return $seg2 === $targetSeg2;
    }

    return true;
};
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title ?? 'POS Fusion') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    :root {
        --pos-bg: #F5F5F5;
        --pos-surface: #FFFFFF;

        --pos-nav: #171717;
        --pos-nav-light: #262626;

        --pos-primary: #404040;
        --pos-primary-dark: #262626;
        --pos-primary-soft: #E5E5E5;

        --pos-accent: #A3A3A3;
        --pos-text: #171717;
        --pos-muted: #737373;

        --pos-border: #E5E5E5;
        --pos-shadow: 0 3px 12px rgba(0,0,0,.08);
    }

    * {
        box-sizing: border-box;
    }

    html {
        min-height: 100%;
    }

    body {
        min-height: 100vh;
        color: var(--pos-text);
        font-family: "Segoe UI", Arial, sans-serif;
        font-size: .925rem;

        /* BACKGROUND HITAM 50% */
        background:
            linear-gradient(
                rgba(0, 0, 0, 0.50),
                rgba(0, 0, 0, 0.50)
            ),
            url('<?= base_url('image/bgmain.jpeg') ?>')
            center center / cover no-repeat fixed;
    }

    main {
        min-height: calc(100vh - 100px);
    }

    /* NAVBAR */
    .navbar-pos {
        background: linear-gradient(
            110deg,
            var(--pos-nav),
            var(--pos-nav-light)
        );

        border-bottom: 1px solid rgba(255,255,255,.08);
        box-shadow: 0 4px 18px rgba(0,0,0,.25);
    }

    .navbar-pos .navbar-brand {
        letter-spacing: .2px;
        font-size: 1.15rem;
    }

    .brand-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--pos-accent);
        display: inline-block;
    }

    .navbar-pos .nav-link {
        color: rgba(255,255,255,.76);
        font-size: .85rem;
        font-weight: 500;
        padding: .5rem .8rem;
        border-radius: 8px;
        transition: .2s ease;
    }

    .navbar-pos .nav-link:hover {
        color: #fff;
        background: rgba(255,255,255,.1);
    }

    .navbar-pos .nav-link.active {
        color: #171717;
        background: #fff;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(0,0,0,.1);
    }

    .navbar-pos .navbar-toggler {
        border-color: rgba(255,255,255,.3);
    }

    .navbar-pos .navbar-toggler:focus {
        box-shadow: 0 0 0 .2rem rgba(255,255,255,.15);
    }

    /* PEMBUNGKUS SELURUH KONTEN */
    .main-content {
        background: rgba(255,255,255,.94);
        padding: 22px;
        border-radius: 16px;
        border: 1px solid rgba(255,255,255,.75);
        box-shadow: 0 8px 28px rgba(0,0,0,.20);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    /* DASHBOARD HEADER */
    .dashboard-header {
        background: #FFFFFF;
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 18px;
        border: 1px solid #E5E5E5;
        box-shadow: 0 3px 12px rgba(0,0,0,.08);
    }

    .dashboard-header h1,
    .dashboard-header h2,
    .dashboard-header h3,
    .dashboard-header h4,
    .dashboard-header p {
        color: #171717;
    }

    /* CARD */
    .card {
        background: #FFFFFF;
        border: 1px solid var(--pos-border) !important;
        border-radius: 14px;
        box-shadow: var(--pos-shadow) !important;
        overflow: hidden;
    }

    .card-header {
        background: #fff;
        border-bottom: 1px solid var(--pos-border);
        padding: 1rem 1.2rem;
        font-weight: 600;
        color: var(--pos-text);
    }

    .card-body {
        padding: 1.2rem;
    }

    .card-footer {
        background: #FAFAFA;
        border-top: 1px solid var(--pos-border);
    }

    /* BUTTON */
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: .2s ease;
    }

    .btn-primary,
    .btn-success {
        background: var(--pos-primary);
        border-color: var(--pos-primary);
        color: #fff;
    }

    .btn-primary:hover,
    .btn-success:hover {
        background: var(--pos-primary-dark);
        border-color: var(--pos-primary-dark);
        color: #fff;
    }

    .btn-warning {
        background: var(--pos-accent);
        border-color: var(--pos-accent);
        color: #262626;
    }

    .btn-warning:hover {
        background: #8A8A8A;
        border-color: #8A8A8A;
        color: #fff;
    }

    .btn-outline-primary {
        color: var(--pos-primary);
        border-color: var(--pos-primary);
    }

    .btn-outline-primary:hover {
        background: var(--pos-primary);
        border-color: var(--pos-primary);
        color: #fff;
    }

    /* TABLE */
    .table {
        color: var(--pos-text);
        vertical-align: middle;
        margin-bottom: 0;
    }

    .table thead th {
        font-size: .77rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: var(--pos-muted);
        background: #F5F5F5;
        border-bottom: 1px solid var(--pos-border);
        padding: .9rem .85rem;
        white-space: nowrap;
    }

    .table tbody td {
        padding: .85rem;
        border-color: var(--pos-border);
    }

    .table tbody tr:hover {
        background: #F7F7F7;
    }

    /* FORM */
    .form-control,
    .form-select {
        border: 1px solid #DCDCDC;
        border-radius: 8px;
        padding: .65rem .85rem;
        color: var(--pos-text);
        background-color: #fff;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--pos-primary);
        box-shadow: 0 0 0 .2rem rgba(0,0,0,.08);
    }

    .form-label {
        color: var(--pos-text);
        font-weight: 600;
        margin-bottom: .45rem;
    }

    .input-group-text {
        background: #F5F5F5;
        border-color: #DCDCDC;
        color: var(--pos-muted);
    }

    /* BADGES */
    .badge.bg-success {
        background: var(--pos-primary) !important;
    }

    .badge.bg-warning {
        background: #FDE8C8 !important;
        color: #86520F !important;
    }

    .badge.bg-danger {
        background: #FCE8EC !important;
        color: #B52E49 !important;
    }

    /* ALERT */
    .alert {
        border: 0;
        border-radius: 10px;
    }

    /* LINKS */
    a {
        transition: color .2s ease;
    }

    a:not(.btn):hover {
        color: var(--pos-primary-dark);
    }

    /* TABLE RESPONSIVE */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* TABLET */
    @media (max-width: 991.98px) {
        .navbar-pos .navbar-nav {
            padding-top: .75rem;
        }

        .navbar-pos .nav-link {
            padding: .7rem .85rem;
        }

        .navbar-pos .navbar-collapse {
            padding-bottom: .8rem;
        }

        .navbar-pos .d-flex.align-items-center {
            padding-top: .8rem;
            border-top: 1px solid rgba(255,255,255,.12);
        }
    }

    /* ANDROID / MOBILE */
    @media (max-width: 767.98px) {
        body {
            font-size: .875rem;
            background-attachment: scroll;
            background-position: center center;
        }

        main.container-fluid {
            padding-left: 12px !important;
            padding-right: 12px !important;
        }

        .main-content {
            padding: 13px;
            border-radius: 12px;
        }

        .navbar-pos .navbar-brand {
            font-size: 1rem;
        }

        .navbar-pos .navbar-nav {
            gap: 0 !important;
        }

        .navbar-pos .nav-link {
            padding: 10px 12px;
        }

        .navbar-pos .d-flex.align-items-center {
            flex-wrap: wrap;
            gap: 10px;
        }

        .dashboard-header {
            padding: 13px;
            margin-bottom: 14px;
            border-radius: 10px;
        }

        .card {
            border-radius: 12px;
        }

        .card-header,
        .card-body {
            padding: 12px;
        }

        .table {
            min-width: 600px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .btn {
            font-size: .8rem;
        }

        .form-control,
        .form-select {
            font-size: 16px;
        }
    }

    /* SMALL MOBILE */
    @media (max-width: 575.98px) {
        main.container-fluid {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }

        .navbar-pos {
            margin-bottom: 12px !important;
        }

        .main-content {
            padding: 10px;
        }

        .card-body {
            padding: 10px;
        }

        .dashboard-header {
            padding: 12px;
        }
    }

    /* PRINT */
    @media print {
        .navbar-pos,
        .no-print {
            display: none !important;
        }

        body {
            background: #fff !important;
        }

        .main-content {
            background: #fff !important;
            box-shadow: none !important;
            border: none !important;
            padding: 0;
        }

        .card {
            box-shadow: none !important;
        }
    }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-pos sticky-top mb-4">
    <div class="container-fluid px-3 px-lg-4">

        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 me-4"
           href="<?= base_url('dashboard') ?>">
            <span class="brand-dot"></span>
            <span>POS Fusion</span>
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">

                <li class="nav-item">
                    <a class="nav-link <?= $isMenuActive('dashboard') ? 'active' : '' ?>"
                       href="<?= base_url('dashboard') ?>">
                        Dashboard
                    </a>
                </li>

                <?php if ($peran === 'admin'): ?>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('pengguna') ? 'active' : '' ?>"
                           href="<?= base_url('pengguna') ?>">Pengguna</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('kategori') ? 'active' : '' ?>"
                           href="<?= base_url('kategori') ?>">Kategori</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('produk') ? 'active' : '' ?>"
                           href="<?= base_url('produk') ?>">Produk</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('pelanggan') ? 'active' : '' ?>"
                           href="<?= base_url('pelanggan') ?>">Pelanggan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('pemasok') ? 'active' : '' ?>"
                           href="<?= base_url('pemasok') ?>">Pemasok</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('penjualan') ? 'active' : '' ?>"
                           href="<?= base_url('penjualan') ?>">Penjualan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('pembelian') ? 'active' : '' ?>"
                           href="<?= base_url('pembelian') ?>">Pembelian</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('stok') ? 'active' : '' ?>"
                           href="<?= base_url('stok/riwayat') ?>">Stok</a>
                    </li>

                <?php endif; ?>

                <?php if ($peran === 'kasir'): ?>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('penjualan', 'baru') ? 'active' : '' ?>"
                           href="<?= base_url('penjualan/baru') ?>">Kasir POS</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($seg1 === 'penjualan' && $seg2 !== 'baru') ? 'active' : '' ?>"
                           href="<?= base_url('penjualan') ?>">Riwayat Penjualan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('pelanggan') ? 'active' : '' ?>"
                           href="<?= base_url('pelanggan') ?>">Pelanggan</a>
                    </li>

                <?php endif; ?>

                <?php if ($peran === 'staf_gudang'): ?>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('pembelian') ? 'active' : '' ?>"
                           href="<?= base_url('pembelian') ?>">Pembelian</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('stok', 'opname') ? 'active' : '' ?>"
                           href="<?= base_url('stok/opname') ?>">Stok Opname</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('stok', 'riwayat') ? 'active' : '' ?>"
                           href="<?= base_url('stok/riwayat') ?>">Riwayat Stok</a>
                    </li>

                <?php endif; ?>

                <?php if (in_array($peran, ['owner', 'admin'], true)): ?>

                    <li class="nav-item">
                        <a class="nav-link <?= $isMenuActive('laporan') ? 'active' : '' ?>"
                           href="<?= base_url('laporan') ?>">Laporan</a>
                    </li>

                <?php endif; ?>

            </ul>

            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">

                <span class="text-light small opacity-75">
                    <?= esc($namaUser) ?>
                    <strong class="text-white">(<?= esc($peran) ?>)</strong>
                </span>

                <a href="<?= base_url('logout') ?>"
                   class="btn btn-outline-light btn-sm px-3">
                    Logout
                </a>

            </div>
        </div>
    </div>
</nav>

<main class="container-fluid px-3 px-lg-4 pb-5">

    <div class="main-content">
        <?= $this->renderSection('content') ?>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/table-search.js') ?>"></script>

</body>
</html>
