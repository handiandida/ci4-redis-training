<?= $this->extend('layout/auth') ?>

<?= $this->section('content') ?>
<div class="card p-4" style="width: 380px;">
  <h4 class="text-center mb-3">Register Admin</h4>

  <?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>
  <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <form action="/register" method="post">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button class="btn btn-success w-100">Daftar</button>
    <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="/login">Login</a></p>
  </form>
</div>
<?= $this->endSection() ?>
