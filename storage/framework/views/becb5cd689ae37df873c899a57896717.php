<?php $__env->startSection('title', 'Daftar Kuis'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Kuis Online</h1>
        <p class="page-subtitle">Daftar kuis pilihan ganda kelas <?php echo e($user->kelas ?? 'XII RPL 2'); ?></p>
    </div>
</div>

<div class="cards-grid">
    <?php $__empty_1 = true; $__currentLoopData = $kuisList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $sub = $submissions->get($k->id);
        ?>
        <div class="module-card">
            <div>
                <div class="module-card-top">
                    <?php if($sub): ?>
                        <span class="badge badge-green">Selesai</span>
                    <?php else: ?>
                        <span class="badge badge-yellow">Belum dikerjakan</span>
                    <?php endif; ?>
                    <span style="font-size: 12px; color: var(--text-muted);"><?php echo e($k->deadline); ?></span>
                </div>

                <h3 class="module-card-title"><?php echo e($k->judul); ?></h3>
                <p class="module-card-desc">
                    <strong><?php echo e($k->mapel); ?></strong> · <?php echo e($k->soals_count); ?> Soal Pilihan Ganda · Durasi <?php echo e($k->durasi_menit); ?> Menit
                </p>
            </div>

            <?php if($sub): ?>
                <div class="grade-result-box" style="display:flex; align-items:center; justify-content:space-between;">
                    <span>Skor Kuis: <strong style="color:#15803D; font-size:15px;"><?php echo e($sub->nilai); ?></strong></span>
                    <a href="<?php echo e(route('modul.nilai')); ?>" class="btn btn-outline-primary btn-sm">Lihat Nilai</a>
                </div>
            <?php else: ?>
                <a href="<?php echo e(route('kuis.kerjakan', $k->id)); ?>" class="btn btn-primary btn-block">Mulai Kuis</a>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card" style="grid-column: 1 / -1; text-align:center; color:#64748B;">
            Belum ada kuis tersedia untuk kelas Anda.
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/murid/kuis_list.blade.php ENDPATH**/ ?>