<?php $__env->startSection('title', 'Data Kelas'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Data Kelas</h1>
        <p class="page-subtitle">Daftar rombongan belajar dan wali kelas tahun ajaran 2026/2027</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addKelasModal">+ Tambah Kelas</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Kelas</th>
                    <th>Wali Kelas</th>
                    <th>Kompetensi Keahlian</th>
                    <th>Jumlah Murid</th>
                    <th>Tahun Ajaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><div class="cell-main"><?php echo e($k->nama_kelas); ?></div></td>
                        <td><?php echo e($k->wali_kelas); ?></td>
                        <td><?php echo e($k->jurusan); ?></td>
                        <td><?php echo e($k->jumlah_murid); ?> siswa</td>
                        <td><span class="badge badge-blue"><?php echo e($k->tahun_ajaran); ?></span></td>
                        <td>
                            <form action="<?php echo e(route('modul.kelas.destroy', $k->id)); ?>" method="POST" onsubmit="return confirm('Hapus kelas <?php echo e($k->nama_kelas); ?>?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:#64748B; padding:24px;">Belum ada data kelas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        <?php echo e($kelasList->links()); ?>

    </div>
</div>

<!-- Modal Tambah Kelas -->
<div class="modal-backdrop" id="addKelasModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Data Kelas</div>
        <form action="<?php echo e(route('modul.kelas.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: XII RPL 3" required>
            </div>
            <div class="form-group">
                <label class="form-label">Wali Kelas</label>
                <select name="wali_kelas" class="form-control" required>
                    <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($g->name); ?>"><?php echo e($g->name); ?></option>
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
            <div class="form-group">
                <label class="form-label">Jumlah Murid</label>
                <input type="number" name="jumlah_murid" class="form-control" value="35" min="1" max="60" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" class="form-control" value="2026/2027" required>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/admin/kelas.blade.php ENDPATH**/ ?>