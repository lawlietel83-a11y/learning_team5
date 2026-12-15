<?php $__env->startSection('title', 'Status Belajar'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Status Belajar</h1>
        <p class="page-subtitle">Pantau perkembangan belajar <?php echo e($user->name); ?> (<?php echo e($user->kelas ?? 'XII RPL 2'); ?>)</p>
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div style="font-size: 16px; font-weight: 800; color: var(--text-main);">
        Progress Pembelajaran: <?php echo e($progress); ?>%
    </div>
    <div class="progress-track">
        <div class="progress-fill" style="width: <?php echo e($progress); ?>%;"></div>
    </div>
    <div class="cell-sub">Berdasarkan tugas dan kuis yang telah diselesaikan</div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-box">📚</div>
        <div class="stat-label">Materi Tersedia</div>
        <div class="stat-value"><?php echo e($materiTersedia); ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">🏆</div>
        <div class="stat-label">Tugas & Kuis Selesai</div>
        <div class="stat-value"><?php echo e($selesaiCount); ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">⏱️</div>
        <div class="stat-label">Belum Selesai</div>
        <div class="stat-value"><?php echo e($belumSelesai); ?></div>
        <div class="stat-note">Segera kerjakan</div>
    </div>
</div>

<?php
    $maxVal = collect($perkembanganNilai)->max('value') ?: 100;
?>

<div class="card">
    <div class="card-title">Perkembangan Nilai</div>

    <div class="bar-chart-wrap" style="padding: 28px 24px 0;">
        <?php $__currentLoopData = $perkembanganNilai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $heightPct = max(30, round(($bar['value'] / $maxVal) * 140));
            ?>
            <div class="bar-col">
                <div class="bar-val"><?php echo e($bar['value']); ?></div>
                <div class="bar-fill <?php echo e($bar['active'] ? 'active' : ''); ?>" style="height: <?php echo e($heightPct); ?>px;"></div>
                <div class="bar-label"><?php echo e($bar['label']); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/murid/status_belajar.blade.php ENDPATH**/ ?>