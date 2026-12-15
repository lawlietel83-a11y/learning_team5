<?php $__env->startSection('title', 'Data Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Data Guru</h1>
        <p class="page-subtitle">Daftar tenaga pendidik SMK Negeri 2 Kota Mojokerto</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addGuruModal">+ Tambah Guru</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas Diampu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="cell-main"><?php echo e($g->name); ?></div>
                            <div class="cell-sub"><?php echo e($g->email); ?></div>
                        </td>
                        <td><?php echo e($g->nip_nis ?? '-'); ?></td>
                        <td><?php echo e($g->mapel ?? '-'); ?></td>
                        <td><?php echo e($g->kelas ?? '-'); ?></td>
                        <td>
                            <span class="badge <?php echo e($g->status === 'Aktif' ? 'badge-green' : ($g->status === 'Cuti' ? 'badge-yellow' : 'badge-red')); ?>">
                                <?php echo e($g->status); ?>

                            </span>
                        </td>
                        <td>
                            <form action="<?php echo e(route('modul.guru.destroy', $g->id)); ?>" method="POST" onsubmit="return confirm('Hapus data guru ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:#64748B; padding:24px;">Belum ada data guru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        <?php echo e($gurus->links()); ?>

    </div>
</div>

<!-- Modal Tambah Guru -->
<div class="modal-backdrop" id="addGuruModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Data Guru</div>
        <form action="<?php echo e(route('modul.guru.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label">Nama Lengkap & Gelar</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Drs. Ahmad Fauzi, M.Pd" required>
            </div>
            <div class="form-group">
                <label class="form-label">NIP</label>
                <input type="text" name="nip_nis" class="form-control" placeholder="198501012010011002" required>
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
                <label class="form-label">Mata Pelajaran</label>
                <select name="mapel" class="form-control" required>
                    <?php $__currentLoopData = $mapels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($m->nama_mapel); ?>"><?php echo e($m->nama_mapel); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Kelas Diampu</label>
                <select name="kelas" class="form-control" required>
                    <?php $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k->nama_kelas); ?>"><?php echo e($k->nama_kelas); ?></option>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/admin/guru.blade.php ENDPATH**/ ?>