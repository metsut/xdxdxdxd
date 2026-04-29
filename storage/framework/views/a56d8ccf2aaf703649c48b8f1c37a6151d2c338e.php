

<?php $__env->startSection('title', $product->name); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Главная</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo e($product->name); ?></li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6">
            <?php if($product->image): ?>
                <img src="<?php echo e(asset('storage/' . $product->image)); ?>" class="img-fluid rounded" alt="<?php echo e($product->name); ?>">
            <?php else: ?>
                <div class="bg-light text-center p-5 rounded">Нет изображения</div>
            <?php endif; ?>
        </div>
        <div class="col-md-6">
            <h1><?php echo e($product->name); ?></h1>
            <p class="lead"><?php echo e($product->description); ?></p>
            <div class="alert alert-info">
                После оплаты покупка фиксируется в личном кабинете. Выдача цифрового товара происходит вручную администратором.
            </div>
            
            <?php if($product->discount_percent > 0): ?>
                <p>
                    <span class="text-muted text-decoration-line-through h4"><?php echo e(number_format($product->price, 2, ',', ' ')); ?> руб.</span>
                    <span class="text-danger h2"><?php echo e(number_format($product->final_price, 2, ',', ' ')); ?> руб.</span>
                    <span class="badge bg-danger fs-6">-<?php echo e($product->discount_percent); ?>%</span>
                </p>
            <?php else: ?>
                <h3 class="text-primary"><?php echo e(number_format($product->price, 2, ',', ' ')); ?> руб.</h3>
            <?php endif; ?>
            
            <?php if($product->stock > 0): ?>
                <p class="text-success mb-2">Доступно для покупки</p>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('checkout', $product->id)); ?>" class="btn btn-success btn-lg mt-3">Купить</a>
                <?php else: ?>
                    <div class="alert alert-info mt-3">
                        Чтобы купить товар, пожалуйста, <a href="<?php echo e(route('login')); ?>">войдите</a> или <a href="<?php echo e(route('register')); ?>">зарегистрируйтесь</a>.
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <p class="text-danger">Временно недоступно</p>
                <button class="btn btn-secondary btn-lg mt-3" disabled>Недоступно</button>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/products/show.blade.php ENDPATH**/ ?>