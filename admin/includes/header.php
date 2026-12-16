<?php  ob_start(); ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Admin CSS -->
      <!-- <link href="css/admin.css" rel="stylesheet"> ***change this to live server and comment the below line of code -->
    <link href="css/admin.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manjari:wght@100;400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Anek+Malayalam:wght@100..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Chettan+2:wght@700&display=swap" rel="stylesheet">

    
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <!-- Mobile Sidebar Toggle Button -->
            <button class="btn btn-dark d-lg-none me-2" type="button" id="sidebarToggle">
                <i class="bi bi-list fs-4"></i>
            </button>

            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <span class="brand-square me-2"></span>
                <strong>Mahakalikayagam | Admin</strong>
            </a>
            <!-- <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav"
                aria-controls="topNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button> -->

            <!-- <div class="collapse navbar-collapse" id="topNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="manageDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">Manage</a>
                        <ul class="dropdown-menu" aria-labelledby="manageDropdown">
                            <li><a class="dropdown-item" href="categories_list.php">Categories</a></li>
                            <li><a class="dropdown-item" href="authors_list.php">Authors</a></li>
                            <li><a class="dropdown-item" href="books_list.php">Books</a></li>
                            <li><a class="dropdown-item" href="users_list.php">Users</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="me-3 text-white small">Signed in as
                        <strong></strong></span>
                    <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
                </div>
            </div> -->
        </div>
    </nav>

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay d-lg-none" id="sidebarOverlay"></div>

    <div class="container-fluid mt-4 sidebar-nav">
        <div class="row">
            <aside class="col-lg-2 sidebar pe-0" id="mobileSidebar">
                <div class="list-group list-group-flush">
                    <a href="dashboard.php" class="list-group-item list-group-item-action"><i
                            class="bi bi-speedometer2 me-2"></i> Dashboard</a>

                    <button
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#categoriesMenu" aria-expanded="false"
                        aria-controls="categoriesMenu">
                        <span><i class="bi bi-qr-code me-2"></i> Bookings</span>
                        <i class="bi bi-chevron-down small"></i>
                    </button>
                    <div class="collapse submenu" id="categoriesMenu">
                        <a href="booking_list.php" class="list-group-item list-group-item-action ps-5"><i
                                class="bi bi-list-ul me-2"></i> List</a>
                        <!-- <a href="offer_create.php" class="list-group-item list-group-item-action ps-5"><i
                                class="bi bi-plus-lg me-2"></i> Create</a> -->
                    </div>

                    <!-- <button
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#authorsMenu" aria-expanded="false"
                        aria-controls="authorsMenu">
                        <span><i class="bi bi-cup-hot me-2"></i> Dishes</span>
                        <i class="bi bi-chevron-down small"></i>
                    </button>
                    <div class="collapse submenu" id="authorsMenu">
                        <a href="dish_list.php" class="list-group-item list-group-item-action ps-5"><i
                                class="bi bi-list-ul me-2"></i> List</a>
                        <a href="dish_create.php" class="list-group-item list-group-item-action ps-5"><i
                                class="bi bi-plus-lg me-2"></i> Create</a>
                                
                    </div> -->
                     <!-- <button
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#banners" aria-expanded="false"
                        aria-controls="banners">
                        <span><i class="bi bi-image me-2"></i> Banners</span>
                        <i class="bi bi-chevron-down small"></i>
                    </button>
                    <div class="collapse submenu" id="banners">
                        <a href="banner_create.php" class="list-group-item list-group-item-action ps-5"><i
                                class="bi bi-plus me-2"></i> Main Banner</a>
                       
                    </div> -->

                    <div class="mt-3 ms-2">
                        <a href="logout.php" class="list-group-item list-group-item-action text-danger"><i
                                class="bi bi-box-arrow-right me-2"></i> Logout</a>
                    </div>
                </div>
            </aside>
            <main class="col-lg-10 ms-sm-auto px-md-4">