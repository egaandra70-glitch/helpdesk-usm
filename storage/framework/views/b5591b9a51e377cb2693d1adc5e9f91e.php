<?php $__env->startSection('title', 'Manajemen Kategori - Helpdesk TI Kampus'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h1 style="margin-top: 0; color: #1b365d;">Manajemen Kategori Layanan TI</h1>

    <form method="POST" action="<?php echo e(route('categories.store')); ?>" style="display: flex; gap: 0.65rem; flex-wrap: wrap; margin-bottom: 1.25rem;">
        <?php echo csrf_field(); ?>
        <input
            type="text"
            name="name"
            value="<?php echo e(old('name')); ?>"
            placeholder="Nama kategori baru (misal: Server & Cloud)"
            class="form-control"
            style="max-width: 300px;"
        >
        <input
            type="text"
            name="description"
            value="<?php echo e(old('description')); ?>"
            placeholder="Deskripsi singkat (opsional)"
            class="form-control"
            style="max-width: 340px;"
        >
        <button type="submit" class="btn btn-primary">+ Tambah Kategori</button>
    </form>
    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-text" style="margin-bottom: 1rem;"><?php echo e($message); ?></div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Total Tiket</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>#<?php echo e($cat->id); ?></td>
                    <td><strong><?php echo e($cat->name); ?></strong></td>
                    <td><?php echo e($cat->description ?? '-'); ?></td>
                    <td><?php echo e($cat->tickets_count); ?> tiket</td>
                    <td>
                        <form method="POST" action="<?php echo e(route('categories.destroy', $cat)); ?>" style="margin: 0;"
                              onsubmit="return confirm('Hapus kategori <?php echo e(addslashes($cat->name)); ?>?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lenovo\source\helpdesk-usm\resources\views/categories/index.blade.php ENDPATH**/ ?>