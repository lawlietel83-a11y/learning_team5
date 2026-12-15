<?php $__env->startSection('title', 'Nilai Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Nilai Saya</h1>
        <p class="page-subtitle">Riwayat nilai tugas dan kuis kamu</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-box">🏆</div>
        <div class="stat-label">Rata-rata Nilai</div>
        <div class="stat-value"><?php echo e($avgNilai); ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">📄</div>
        <div class="stat-label">Nilai Tugas</div>
        <div class="stat-value"><?php echo e($countTugas); ?></div>
        <div class="stat-note primary">nilai masuk</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">❓</div>
        <div class="stat-label">Nilai Kuis</div>
        <div class="stat-value"><?php echo e($countKuis); ?></div>
        <div class="stat-note primary">nilai masuk</div>
    </div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tugas / Kuis</th>
                    <th>Jenis</th>
                    <th>Nilai</th>
                    <th>Feedback Guru</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $published; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><div class="cell-main"><?php echo e($item->judul_item); ?></div></td>
                        <td>
                            <span class="badge <?php echo e($item->jenis === 'Tugas' ? 'badge-blue' : 'badge-purple'); ?>">
                                <?php echo e($item->jenis); ?>

                            </span>
                        </td>
                        <td><strong style="font-size: 16px;"><?php echo e($item->nilai); ?></strong></td>
                        <td><?php echo e($item->feedback ?? '-'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" style="text-align:center; color:#64748B; padding:24px;">Belum ada nilai yang dipublikasikan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/murid/nilai.blade.php ENDPATH**/ ?>