
<?php $__env->startSection('title', 'Новая заявка'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3>Оформление заявки на бронирование</h3>
                <form method="POST" action="<?php echo e(route('bookings.store')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label>Помещение</label>
                        <select name="room_id" class="form-control" required>
                            <?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($room->id); ?>"><?php echo e($room->name); ?> (<?php echo e($room->type); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Дата начала конференции</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Способ оплаты</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="Карта">Карта</option>
                            <option value="СБП">СБП</option>
                            <option value="Наличные">Наличные</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Создать заявку</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\is77-gavrilovyaa\Desktop\laravel\resources\views/bookings/create.blade.php ENDPATH**/ ?>