

<?php $__env->startSection('title', 'Личный кабинет'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Личный кабинет</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <h3 class="mt-4">История заказов</h3>

    <?php if($orders->isEmpty()): ?>
        <p>У вас пока нет заказов.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>№ заказа</th>
                        <th>Дата</th>
                        <th>Товары</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($order->id); ?></td>
                        <td><?php echo e($order->created_at->format('d.m.Y H:i')); ?></td>
                        <td>
                            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo e($item->product->name); ?> (<?php echo e($item->quantity); ?> шт.)<br>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                        <td><?php echo e(number_format($order->items->sum(function($item) { 
                            return $item->price * $item->quantity; 
                        }), 2, ',', ' ')); ?> руб.</td>
                        <td>
                            <?php if($order->status == 'new'): ?>
                                <span class="badge bg-warning">Новый</span>
                            <?php elseif($order->status == 'paid'): ?>
                                <span class="badge bg-success">Оплачен</span>
                            <?php elseif($order->status == 'cancelled'): ?>
                                <span class="badge bg-danger">Отменён</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($order->status == 'new'): ?>
                                <a href="<?php echo e(route('payment.show', $order->id)); ?>" class="btn btn-sm btn-primary">Оплатить</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/cabinet/index.blade.php ENDPATH**/ ?>