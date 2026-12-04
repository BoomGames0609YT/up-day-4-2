
<?php $__env->startSection('title', 'Админ-панель'); ?>

<?php $__env->startSection('content'); ?>
<h3>Все заявки</h3>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Пользователь</th>
            <th>Помещение</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($booking->user->fio); ?><br><small><?php echo e($booking->user->email); ?></small></td>
                <td><?php echo e($booking->room->name); ?></td>
                <td><?php echo e($booking->start_date); ?></td>
                <td><?php echo e($booking->payment_method); ?></td>
                <td>
                    <?php if($booking->status == 'Новая'): ?>
                        <span class="badge bg-info"><?php echo e($booking->status); ?></span>
                    <?php elseif($booking->status == 'Мероприятие назначено'): ?>
                        <span class="badge bg-warning"><?php echo e($booking->status); ?></span>
                    <?php else: ?>
                        <span class="badge bg-success"><?php echo e($booking->status); ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <form method="POST" action="<?php echo e(route('admin.updateStatus', $booking->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <select name="status" class="form-control form-control-sm">
                            <option value="Новая" <?php echo e($booking->status == 'Новая' ? 'selected' : ''); ?>>Новая</option>
                            <option value="Мероприятие назначено" <?php echo e($booking->status == 'Мероприятие назначено' ? 'selected' : ''); ?>>Мероприятие назначено</option>
                            <option value="Мероприятие завершено" <?php echo e($booking->status == 'Мероприятие завершено' ? 'selected' : ''); ?>>Мероприятие завершено</option>
                        </select>
                        <button class="btn btn-primary btn-sm mt-1">Обновить</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\is77-gavrilovyaa\Desktop\laravel\resources\views/admin/index.blade.php ENDPATH**/ ?>