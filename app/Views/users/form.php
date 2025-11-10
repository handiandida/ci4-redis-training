<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="container">
  <div class="card p-4">
    <h4><?= esc($title) ?></h4>
    <form action="<?= isset($user) ? '/users/update/'.$user['id'] : '/users/store' ?>" method="post">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control"
               value="<?= esc($user['username'] ?? '') ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               value="<?= esc($user['email'] ?? '') ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password <?= isset($user) ? '(Opsional)' : '' ?></label>
        <input type="password" name="password" class="form-control"
               <?= isset($user) ? '' : 'required' ?>>
      </div>

      <button type="submit" class="btn btn-success">Simpan</button>
      <a href="/users" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
