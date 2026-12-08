

<?= $this->include('layout/header') ?>

<?= $this->include('layout/topbar') ?>

<?= $this->include('layout/sidebar') ?>

<div class="content-wrapper">

    <section class="content pt-3">
        <div class="container-fluid">

            <?= $this->renderSection('content') ?>

        </div>
    </section>

</div>

<?= $this->include('layout/footer') ?>

