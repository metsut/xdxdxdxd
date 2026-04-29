

<?php $__env->startSection('title', 'Управление заказами'); ?>

<?php $__env->startSection('content'); ?>
<h1>Заказы</h1>

<form method="GET" action="<?php echo e(route('admin.orders.index')); ?>" class="mb-4">
    <div class="row g-3">
        <div class="col-auto">
            <select name="status" class="form-select">
                <option value="">Все статусы</option>
                <option value="new" <?php echo e(request('status') == 'new' ? 'selected' : ''); ?>>Новые</option>
                <option value="paid" <?php echo e(request('status') == 'paid' ? 'selected' : ''); ?>>Оплаченные</option>
                <option value="cancelled" <?php echo e(request('status') == 'cancelled' ? 'selected' : ''); ?>>Отменённые</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Фильтровать</button>
        </div>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>№ заказа</th>
            <th>Покупатель</th>
            <th>Email</th>
            <th>Телефон</th>
            <th>Сумма</th>
            <th>Статус</th>
            <th>Дата</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($order->id); ?></td>
            <td><?php echo e($order->full_name); ?></td>
            <td><?php echo e($order->email); ?></td>
            <td><?php echo e($order->phone); ?></td>
            <td><?php echo e(number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }), 2, ',', ' ')); ?> руб.</td>
            <td>
                <?php if($order->status == 'new'): ?>
                    <span class="badge bg-warning">Новый</span>
                <?php elseif($order->status == 'paid'): ?>
                    <span class="badge bg-success">Оплачен</span>
                <?php elseif($order->status == 'cancelled'): ?>
                    <span class="badge bg-danger">Отменён</span>
                <?php endif; ?>
            </td>
            <td><?php echo e($order->created_at->format('d.m.Y H:i')); ?></td>
            <td>
                <a href="<?php echo e(route('admin.orders.show', $order->id)); ?>" class="btn btn-sm btn-info">Просмотр</a>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>


<div class="mt-4">
    <?php echo e($orders->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>