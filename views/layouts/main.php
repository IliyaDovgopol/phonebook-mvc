<?php /** @var string $content */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Phonebook', ENT_QUOTES, 'UTF-8') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="/">Phonebook</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nb">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nb" class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/contacts">Contacts</a></li>
      </ul>
      <div class="d-flex">
        <?php if (!empty($_SESSION['user_id'])): ?>
          <a class="btn btn-outline-light btn-sm" href="/logout">logout</a>
        <?php else: ?>
          <a class="btn btn-outline-light btn-sm me-2" href="/">Login</a>
          <a class="btn btn-warning btn-sm" href="/register">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<main class="container my-4">
  <?= $content ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
