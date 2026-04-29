

<?php $__env->startSection('title', 'Управление товарами'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Товары</h1>
    <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-success">Добавить товар</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Изображение</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Скидка</th>
            <th>Цена со скидкой</th>
            <th>Остаток</th>
            <th>Дата создания</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($product->id); ?></td>
            <td>
                <?php if($product->image): ?>
                    <img src="<?php echo e(asset('storage/' . $product->image)); ?>" style="max-height: 50px;" alt="">
                <?php else: ?>
                    Нет фото
                <?php endif; ?>
            </td>
            <td><?php echo e($product->name); ?></td>
            <td><?php echo e(number_format($product->price, 2, ',', ' ')); ?> руб.</td>
            <td>
                <?php if($product->discount_percent > 0): ?>
                    <?php echo e($product->discount_percent); ?>%
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?php echo e(number_format($product->final_price, 2, ',', ' ')); ?> руб.</td>
            <td><?php echo e($product->stock); ?></td>
            <td><?php echo e($product->created_at->format('d.m.Y')); ?></td>
            <td>
                <a href="<?php echo e(route('admin.products.edit', $product->id)); ?>" class="btn btn-sm btn-primary">Редактировать</a>
                <form action="<?php echo e(route('admin.products.destroy', $product->id)); ?>" method="POST" style="display: inline-block;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить товар?')">Удалить</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>


<div class="mt-4">
    <?php echo e($products->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/products/index.blade.php ENDPATH**/ ?>