<?php $__env->startSection('title', $kuis->judul); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header" style="align-items: center;">
    <div>
        <h1 class="page-title"><?php echo e($kuis->judul); ?></h1>
        <p class="page-subtitle"><?php echo e($kuis->mapel); ?> · <?php echo e($kuis->soals->count()); ?> Soal Pilihan Ganda</p>
    </div>
    <div class="timer-badge">
        <span>⏱️</span>
        <span id="quizTimerDisplay" data-seconds="<?php echo e($kuis->durasi_menit * 60); ?>">
            <?php echo e(str_pad($kuis->durasi_menit, 2, '0', STR_PAD_LEFT)); ?>:00
        </span>
    </div>
</div>

<form action="<?php echo e(route('kuis.submit', $kuis->id)); ?>" method="POST" id="quizSubmitForm">
    <?php echo csrf_field(); ?>

    <?php $__currentLoopData = $kuis->soals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $soal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="soal-card">
            <div class="soal-question"><?php echo e($soal->nomor); ?>. <?php echo e($soal->pertanyaan); ?></div>

            <?php $__currentLoopData = ['A' => $soal->opsi_a, 'B' => $soal->opsi_b, 'C' => $soal->opsi_c, 'D' => $soal->opsi_d]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $huruf => $teks): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="option-item">
                    <input type="radio" name="jawaban[<?php echo e($soal->id); ?>]" value="<?php echo e($huruf); ?>" required>
                    <span><?php echo e($huruf); ?>. <?php echo e($teks); ?></span>
                </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 20px;">
        <a href="<?php echo e(route('modul.kuis')); ?>" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary">Selesai dan Kirim Jawaban</button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/murid/kuis_kerjakan.blade.php ENDPATH**/ ?>