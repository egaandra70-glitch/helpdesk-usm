<?php $__env->startSection('title', 'Detail Tiket #' . $ticket->id . ' - Helpdesk TI Kampus'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
        <h1 style="margin: 0;">Detail Tiket #<?php echo e($ticket->id); ?></h1>
        <div class="action-group">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $ticket)): ?>
                <a href="<?php echo e(route('tickets.edit', $ticket)); ?>" class="btn btn-warning">Edit Tiket</a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $ticket)): ?>
                <form method="POST" action="<?php echo e(route('tickets.destroy', $ticket)); ?>" style="margin: 0;"
                      onsubmit="return confirm('Yakin ingin menghapus tiket #<?php echo e($ticket->id); ?> ini?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">Hapus Tiket</button>
                </form>
            <?php endif; ?>
            <a href="<?php echo e(route('tickets.index')); ?>" class="btn">&larr; Kembali ke Daftar</a>
        </div>
    </div>

    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 1rem 0;">

    <h2 style="margin-top: 0; color: #1b365d;"><?php echo e($ticket->title); ?></h2>

    <p>
        <strong>Kategori:</strong> <?php echo e($ticket->category->name); ?> &nbsp;|&nbsp;
        <strong>Prioritas:</strong> <span class="badge badge-<?php echo e($ticket->priority); ?>"><?php echo e($ticket->priority); ?></span> &nbsp;|&nbsp;
        <strong>Status:</strong> <span class="badge badge-<?php echo e($ticket->status); ?>"><?php echo e(str_replace('_', ' ', $ticket->status)); ?></span>
    </p>

    <p>
        <strong>Pelapor:</strong> <?php echo e($ticket->user->name); ?> (<?php echo e($ticket->user->email); ?>)<br>
        <strong>Waktu Dibuat:</strong> <?php echo e($ticket->created_at->format('d M Y, H:i')); ?> WIB<br>
        <strong>Terakhir Diperbarui:</strong> <?php echo e($ticket->updated_at->format('d M Y, H:i')); ?> WIB
    </p>

    <div style="background: #f8fafc; border-left: 4px solid #1b365d; padding: 1rem; border-radius: 4px; margin-top: 1rem;">
        <strong>Deskripsi Masalah:</strong>
        <p style="margin-bottom: 0;"><?php echo e($ticket->description); ?></p>
    </div>

    <?php if($ticket->attachment_path): ?>
        <div style="margin-top: 1.25rem;">
            <strong>Lampiran Foto Bukti Gangguan:</strong>
            <div style="margin-top: 0.5rem;">
                <a href="<?php echo e(asset('storage/' . $ticket->attachment_path)); ?>" target="_blank">
                    <img src="<?php echo e(asset('storage/' . $ticket->attachment_path)); ?>" alt="Lampiran Tiket #<?php echo e($ticket->id); ?>" style="max-width: 100%; max-height: 360px; border-radius: 8px; border: 1px solid #cbd5e1;">
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <h2 style="margin-top: 0; color: #1b365d;">Diskusi & Tindak Lanjut Tiket (<?php echo e($ticket->comments->count()); ?>)</h2>

    <?php if(auth()->guard()->check()): ?>
        <form method="POST" action="<?php echo e(route('tickets.comments.store', $ticket)); ?>" style="margin-bottom: 1.5rem;">
            <?php echo csrf_field(); ?>
            <div class="form-group" style="margin-bottom: 0.6rem;">
                <label for="body">Tambahkan Komentar / Pembaruan Penanganan</label>
                <textarea
                    name="body"
                    id="body"
                    rows="3"
                    placeholder="Tulis keterangan tambahan atau catatan tindak lanjut teknisi..."
                    class="form-control <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                ><?php echo e(old('body')); ?></textarea>
                <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="error-text"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Komentar</button>
        </form>
    <?php else: ?>
        <p style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 6px; color: #475569;">
            Silakan <a href="<?php echo e(route('login')); ?>" style="color: #1b365d; font-weight: 600;">Login</a> untuk menambahkan komentar tindak lanjut pada tiket ini.
        </p>
    <?php endif; ?>

    <?php $__empty_1 = true; $__currentLoopData = $ticket->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="border-top: 1px solid #e2e8f0; padding: 0.9rem 0; display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
            <div>
                <div style="font-weight: 600; color: #1e293b;">
                    <?php echo e($comment->user->name); ?>

                    <span style="font-weight: 400; font-size: 0.82rem; color: #64748b; margin-left: 0.4rem;">
                        <?php echo e($comment->created_at->diffForHumans()); ?> (<?php echo e($comment->created_at->format('d M Y, H:i')); ?>)
                    </span>
                </div>
                <p style="margin: 0.35rem 0 0 0; color: #334155;"><?php echo e($comment->body); ?></p>
            </div>
            <?php if(auth()->guard()->check()): ?>
                <?php if(Auth::id() === $comment->user_id || str_contains(strtolower(Auth::user()->email), 'admin')): ?>
                    <form method="POST" action="<?php echo e(route('tickets.comments.destroy', [$ticket, $comment])); ?>" style="margin: 0;"
                          onsubmit="return confirm('Hapus komentar ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.55rem; font-size: 0.78rem;">Hapus</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="color: #64748b; margin-bottom: 0;">Belum ada komentar tindak lanjut pada tiket ini.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lenovo\source\helpdesk-usm\resources\views/tickets/show.blade.php ENDPATH**/ ?>