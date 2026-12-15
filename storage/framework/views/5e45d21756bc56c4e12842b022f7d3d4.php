<?php $__env->startSection('title', 'Kuis'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Kuis</h1>
        <p class="page-subtitle">Buat dan kelola kuis pilihan ganda berwaktu</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addKuisModal">+ Tambah Kuis</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Deadline & Durasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $kuisList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="cell-main"><?php echo e($k->judul); ?></div>
                            <div class="cell-sub"><?php echo e($k->soals_count); ?> Soal Pilihan Ganda</div>
                        </td>
                        <td><?php echo e($k->mapel); ?></td>
                        <td><?php echo e($k->kelas); ?></td>
                        <td>
                            <span class="badge badge-yellow"><?php echo e($k->deadline); ?></span>
                            <span class="badge badge-primary"><?php echo e($k->durasi_menit); ?> Menit</span>
                        </td>
                        <td>
                            <form action="<?php echo e(route('modul.kuis.destroy', $k->id)); ?>" method="POST" onsubmit="return confirm('Hapus kuis <?php echo e($k->judul); ?>?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Belum ada kuis dibuat.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        <?php echo e($kuisList->links()); ?>

    </div>
</div>

<!-- Modal Tambah Kuis -->
<div class="modal-backdrop" id="addKuisModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Kuis</div>
        <form action="<?php echo e(route('modul.kuis.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label">Judul Kuis</label>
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
                    <?php $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kl->nama_kelas); ?>"><?php echo e($kl->nama_kelas); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Deadline</label>
                <input type="text" name="deadline" class="form-control" placeholder="Contoh: 29 Des 2026" required>
            </div>
            <div class="form-group">
                <label class="form-label">Durasi Pengerjaan (Menit)</label>
                <input type="number" name="durasi_menit" class="form-control" value="10" min="1" max="180" required>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="2" class="form-control"></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/guru/kuis.blade.php ENDPATH**/ ?>