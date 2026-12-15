<?php $__env->startSection('title', 'Materi Pembelajaran'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Materi Pembelajaran</h1>
        <p class="page-subtitle">Pelajari materi dari guru kamu</p>
    </div>
</div>

<div class="filter-chips">
    <a href="<?php echo e(route('modul.materi', ['filter' => 'Semua'])); ?>" class="chip <?php echo e(($filter ?? 'Semua') === 'Semua' ? 'active' : ''); ?>">Semua</a>
    <?php $__currentLoopData = $mapelList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('modul.materi', ['filter' => $mp])); ?>" class="chip <?php echo e(($filter ?? 'Semua') === $mp ? 'active' : ''); ?>"><?php echo e($mp); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="cards-grid">
    <?php $__empty_1 = true; $__currentLoopData = $materis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="module-card">
            <div>
                <div style="margin-bottom: 12px;">
                    <span class="badge badge-primary"><?php echo e($m->mapel); ?></span>
                </div>
                <h3 class="module-card-title"><?php echo e($m->judul); ?></h3>
                <p class="module-card-desc"><?php echo e($m->deskripsi); ?></p>
            </div>

            <div class="module-card-actions">
                <a href="<?php echo e($m->file_path ? asset($m->file_path) : '#'); ?>" target="_blank" class="btn btn-primary btn-sm">
                    Lihat Materi
                </a>
                <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;"><?php echo e($m->kelas); ?></span>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card" style="grid-column: 1 / -1; text-align:center; color:#64748B;">
            Belum ada materi tersedia untuk filter ini.
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/murid/materi.blade.php ENDPATH**/ ?>