<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Конференции.РФ'); ?></title>
    <link href="<?php echo e(asset('css/bootstrap.min.css')); ?>" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?php echo e(route('dashboard')); ?>">Конференции.РФ</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <?php if(auth()->guard()->check()): ?>
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link" href="<?php echo e(route('dashboard')); ?>">Личный кабинет</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo e(route('bookings.create')); ?>">Новая заявка</a>
          </li>
          <?php if(Auth::user()->is_admin): ?>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo e(route('admin.index')); ?>">Админ-панель</a>
            </li>
          <?php endif; ?>
        </ul>
        <ul class="navbar-nav">
          <li class="nav-item">
            <span class="nav-link"><?php echo e(Auth::user()->fio); ?></span>
          </li>
          <li class="nav-item">
            <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline">
              <?php echo csrf_field(); ?>
              <button type="submit" class="btn btn-outline-secondary btn-sm">Выйти</button>
            </form>
          </li>
        </ul>
      <?php else: ?>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="<?php echo e(route('login')); ?>">Вход</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo e(route('register')); ?>">Регистрация</a>
          </li>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?php echo e(session('success')); ?>

      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if($errors->any()): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <ul class="mb-0">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php echo $__env->yieldContent('content'); ?>
</div>

<script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>"></script>
</body>
</html><?php /**PATH C:\Users\is77-gavrilovyaa\Desktop\laravel\resources\views/layout.blade.php ENDPATH**/ ?>