
<?php
$currentPage = service('uri')->getSegment(1);
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Logo -->
    <a href="<?= base_url('/') ?>" class="brand-link text-center">
        <i class="fas fa-graduation-cap ml-3 mr-2"></i>
        <span class="brand-text font-weight-light">
            SI Mahasiswa
        </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Profil singkat -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= base_url('assets/img/foto-saya.jpeg') ?>"
                    class="img-circle elevation-2"
                    alt="Foto Profil">
            </div>

            <div class="info">
                <a href="<?= base_url('profil') ?>" class="d-block">
                    Mahasiswa
                </a>
            </div>
        </div>

        <!-- Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview" role="menu">

                <li class="nav-item">
                    <a href="<?= base_url('/') ?>"
                       class="nav-link <?= ($currentPage == '' ? 'active' : '') ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('profil') ?>"
                       class="nav-link <?= ($currentPage == 'profil' ? 'active' : '') ?>">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Profil Mahasiswa</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>
