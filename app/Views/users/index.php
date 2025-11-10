<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<h4 class="mb-4">User Management</h4>

<a href="/users/create" class="btn btn-primary mb-3">+ Tambah User</a>

<div class="card p-3">
  <div class="table-responsive">
    <table id="userTable" class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Username</th>
          <th>Email</th>
          <th>Dibuat</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $i => $user): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= esc($user['username']) ?></td>
          <td><?= esc($user['email']) ?></td>
          <td><?= esc($user['created_at'] ?? '-') ?></td>
          <td>
            <a href="/users/edit/<?= $user['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="/users/delete/<?= $user['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  $(document).ready(function () {
    console.log('✅ jQuery loaded, DataTables init...');
    $('#userTable').DataTable({
      language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' },
      pageLength: 10,
      responsive: true,
    });
  });
</script>
<?= $this->endSection() ?>
