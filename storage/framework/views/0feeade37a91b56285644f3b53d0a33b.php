<?php $__env->startSection('title', 'Mata Pelajaran'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Mata Pelajaran</h1>
        <p class="page-subtitle">Daftar kode, kelompok, dan guru pengampu mata pelajaran</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addMapelModal">+ Tambah Mapel</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelompok</th>
                    <th>Guru Pengampu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $mapels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><span class="badge badge-blue"><?php echo e($mp->kode); ?></span></td>
                        <td><div class="cell-main"><?php echo e($mp->nama_mapel); ?></div></td>
                        <td><?php echo e($mp->kelompok); ?></td>
                        <td><?php echo e($mp->guru_pengampu); ?></td>
                        <td>
                            <form action="<?php echo e(route('modul.mapel.destroy', $mp->id)); ?>" method="POST" onsubmit="return confirm('Hapus mata pelajaran <?php echo e($mp->nama_mapel); ?>?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Belum ada mata pelajaran.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        <?php echo e($mapels->links()); ?>

    </div>
</div>

<!-- Modal Tambah Mapel -->
<div class="modal-backdrop" id="addMapelModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Mata Pelajaran</div>
        <form action="<?php echo e(route('modul.mapel.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label">Kode Mapel</label>
                <input type="text" name="kode" class="form-control" placeholder="Contoh: RPL-03" required>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" class="form-control" placeholder="Contoh: Pemrograman Mobile" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kelompok</label>
                <select name="kelompok" class="form-control" required>
                    <option value="Kejuruan">Kejuruan</option>
                    <option value="Umum">Umum</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Guru Pengampu</label>
                <select name="guru_pengampu" class="form-control" required>
                    <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($g->name); ?>"><?php echo e($g->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/admin/mapel.blade.php ENDPATH**/ ?>