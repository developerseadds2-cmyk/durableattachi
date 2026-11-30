<?php $__env->startSection('title', 'Login — Durable Suitcase House'); ?>

<?php $__env->startSection('content'); ?>
<div style="background:linear-gradient(135deg, #142D4E 0%, #0F2137 100%); padding:52px 0; text-align:center; color:#ffffff; border-bottom:2px solid #C59A55;">
  <div class="container">
    <span style="font-size:0.75rem; font-weight:800; letter-spacing:3px; text-transform:uppercase; color:#C59A55; display:block; margin-bottom:8px;">Customer Account</span>
    <h1 style="font-family:var(--font-serif); font-size:clamp(1.8rem, 3.5vw, 2.5rem); font-weight:700; color:#ffffff; margin:0;">Welcome Back</h1>
  </div>
</div>

<div class="container py-5" style="background:#fbf9f4; min-height:55vh;">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <form method="POST" action="<?php echo e(route('login.post')); ?>" style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:14px; padding:36px 32px; box-shadow:0 8px 30px rgba(20,45,78,0.08);">
        <?php echo csrf_field(); ?>
        <h5 style="font-family:var(--font-serif); font-size:1.45rem; font-weight:700; color:#142D4E; margin-bottom:6px; text-align:center;">Sign In</h5>
        <p class="text-center text-muted small mb-4">Access your orders, wishlist, and saved addresses</p>

        <?php if(session('error')): ?>
          <div class="alert alert-danger small rounded-3"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php if(session('success')): ?>
          <div class="alert alert-success small rounded-3"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="mb-3">
          <label class="small fw-bold d-block mb-1" style="color:#142D4E;">Email Address</label>
          <input type="email" name="email" class="form-control" style="border:1.5px solid #cbd5e1; border-radius:8px; padding:11px 14px; font-size:0.92rem;" value="<?php echo e(old('email')); ?>" placeholder="name@example.com" required autofocus>
          <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between mb-1">
            <label class="small fw-bold" style="color:#142D4E;">Password</label>
            <a href="<?php echo e(route('password.request')); ?>" class="small fw-600" style="color:#A97E3B;">Forgot?</a>
          </div>
          <input type="password" name="password" class="form-control" style="border:1.5px solid #cbd5e1; border-radius:8px; padding:11px 14px; font-size:0.92rem;" placeholder="Enter your password" required>
          <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" name="remember" id="remember">
          <label class="form-check-label small text-muted" for="remember">Remember me</label>
        </div>

        <button type="submit" class="w-100" style="background:#142D4E; color:#ffffff; border:none; border-radius:8px; padding:13px 20px; font-weight:700; font-size:0.95rem; letter-spacing:0.4px; box-shadow:0 4px 12px rgba(20,45,78,0.22); cursor:pointer;">
          Sign In
        </button>

        <p class="text-center text-muted small mt-4 mb-0">
          Don't have an account? <a href="<?php echo e(route('register')); ?>" class="fw-bold" style="color:#142D4E;">Register</a>
        </p>
      </form>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\durableattachi\resources\views/frontend/auth/login.blade.php ENDPATH**/ ?>