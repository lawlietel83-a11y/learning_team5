<?php $__env->startSection('title', 'Penilaian'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Penilaian</h1>
        <p class="page-subtitle">Input, edit, dan publikasikan nilai murid</p>
    </div>
    <form action="<?php echo e(route('penilaian.publishAll')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-primary">Publikasikan Semua</button>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Murid</th>
                    <th>Tugas / Kuis</th>
                    <th>Nilai</th>
                    <th>Publikasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $penilaians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><div class="cell-main"><?php echo e($p->user->name ?? '-'); ?></div></td>
                        <td><?php echo e($p->judul_item); ?></td>
                        <td><strong style="font-size: 15px;"><?php echo e($p->nilai); ?></strong></td>
                        <td>
                            <?php if($p->is_published): ?>
                                <span class="badge badge-green">Dipublikasi</span>
                            <?php else: ?>
                                <span class="badge badge-yellow">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form action="<?php echo e(route('penilaian.toggle', $p->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php if($p->is_published): ?>
                                    <button type="submit" class="btn btn-outline btn-sm">Tarik Publikasi</button>
                                <?php else: ?>
                                    <button type="submit" class="btn btn-primary btn-sm">Publikasikan</button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Belum ada data nilai.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        <?php echo e($penilaians->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/guru/nilai.blade.php ENDPATH**/ ?>