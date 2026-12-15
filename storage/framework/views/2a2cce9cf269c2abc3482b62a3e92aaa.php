<?php $__env->startSection('title', 'Data Murid'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Data Murid</h1>
        <p class="page-subtitle">Daftar siswa terdaftar SMK Negeri 2 Kota Mojokerto</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addMuridModal">+ Tambah Murid</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Murid</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Kompetensi Keahlian</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $murids; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="cell-main"><?php echo e($m->name); ?></div>
                            <div class="cell-sub"><?php echo e($m->email); ?></div>
                        </td>
                        <td><?php echo e($m->nip_nis ?? '-'); ?></td>
                        <td><span class="badge badge-blue"><?php echo e($m->kelas ?? '-'); ?></span></td>
                        <td><?php echo e($m->jurusan ?? '-'); ?></td>
                        <td>
                            <span class="badge <?php echo e($m->status === 'Aktif' ? 'badge-green' : 'badge-red'); ?>">
                                <?php echo e($m->status); ?>

                            </span>
                        </td>
                        <td>
                            <form action="<?php echo e(route('modul.murid.destroy', $m->id)); ?>" method="POST" onsubmit="return confirm('Hapus data murid ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:#64748B; padding:24px;">Belum ada data murid.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        <?php echo e($murids->links()); ?>

    </div>
</div>

<!-- Modal Tambah Murid -->
<div class="modal-backdrop" id="addMuridModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Data Murid</div>
        <form action="<?php echo e(route('modul.murid.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">NIS</label>
                <input type="text" name="nip_nis" class="form-control" placeholder="2425.12.010" required>
            </div>
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <select name="kelas" class="form-control" required>
                    <?php $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k->nama_kelas); ?>"><?php echo e($k->nama_kelas); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Jurusan</label>
                <select name="jurusan" class="form-control" required>
                    <option value="Rekayasa Perangkat Lunak (RPL)">Rekayasa Perangkat Lunak (RPL)</option>
                    <option value="Desain Komunikasi Visual (DKV)">Desain Komunikasi Visual (DKV)</option>
                    <option value="Agribisnis Pengolahan Hasil Pertanian (APHP)">Agribisnis Pengolahan Hasil Pertanian (APHP)</option>
                    <option value="Kuliner">Kuliner</option>
                    <option value="Layanan Perbankan Syariah (LPS)">Layanan Perbankan Syariah (LPS)</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/admin/murid.blade.php ENDPATH**/ ?>