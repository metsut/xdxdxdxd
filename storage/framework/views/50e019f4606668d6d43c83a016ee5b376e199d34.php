

<?php $__env->startSection('title', 'Заказ #' . $order->id); ?>

<?php $__env->startSection('content'); ?>
<h1>Заказ #<?php echo e($order->id); ?></h1>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Информация о покупателе</div>
            <div class="card-body">
                <p><strong>ФИО:</strong> <?php echo e($order->full_name); ?></p>
                <p><strong>Email:</strong> <?php echo e($order->email); ?></p>
                <p><strong>Телефон:</strong> <?php echo e($order->phone); ?></p>
                <p><strong>Адрес доставки:</strong> <?php echo e($order->address); ?></p>
                <p><strong>Пожелания:</strong> <?php echo e($order->notes ?: 'Нет'); ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Статус заказа</div>
            <div class="card-body">
                <p><strong>Текущий статус:</strong> 
                    <?php if($order->status == 'new'): ?>
                        <span class="badge bg-warning">Новый</span>
                    <?php elseif($order->status == 'paid'): ?>
                        <span class="badge bg-success">Оплачен</span>
                    <?php elseif($order->status == 'cancelled'): ?>
                        <span class="badge bg-danger">Отменён</span>
                    <?php endif; ?>
                </p>
                <form method="POST" action="<?php echo e(route('admin.orders.update-status', $order->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="row g-2">
                        <div class="col-auto">
                            <select name="status" class="form-select">
                                <option value="new" <?php echo e($order->status == 'new' ? 'selected' : ''); ?>>Новый</option>
                                <option value="paid" <?php echo e($order->status == 'paid' ? 'selected' : ''); ?>>Оплачен</option>
                                <option value="cancelled" <?php echo e($order->status == 'cancelled' ? 'selected' : ''); ?>>Отменён</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Изменить статус</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<h3>Состав заказа</h3>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Товар</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Сумма</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($item->product->name); ?></td>
            <td><?php echo e(number_format($item->price, 2, ',', ' ')); ?> руб.</td>
            <td><?php echo e($item->quantity); ?></td>
            <td><?php echo e(number_format($item->price * $item->quantity, 2, ',', ' ')); ?> руб.</td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3">Итого</th>
            <th><?php echo e(number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }), 2, ',', ' ')); ?> руб.</th>
        </tr>
    </tfoot>
</table>

<a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-secondary">Назад к списку</a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>