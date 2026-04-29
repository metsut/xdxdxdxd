

<?php $__env->startSection('title', 'Сообщения обратной связи'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Сообщения обратной связи</h1>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Имя</th>
            <th>Email</th>
            <th>Сообщение</th>
            <th>Дата</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($message->id); ?></td>
            <td><?php echo e($message->name); ?></td>
            <td><?php echo e($message->email); ?></td>
            <td><?php echo e(Str::limit($message->message, 50)); ?></td>
            <td><?php echo e($message->created_at->format('d.m.Y H:i')); ?></td>
            <td>
                <a href="<?php echo e(route('admin.contacts.show', $message->id)); ?>" class="btn btn-sm btn-info">Просмотр</a>
                <form action="<?php echo e(route('admin.contacts.destroy', $message->id)); ?>" method="POST" style="display: inline-block;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить сообщение?')">Удалить</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="6" class="text-center">Сообщений пока нет.</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php echo e($messages->links()); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/contacts/index.blade.php ENDPATH**/ ?>