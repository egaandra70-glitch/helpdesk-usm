<?php $__env->startSection('title', 'Daftar Tiket - Helpdesk TI Kampus'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem;">
        <h1 style="margin: 0;">Daftar Tiket Laporan Gangguan</h1>
        <div class="action-group">
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('tickets.export.csv')); ?>" class="btn">Ekspor CSV</a>
                <a href="<?php echo e(route('tickets.create')); ?>" class="btn btn-primary">+ Buat Tiket Baru</a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-primary">Login untuk Buat Tiket</a>
            <?php endif; ?>
        </div>
    </div>

    <form method="GET" action="<?php echo e(route('tickets.index')); ?>" class="filter-bar">
        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari judul / deskripsi...">
        <select name="category_id">
            <option value="">-- Semua Kategori --</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>" <?php if(request('category_id') == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="status">
            <option value="">-- Semua Status --</option>
            <option value="open" <?php if(request('status') === 'open'): echo 'selected'; endif; ?>>Open</option>
            <option value="in_progress" <?php if(request('status') === 'in_progress'): echo 'selected'; endif; ?>>In Progress</option>
            <option value="closed" <?php if(request('status') === 'closed'): echo 'selected'; endif; ?>>Closed</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        <?php if(request()->hasAny(['search', 'category_id', 'status'])): ?>
            <a href="<?php echo e(route('tickets.index')); ?>" class="btn">Reset</a>
        <?php endif; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul Tiket</th>
                <th>Kategori</th>
                <th>Pelapor</th>
                <th>Prioritas</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>#<?php echo e($ticket->id); ?></td>
                    <td>
                        <strong><?php echo e($ticket->title); ?></strong>
                        <?php if($ticket->attachment_path): ?>
                            <span style="font-size: 0.75rem; background: #e0f2fe; color: #0369a1; padding: 0.1rem 0.45rem; border-radius: 4px; margin-left: 0.3rem;">Foto</span>
                        <?php endif; ?>
                        <?php if($ticket->comments_count > 0): ?>
                            <span style="font-size: 0.75rem; background: #f1f5f9; color: #475569; padding: 0.1rem 0.45rem; border-radius: 4px; margin-left: 0.25rem;"><?php echo e($ticket->comments_count); ?> komentar</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($ticket->category->name); ?></td>
                    <td><?php echo e($ticket->user->name); ?></td>
                    <td><span class="badge badge-<?php echo e($ticket->priority); ?>"><?php echo e($ticket->priority); ?></span></td>
                    <td><span class="badge badge-<?php echo e($ticket->status); ?>"><?php echo e(str_replace('_', ' ', $ticket->status)); ?></span></td>
                    <td>
                        <div class="action-group">
                            <a href="<?php echo e(route('tickets.show', $ticket)); ?>" class="btn">Detail</a>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $ticket)): ?>
                                <a href="<?php echo e(route('tickets.edit', $ticket)); ?>" class="btn btn-warning">Edit</a>
                            <?php endif; ?>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $ticket)): ?>
                                <form method="POST" action="<?php echo e(route('tickets.destroy', $ticket)); ?>" style="margin: 0;"
                                      onsubmit="return confirm('Yakin ingin menghapus tiket #<?php echo e($ticket->id); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" style="text-align: center; color: #64748b; padding: 1.5rem;">Tidak ada tiket yang sesuai.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination-wrap">
        <div style="font-size: 0.9rem; color: #475569;">
            Menampilkan <?php echo e($tickets->firstItem() ?? 0); ?> - <?php echo e($tickets->lastItem() ?? 0); ?> dari <?php echo e($tickets->total()); ?> tiket
        </div>
        <div><?php echo e($tickets->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lenovo\source\helpdesk-usm\resources\views/tickets/index.blade.php ENDPATH**/ ?>