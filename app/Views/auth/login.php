<?= $this->extend('layout/auth') ?>

<?= $this->section('content') ?>
<div class="card p-4" style="width: 350px;">
  <h4 class="text-center mb-3">Admin Login</h4>

  <?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>
  <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <form action="/login" method="post">
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button class="btn btn-primary w-100">Login</button>
    <p class="text-center mt-3 mb-0">Belum punya akun? <a href="/register">Daftar</a></p>
  </form>
</div>
<?= $this->endSection() ?>
