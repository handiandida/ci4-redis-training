<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= esc($title ?? 'Admin Panel') ?></title>

  <!-- ✅ Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

  <style>
    body {
      background: #f4f6f9;
      margin: 0;
      overflow-x: hidden;
      font-family: "Segoe UI", sans-serif;
    }

    .wrapper {
      display: flex;
      min-height: 100vh;
      overflow: hidden;
    }

    /* ✅ Sidebar */
    .sidebar {
      width: 240px;
      background-color: #212529;
      color: #fff;
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      z-index: 100;
      box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
    }

    .sidebar h4 {
      font-size: 1.2rem;
      font-weight: 600;
      text-align: center;
      padding: 20px 0;
      margin: 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar a {
      color: #ddd;
      text-decoration: none;
      padding: 12px 20px;
      display: block;
      transition: all 0.2s ease-in-out;
      border-left: 3px solid transparent;
      font-size: 15px;
    }

    .sidebar a:hover {
      background-color: #343a40;
      color: #fff;
      border-left: 3px solid #0d6efd;
    }

    .sidebar a.active {
      background-color: #0d6efd;
      color: #fff;
      font-weight: 600;
      border-left: 3px solid #0d6efd;
    }

    /* ✅ Main content */
    .main-content {
      flex: 1;
      margin-left: 240px;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ✅ Navbar */
    .navbar-top {
      background: #fff;
      border-bottom: 1px solid #dee2e6;
      height: 56px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      position: sticky;
      top: 0;
      z-index: 99;
    }

    /* ✅ Halaman isi */
    .page-content {
      flex: 1;
      overflow-y: auto;
      padding: 20px;
    }

    /* ✅ Responsiveness */
    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }
      .main-content {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>

<div class="wrapper">
  <!-- Sidebar -->
  <nav class="sidebar">
    <h4>Admin Panel</h4>
    <a href="/dashboard" class="<?= uri_string() === 'dashboard' ? 'active' : '' ?>">🏠 Dashboard</a>
    <a href="/users" class="<?= uri_string() === 'users' ? 'active' : '' ?>">👥 Users</a>
    <a href="/employees" class="<?= uri_string() === 'employees' ? 'active' : '' ?>">💼 Employees</a>
    <a href="/settings" class="<?= uri_string() === 'settings' ? 'active' : '' ?>">⚙️ Settings</a>
  </nav>

  <!-- Main -->
  <div class="main-content">
    <div class="navbar-top">
      <span>Welcome, <?= esc($username ?? 'Admin') ?></span>
      <a href="/logout" class="btn btn-sm btn-outline-danger">Logout</a>
    </div>

    <div class="page-content">
      <?= $this->renderSection('content') ?>
    </div>
  </div>
</div>

<!-- ✅ JS urutan yang benar -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<?= $this->renderSection('scripts') ?>
</body>
</html>
