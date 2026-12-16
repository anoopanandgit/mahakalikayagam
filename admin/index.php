<?php

session_start();
$err = '';
// require __DIR__ . '/config/connection.php';
require __DIR__ . '/functions/functions.php';


?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Chettan+2:wght@700&display=swap" rel="stylesheet">
</head>
<body class="bg-light login-page">
<div class="login-wrapper">
    <div class="w-100" style="max-width:420px;">
        <div class="card login-card border-0">
            <div class="card-body p-4 pb-5">
                <div class="login-brand text-center mb-3">
                    <div class="mb-2">
                        <img src="../images/logo3.png" style="width: 80%;" alt="">
                        <h2 style="font-family: 'Baloo Chettan 2', cursive;color:  #53351e;">മഹാകാളികായാഗം</h2>
                        <!-- <span class="brand-square d-inline-block" aria-hidden="true"></span> -->
                    </div>
                    <h4 class="card-title mb-1">Admin Console</h4>
                    <p class="small text-muted mb-0">Manage Homam, Poojas and all</p>
                </div>
                <?php if ($err): ?>
                    <div class="alert alert-danger small" role="alert"><?=htmlspecialchars($err)?></div>
                <?php endif; ?>
                <form method="POST" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input name="email" required type="text" class="form-control form-control-lg" placeholder="admin">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input name="password" required type="password" class="form-control form-control-lg" placeholder="••••••">
                    </div>
                   <div class="d-grid">
                        <button type="submit" name="signin" class="btn btn-primary btn-lg">Sign in</button>
                    </div>
                </form>
            </div>
            <!-- <div class="card-footer text-center small text-muted">Demo credentials: <code>admin / admin123</code></div> -->
        </div>
        <p class="text-center text-muted mt-3 small">© Mahakalikayagam</p>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>