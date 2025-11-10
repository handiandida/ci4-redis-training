<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Admin Panel') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f9;
      display: flex;
      height: 100vh;
      overflow: hidden;
    }
    .sidebar {
      width: 250px;
      background: #343a40;
      color: white;
      flex-shrink: 0;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      padding: 12px 20px;
      display: block;
    }
    .sidebar a:hover {
      background: #495057;
    }
    .content {
      flex-grow: 1;
      overflow-y: auto;
      padding: 20px;
    }
    .navbar {
      background: white;
      border-bottom: 1px solid #ddd;
      height: 56px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <?= $this->include('layout/sidebar') ?>

  <!-- Main content -->
  <div class="content">
    <div class="navbar">
      <span>Welcome, <?= esc($username ?? 'Admin') ?></span>
      <a href="/logout" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>

    <div class="mt-3">
      <?= $this->renderSection('content') ?>
    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
