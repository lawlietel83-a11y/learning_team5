<?php $__env->startSection('title', 'Tugas Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Tugas Saya</h1>
        <p class="page-subtitle">Daftar tugas kelas <?php echo e($user->kelas ?? 'XII RPL 2'); ?></p>
    </div>
</div>

<div class="cards-grid">
    <?php $__empty_1 = true; $__currentLoopData = $tugasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $sub = $submissions->get($t->id);
        ?>
        <div class="module-card">
            <div>
                <div class="module-card-top">
                    <?php if(! $sub): ?>
                        <span class="badge badge-red">Belum dikumpulkan</span>
                    <?php elseif($sub->status === 'Dinilai' && $sub->is_published): ?>
                        <span class="badge badge-green">Dinilai</span>
                    <?php else: ?>
                        <span class="badge badge-yellow">Menunggu</span>
                    <?php endif; ?>
                    <span style="font-size: 12px; color: var(--text-muted);"><?php echo e($t->deadline); ?></span>
                </div>

                <h3 class="module-card-title"><?php echo e($t->judul); ?></h3>
                <p class="module-card-desc">
                    <strong><?php echo e($t->mapel); ?></strong> · <?php echo e($t->deskripsi); ?>

                </p>
            </div>

            <?php if(! $sub): ?>
                <form action="<?php echo e(route('tugas.submit', $t->id)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="upload-box">
                        <label>Upload File Jawaban</label>
                        <input type="file" name="file_jawaban" required style="font-size: 12.5px; width: 100%;">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Kumpulkan Tugas</button>
                </form>
            <?php else: ?>
                <div class="grade-result-box">
                    <div style="margin-bottom: 4px;">File: <strong><?php echo e($sub->file_name); ?></strong></div>
                    <?php if($sub->is_published && ! is_null($sub->nilai)): ?>
                        <div style="margin-bottom: 4px;">Nilai: <strong style="color: #15803D; font-size: 15px;"><?php echo e($sub->nilai); ?></strong></div>
                        <?php if($sub->feedback): ?>
                            <div class="cell-sub">Feedback: <?php echo e($sub->feedback); ?></div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="cell-sub">Jawaban sudah dikumpulkan dan sedang menunggu penilaian guru.</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card" style="grid-column: 1 / -1; text-align:center; color:#64748B;">
            Belum ada tugas untuk kelas Anda.
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/murid/tugas.blade.php ENDPATH**/ ?>