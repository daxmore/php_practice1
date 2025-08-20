<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Our Application</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            background-color: #0f172a;
            color: #fff;
            overflow-x: hidden;
        }
        .nav-container {
            position: relative;
            filter: url('#gooey-nav-filter');
        }
        .gooey-blob {
            position: absolute;
            background-color: #4f46e5;
            border-radius: 9999px;
            z-index: -1;
            top: 0;
            left: 0;
        }
        .nav-item.nav-link {
            position: relative;
            z-index: 1;
            transition: color 0.3s;
        }
        .jumbotron {
            background-color: transparent;
        }
    </style>
</head>
<body class="text-white">

    <svg class="position-absolute" style="width:0; height:0;">
        <defs>
            <filter id="gooey-nav-filter">
                <feGaussianBlur in="SourceGraphic" stdDeviation="8" result="blur" />
                <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 18 -7" result="goo" />
                <feBlend in="SourceGraphic" in2="goo" />
            </filter>
        </defs>
    </svg>

    <nav class="fixed-top navbar navbar-expand justify-content-center py-2" style="background-color: rgba(15, 23, 42, 0.5); backdrop-filter: blur(10px);">
        <div class="nav-container d-flex position-relative">
            <div class="gooey-blob"></div>
            <a href="index.php" class="nav-item nav-link mx-2 px-3 py-2 click-spark-button">Home</a>
            <?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                <a href="logout.php" class="nav-item nav-link mx-2 px-3 py-2 click-spark-button">Logout</a>
                <a href="read.php" class="nav-item nav-link mx-2 px-3 py-2 click-spark-button">Dashboard</a>
            <?php else: ?>
                <a href="register.php" class="nav-item nav-link mx-2 px-3 py-2 click-spark-button">Register</a>
                <a href="login.php" class="nav-item nav-link mx-2 px-3 py-2 click-spark-button">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container-fluid p-0">
        <canvas id="threading-background" class="position-absolute" style="top:0; left:0; width:100%; height:100%; z-index: -1;"></canvas>

        <div class="jumbotron text-center d-flex flex-column align-items-center justify-content-center" style="height: 100vh; margin-bottom: 0;">
            <h1 id="pressure-text" class="display-2 font-weight-bold" style="user-select: none;">
                <span>S</span><span>t</span><span>u</span><span>n</span><span>n</span><span>i</span><span>n</span><span>g</span>
            </h1>
            <p class="lead" style="color: #94a3b8;">
                <?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                    Welcome back, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>!
                <?php else: ?>
                    Experience a new dimension of web interaction with our cutting-edge design.
                <?php endif; ?>
            </p>
            <a href="<?php echo (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) ? 'read.php' : 'register.php'; ?>" class="btn btn-primary btn-lg mt-3 click-spark-button">
                <?php echo (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) ? 'Go to Dashboard' : 'Get Started'; ?>
            </a>
        </div>

        <?php
        if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
            require_once "config.php";
            $sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 3";
            if ($result = mysqli_query($link, $sql)) {
                if (mysqli_num_rows($result) > 0) {
                    echo '<div class="container my-5">';
                    echo '<h2 class="text-center mb-4">Recent Products</h2>';
                    echo '<div class="row">';
                    while ($row = mysqli_fetch_array($result)) {
                        echo '<div class="col-md-4 flip-card-container">';
                        echo '<div class="card text-white mb-4 flip-card" style="background-color: transparent; border: none;">';

                        // Card Front
                        echo '<div class="flip-card-front position-absolute w-100 h-100" style="background-color: #1e293b; border-radius: .25rem;">';
                        echo '<div class="card-body d-flex flex-column justify-content-center align-items-center">';
                        echo '<h5 class="card-title">' . htmlspecialchars($row['name']) . '</h5>';
                        echo '<p class="card-text font-weight-bold">$' . htmlspecialchars($row['price']) . '</p>';
                        echo '<p class="card-text text-muted">Hover for actions</p>';
                        echo '</div>';
                        echo '</div>';

                        // Card Back
                        echo '<div class="flip-card-back position-absolute w-100 h-100 d-flex flex-column justify-content-center align-items-center" style="background-color: #334155; border-radius: .25rem;">';
                        echo '<h6>' . htmlspecialchars($row['name']) . '</h6>';
                        echo '<div class="dock d-flex justify-content-center align-items-center mt-3" style="height: 4rem;">';
                        echo '<a href="read.php?id=' . $row['id'] . '" class="dock-item btn btn-sm btn-light rounded-circle mx-1" style="width: 38px; height: 38px; line-height: 28px;" title="View"><i class="fa fa-eye"></i></a>';
                        echo '<a href="update.php?id=' . $row['id'] . '" class="dock-item btn btn-sm btn-light rounded-circle mx-1" style="width: 38px; height: 38px; line-height: 28px;" title="Update"><i class="fa fa-pencil"></i></a>';
                        echo '<a href="delete.php?id=' . $row['id'] . '" class="dock-item btn btn-sm btn-light rounded-circle mx-1" style="width: 38px; height: 38px; line-height: 28px;" title="Delete"><i class="fa fa-trash"></i></a>';
                        echo '</div>';
                        echo '</div>';

                        echo '</div>';
                        echo '</div>';
                    }
                    echo '</div>';
                    echo '</div>';
                    mysqli_free_result($result);
                }
            }
            mysqli_close($link);
        }
        ?>
    </main>

    <div id="dock-container" class="fixed-bottom d-flex justify-content-center mb-4">
        <div class="dock d-flex align-items-end" style="height: 5rem;">
        </div>
    </div>

    <div id="ribbons-follower" class="position-fixed" style="top:0; left:0; width:100%; height:100%; pointer-events:none; z-index: 9999;"></div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>