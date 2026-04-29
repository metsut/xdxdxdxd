

<?php $__env->startSection('title', 'Связь с нами'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Связь с нами</h1>
    <p class="text-muted">Напишите нам, если есть вопросы по покупке цифровых товаров или доступу к заказу.</p>
    <form method="POST" action="<?php echo e(route('contact.send')); ?>">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label for="name" class="form-label">Имя</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Сообщение</label>
            <textarea class="form-control" id="message" name="message" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Отправить</button>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/contact/index.blade.php ENDPATH**/ ?>