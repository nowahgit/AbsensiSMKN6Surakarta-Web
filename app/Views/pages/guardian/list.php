<?php $this->extend('layout/main_layout'); ?>

<?php $this->section('css'); ?>
    <link rel="stylesheet" href="<?=base_url()?>assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?=base_url()?>assets/plugins/sweetalert2/sweetalert2.min.css">
    <link rel="stylesheet" href="<?=base_url()?>assets/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?=base_url()?>assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<?php $this->endSection(); ?>

<?php $this->section('action-button'); ?>
    <button type="button" class="btn btn-primary btn-sm float-right" data-toggle="modal" data-target="#addGuardianModal">
        <i class="fas fa-plus"></i> Tambah Wali Kelas
    </button>
<?php $this->endSection(); ?>

<?php $this->section('content'); ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Daftar Wali Kelas</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="guardian-table" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th width="50px">#</th>
                                    <th>Nama Guru</th>
                                    <th>Kelas</th>
                                    <th width="100px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; foreach($guardians as $row): ?>
                                <tr>
                                    <td><?=$no?></td>
                                    <td><?=esc($row['user_name'])?></td>
                                    <td><?=esc($row['category_name'])?></td>
                                    <td>
                                        <button onclick="deleteModal('<?=esc($row['id'])?>');" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                                <?php $no++; endforeach;?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $this->endSection(); ?>

<?php $this->section('modal'); ?>
    <!-- Add Modal -->
    <div class="modal fade" id="addGuardianModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Wali Kelas</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?=base_url()?>guardian/add" method="POST">
                    <?= csrf_field(); ?>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama Wali Kelas</label>
                            <input type="text" name="name" class="form-control" placeholder="Masukkan Nama Lengkap" value="<?=old('name')?>" required>
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Username untuk login" value="<?=old('username')?>" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password untuk login" required>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label>Pilih Kelas</label>
                            <select name="category_id" class="form-control select2bs4" style="width: 100%;" required>
                                <option value="" disabled selected>Pilih Kelas</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?=esc($cat['id'])?>" <?= (old('category_id') == $cat['id']) ? 'selected' : '' ?>><?=esc($cat['name'])?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Konfirmasi Hapus</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data wali kelas ini?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <form action="<?=base_url()?>guardian/delete" method="POST">
                        <?= csrf_field(); ?>
                        <input type="hidden" name="id" id="id_delete">
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $this->endSection(); ?>

<?php $this->section('js'); ?>
    <script src="<?=base_url()?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?=base_url()?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?=base_url()?>assets/plugins/sweetalert2/sweetalert2.min.js"></script>
    <script src="<?=base_url()?>assets/plugins/select2/js/select2.full.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#guardian-table').DataTable();
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            });
        });

        function deleteModal(id) {
            $('#id_delete').val(id);
            $('#deleteModal').modal('show');
        }

        var Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });

        <?php if(session()->getFlashdata('error')): ?>
        Toast.fire({
            icon: 'error',
            title: '<?=esc(session()->getFlashdata('error'))?>'
        })
        <?php endif; ?>

        <?php if(session()->getFlashdata('success')): ?>
        Toast.fire({
            icon: 'success',
            title: '<?=esc(session()->getFlashdata('success'))?>'
        })
        <?php endif; ?>
    </script>
<?php $this->endSection(); ?>
