
<?php $__env->startSection('title', 'Личный кабинет'); ?>

<?php $__env->startSection('content'); ?>
<h3>Мои заявки</h3>

<?php if($bookings->isEmpty()): ?>
    <p>У вас пока нет заявок. <a href="<?php echo e(route('bookings.create')); ?>">Создать первую</a></p>
<?php endif; ?>

<?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card mb-3">
        <div class="card-body">
            <h5><?php echo e($booking->room->name); ?> <span class="badge bg-secondary"><?php echo e($booking->room->type); ?></span></h5>
            <p>Статус: <strong><?php echo e($booking->status); ?></strong></p>
            <p>Дата начала: <?php echo e($booking->start_date); ?> | Оплата: <?php echo e($booking->payment_method); ?></p>

            <?php if($booking->review): ?>
                <div class="alert alert-info">Ваш отзыв: <?php echo e($booking->review->text); ?></div>
            <?php else: ?>
                <form method="POST" action="<?php echo e(route('reviews.store', $booking->id)); ?>" class="mt-2">
                    <?php echo csrf_field(); ?>
                    <textarea name="text" class="form-control mb-2" placeholder="Ваш отзыв" required></textarea>
                    <button class="btn btn-primary btn-sm">Добавить отзыв</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\is77-gavrilovyaa\Desktop\laravel\resources\views/dashboard.blade.php ENDPATH**/ ?>