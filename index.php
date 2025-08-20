<?php require_once 'header.php'; ?>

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
                echo '<div class="card text-white mb-4 flip-card" style="background-color: transparent; border: none; height: 200px;">';

                // Card Front
                echo '<div class="flip-card-front position-absolute w-100 h-100" style="background-color: #1e293b; border-radius: .25rem;">';
                echo '<div class="card-body d-flex flex-column justify-content-center align-items-center">';
                echo '<h5 class="card-title">' . htmlspecialchars($row['name']) . '</h5>';
                echo '<p class="card-text font-weight-bold">$' . htmlspecialchars($row['price']) . '</p>';
                echo '<p class="card-text text-muted small">Hover for actions</p>';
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

<?php require_once 'footer.php'; ?>