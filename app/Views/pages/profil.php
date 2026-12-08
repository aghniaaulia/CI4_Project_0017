
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Judul -->
<div class="content-header">
    <h3 class="font-weight-bold">Profil Mahasiswa</h3>
    <p class="text-muted">
        Informasi identitas dan data akademik mahasiswa.
    </p>
</div>

<div class="row">

    <!-- Kartu Profil -->
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile text-center">

                <img class="profile-user-img img-fluid img-circle"
                    src="<?= base_url('assets/img/foto-saya.jpeg') ?>"
                    alt="Foto Mahasiswa">

                <h3 class="profile-username mt-3">
                    <?= esc($mahasiswa['nama']) ?>
                </h3>

                <p class="text-muted">
                    <?= esc($mahasiswa['prodi']) ?>
                </p>

                <span class="badge badge-success">
                    Mahasiswa Aktif
                </span>

                <hr>

                <a href="<?= base_url('/') ?>"
                   class="btn btn-primary btn-block">
                    <i class="fas fa-home mr-1"></i>
                    Kembali ke Dashboard
                </a>

            </div>
        </div>
    </div>

    <!-- Detail Profil -->
    <div class="col-md-8">
        <div class="card card-primary card-outline">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-id-card mr-2"></i>
                    Data Identitas Mahasiswa
                </h3>
            </div>

            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold">
                        Nama Lengkap
                    </div>
                    <div class="col-sm-8">
                        <?= esc($mahasiswa['nama']) ?>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold">
                        NIM
                    </div>
                    <div class="col-sm-8">
                        <?= esc($mahasiswa['nim']) ?>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold">
                        Program Studi
                    </div>
                    <div class="col-sm-8">
                        <?= esc($mahasiswa['prodi']) ?>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold">
                        Fakultas
                    </div>
                    <div class="col-sm-8">
                        <?= esc($mahasiswa['fakultas']) ?>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold">
                        Email
                    </div>
                    <div class="col-sm-8">
                        <?= esc($mahasiswa['email']) ?>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold">
                        Semester
                    </div>
                    <div class="col-sm-8">
                        <?= esc($mahasiswa['semester']) ?>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold">
                        Tahun Angkatan
                    </div>
                    <div class="col-sm-8">
                        <?= esc($mahasiswa['angkatan']) ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
