<?php $__env->startSection('title', 'Dashboard Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard Guru</h1>
        <p class="page-subtitle">Halo, <?php echo e($user->name); ?> — ringkasan kegiatan pembelajaran</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-box">📚</div>
        <div class="stat-label">Total Materi</div>
        <div class="stat-value"><?php echo e($stats['total_materi']); ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">📄</div>
        <div class="stat-label">Total Tugas</div>
        <div class="stat-value"><?php echo e($stats['total_tugas']); ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">❓</div>
        <div class="stat-label">Total Kuis</div>
        <div class="stat-value"><?php echo e($stats['total_kuis']); ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">📥</div>
        <div class="stat-label">Total Pengumpulan</div>
        <div class="stat-value"><?php echo e($stats['total_pengumpulan']); ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">⏱️</div>
        <div class="stat-label">Menunggu Pemeriksaan</div>
        <div class="stat-value"><?php echo e($stats['menunggu_pemeriksaan']); ?></div>
        <div class="stat-note primary">Perlu dinilai</div>
    </div>
</div>

<?php
    $maxVal = collect($chartData)->max('value') ?: 1;
?>

<div class="two-col-grid">
    <div class="card">
        <div class="card-title">Aktivitas Pembelajaran</div>
        <div class="card-subtitle">Pengumpulan tugas per hari</div>

        <div class="bar-chart-wrap">
            <?php $__currentLoopData = $chartData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $heightPct = max(24, round(($bar['value'] / $maxVal) * 140));
                ?>
                <div class="bar-col">
                    <div class="bar-val"><?php echo e($bar['value']); ?></div>
                    <div class="bar-fill <?php echo e($bar['active'] ? 'active' : ''); ?>" style="height: <?php echo e($heightPct); ?>px;"></div>
                    <div class="bar-label"><?php echo e($bar['label']); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="card">
        <div class="card-title" style="margin-bottom: 12px;">Perlu Diperiksa</div>

        <?php $__empty_1 = true; $__currentLoopData = $perluDiperiksa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="info-row">
                <div>
                    <div class="cell-main"><?php echo e($item->user->name ?? 'Murid'); ?></div>
                    <div class="cell-sub"><?php echo e($item->judul_item); ?></div>
                </div>
                <a href="<?php echo e(route('modul.subs')); ?>" class="btn btn-outline-primary btn-sm">Periksa</a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="cell-sub" style="padding: 16px 0;">Semua jawaban sudah diperiksa.</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/guru/dashboard.blade.php ENDPATH**/ ?>