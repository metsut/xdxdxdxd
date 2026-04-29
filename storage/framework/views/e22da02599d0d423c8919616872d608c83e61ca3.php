

<?php $__env->startSection('title', 'Каталог товаров'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1 class="mb-4">Каталог цифровых товаров</h1>
    <p class="text-muted mb-4">Программы, материалы и цифровой контент для компьютеров и смартфонов.</p>

    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if($product->image): ?>
                    <img src="<?php echo e(asset('storage/' . $product->image)); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>">
                <?php else: ?>
                    <div class="card-img-top bg-light text-center py-5">Нет фото</div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($product->name); ?></h5>
                    <p class="card-text"><?php echo e(Str::limit($product->description, 100)); ?></p>
                    <?php if($product->discount_percent > 0): ?>
                        <p class="card-text">
                            <span class="text-muted text-decoration-line-through"><?php echo e(number_format($product->price, 2, ',', ' ')); ?> руб.</span>
                            <span class="text-danger fw-bold"><?php echo e(number_format($product->final_price, 2, ',', ' ')); ?> руб.</span>
                            <span class="badge bg-danger">-<?php echo e($product->discount_percent); ?>%</span>
                        </p>
                    <?php else: ?>
                        <p class="card-text"><strong><?php echo e(number_format($product->price, 2, ',', ' ')); ?> руб.</strong></p>
                    <?php endif; ?>
                    <a href="<?php echo e(route('product.show', $product->id)); ?>" class="btn btn-primary">Открыть</a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <p>Цифровых товаров пока нет.</p>
        </div>
        <?php endif; ?>
    </div>

    <div class="mt-4">
        <?php echo e($products->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/products/index.blade.php ENDPATH**/ ?>