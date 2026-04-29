

<?php $__env->startSection('title', 'Оплата заказа'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Оплата заказа #<?php echo e($order->id); ?></h1>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Детали заказа</div>
                <div class="card-body">
                    <p><strong>Сумма к оплате:</strong> 
                        <?php echo e(number_format($order->items->sum(function($item) { 
                            return $item->price * $item->quantity; 
                        }), 2, ',', ' ')); ?> руб.
                    </p>
                    <p><strong>Статус:</strong> 
                        <?php if($order->status == 'new'): ?>
                            <span class="badge bg-warning">Новый</span>
                        <?php elseif($order->status == 'paid'): ?>
                            <span class="badge bg-success">Оплачен</span>
                        <?php elseif($order->status == 'cancelled'): ?>
                            <span class="badge bg-danger">Отменён</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">Имитация оплаты</div>
                <div class="card-body">
                    <p>В реальном проекте здесь будет интеграция с банковской системой.</p>
                    <form method="POST" action="<?php echo e(route('payment.success', $order->id)); ?>" style="display: inline-block;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-success">Оплата прошла</button>
                    </form>
                    <form method="POST" action="<?php echo e(route('payment.fail', $order->id)); ?>" style="display: inline-block;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-danger">Оплата не прошла</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/payment/show.blade.php ENDPATH**/ ?>