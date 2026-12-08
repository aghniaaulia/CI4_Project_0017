
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Judul Halaman -->
<div class="content-header">
    <div class="container-fluid">
        <h3 class="font-weight-bold">Dashboard</h3>
        <p class="text-muted">
            Selamat datang di halaman Dashboard Mahasiswa.
        </p>
    </div>
</div>

<!-- Informasi Statistik -->
<div class="row">

    <div class="col-lg-4 col-12">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>2025</h3>
                <p>Tahun Angkatan</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <a href="<?= base_url('profil') ?>" class="small-box-footer">
                Lihat Profil <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>03</h3>
                <p>Semester Saat Ini</p>
            </div>
            <div class="icon">
                <i class="fas fa-book"></i>
            </div>
            <a href="<?= base_url('profil') ?>" class="small-box-footer">
                Informasi Mahasiswa <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>SI</h3>
                <p>Program Studi</p>
            </div>
            <div class="icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <a href="<?= base_url('profil') ?>" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div>

<!-- Konten Utama -->
<div class="row">

    <div class="col-lg-7">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-home mr-2"></i>
                    Selamat Datang
                </h3>
            </div>

            <div class="card-body">
                <h4>Halo, Mahasiswa!</h4>

                <p>
                    Selamat datang di Sistem Informasi Mahasiswa.
                    Halaman ini merupakan dashboard utama yang
                    digunakan untuk melihat informasi akademik
                    secara ringkas.
                </p>

                <p>
                    Melalui sistem ini, mahasiswa dapat melihat
                    informasi profil dan data akademik dengan
                    tampilan yang mudah digunakan.
                </p>

                <a href="<?= base_url('profil') ?>"
                   class="btn btn-primary">
                    <i class="fas fa-user mr-1"></i>
                    Lihat Profil Saya
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-2"></i>
                    Informasi Akademik
                </h3>
            </div>

            <div class="card-body">
                <ul class="list-group list-group-flush">

                    <li class="list-group-item">
                        <strong>Program Studi</strong>
                        <span class="float-right">Sistem Informasi</span>
                    </li>

                    <li class="list-group-item">
                        <strong>Semester</strong>
                        <span class="float-right">3</span>
                    </li>

                    <li class="list-group-item">
                        <strong>Angkatan</strong>
                        <span class="float-right">2025</span>
                    </li>

                    <li class="list-group-item">
                        <strong>Status</strong>
                        <span class="badge badge-success float-right">
                            Aktif
                        </span>
                    </li>

                </ul>
            </div>
        </div>
    </div>

</div>

<!-- Aktivitas -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-tasks mr-2"></i>
            Informasi Kegiatan
        </h3>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="bg-light">
                <tr>
                    <th width="10%">No</th>
                    <th>Kegiatan</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>Perkuliahan</td>
                    <td>Kegiatan belajar mengajar</td>
                    <td><span class="badge badge-success">Aktif</span></td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Praktikum</td>
                    <td>Kegiatan praktikum mahasiswa</td>
                    <td><span class="badge badge-primary">Berjalan</span></td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Tugas Kuliah</td>
                    <td>Penyelesaian tugas perkuliahan</td>
                    <td><span class="badge badge-warning">Proses</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
