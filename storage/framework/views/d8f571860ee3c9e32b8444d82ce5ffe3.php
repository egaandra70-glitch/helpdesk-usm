<?php $__env->startSection('title', 'Dashboard Statistik - Helpdesk TI Kampus'); ?>

<?php $__env->startSection('content'); ?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
    <h1 style="margin: 0; color: #1b365d;">Dashboard Ringkasan Helpdesk TI</h1>
    <a href="<?php echo e(route('tickets.create')); ?>" class="btn btn-primary">+ Buat Tiket Baru</a>
</div>

<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-lbl">Total Semua Tiket</div>
        <div class="stat-num"><?php echo e($stats['total_tickets']); ?></div>
    </div>
    <div class="stat-box" style="border-top-color: #2563eb;">
        <div class="stat-lbl">Tiket Open</div>
        <div class="stat-num" style="color: #2563eb;"><?php echo e($stats['open_tickets']); ?></div>
    </div>
    <div class="stat-box" style="border-top-color: #d97706;">
        <div class="stat-lbl">In Progress</div>
        <div class="stat-num" style="color: #d97706;"><?php echo e($stats['in_progress']); ?></div>
    </div>
    <div class="stat-box" style="border-top-color: #16a34a;">
        <div class="stat-lbl">Selesai (Closed)</div>
        <div class="stat-num" style="color: #16a34a;"><?php echo e($stats['closed']); ?></div>
    </div>
    <div class="stat-box" style="border-top-color: #dc2626;">
        <div class="stat-lbl">Prioritas High</div>
        <div class="stat-num" style="color: #dc2626;"><?php echo e($stats['high_priority']); ?></div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.25rem;">
    <div class="card">
        <h2 style="margin-top: 0; color: #1b365d;">Rekapitulasi per Kategori</h2>
        <table>
            <thead>
                <tr>
                    <th>Kategori Gangguan</th>
                    <th>Jumlah Tiket</th>
                    <th>Proporsi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $byCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $pct = $stats['total_tickets'] > 0 ? round(($cat->tickets_count / $stats['total_tickets']) * 100) : 0;
                    ?>
                    <tr>
                        <td><strong><?php echo e($cat->name); ?></strong></td>
                        <td><?php echo e($cat->tickets_count); ?> tiket</td>
                        <td>
                            <div style="background: #e2e8f0; border-radius: 999px; height: 10px; width: 100%; overflow: hidden;">
                                <div style="background: #1b365d; height: 100%; width: <?php echo e($pct); ?>%;"></div>
                            </div>
                            <span style="font-size: 0.78rem; color: #64748b;"><?php echo e($pct); ?>%</span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2 style="margin-top: 0; color: #1b365d;">5 Tiket Laporan Terbaru</h2>
        <table>
            <thead>
                <tr>
                    <th>ID & Judul</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $recentTickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <a href="<?php echo e(route('tickets.show', $t)); ?>" style="color: #1b365d; font-weight: 600; text-decoration: none;">
                                #<?php echo e($t->id); ?> — <?php echo e($t->title); ?>

                            </a>
                            <div style="font-size: 0.8rem; color: #64748b;"><?php echo e($t->category->name); ?> &bull; <?php echo e($t->user->name); ?></div>
                        </td>
                        <td><span class="badge badge-<?php echo e($t->status); ?>"><?php echo e(str_replace('_', ' ', $t->status)); ?></span></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lenovo\source\helpdesk-usm\resources\views/dashboard/index.blade.php ENDPATH**/ ?>