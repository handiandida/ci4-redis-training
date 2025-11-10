<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-md-4">
      <div class="card text-bg-primary p-3">
        <h5>Total Users</h5>
        <p class="fs-3 fw-bold">12</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-bg-success p-3">
        <h5>Active Employees</h5>
        <p class="fs-3 fw-bold">45</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-bg-warning p-3">
        <h5>Pending Requests</h5>
        <p class="fs-3 fw-bold">5</p>
      </div>
    </div>
  </div>

  <div class="card mt-4 p-4">
    <h5>Welcome to the Admin Dashboard</h5>
    <p class="text-muted mb-0">Manage users, employees, and system settings from here.</p>
  </div>
</div>
<?= $this->endSection() ?>
