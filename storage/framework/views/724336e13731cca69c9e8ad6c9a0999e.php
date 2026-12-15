<?php $__env->startSection('title', 'Tugas'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Tugas</h1>
        <p class="page-subtitle">Buat dan kelola penugasan kelas</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addTugasModal">+ Tambah Tugas</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Deadline</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $tugasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="cell-main"><?php echo e($t->judul); ?></div>
                            <div class="cell-sub"><?php echo e($t->deskripsi); ?></div>
                        </td>
                        <td><?php echo e($t->mapel); ?></td>
                        <td><?php echo e($t->kelas); ?></td>
                        <td><span class="badge badge-yellow"><?php echo e($t->deadline); ?></span></td>
                        <td>
                            <form action="<?php echo e(route('modul.tugas.destroy', $t->id)); ?>" method="POST" onsubmit="return confirm('Hapus tugas <?php echo e($t->judul); ?>?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Belum ada tugas dibuat.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        <?php echo e($tugasList->links()); ?>

    </div>
</div>

<!-- Modal Tambah Tugas -->
<div class="modal-backdrop" id="addTugasModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Tugas</div>
        <form action="<?php echo e(route('modul.tugas.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label">Judul Tugas</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Mata Pelajaran</label>
                <select name="mapel" class="form-control" required>
                    <?php $__currentLoopData = $mapels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($mp->nama_mapel); ?>"><?php echo e($mp->nama_mapel); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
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
                <label class="form-label">Deadline</label>
                <input type="text" name="deadline" class="form-control" placeholder="Contoh: 30 Des 2026" required>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi / Instruksi</label>
                <textarea name="deskripsi" rows="3" class="form-control"></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/guru/tugas.blade.php ENDPATH**/ ?>