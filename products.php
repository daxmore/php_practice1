<?php
require_once "config.php";
require_once "header.php";

// Check if the user is logged in, if not then redirect him to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
?>

<div class="container" style="padding-top: 100px;">
    <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
        <h2 class="text-white">Products</h2>
        <a href="create.php" class="btn btn-success click-spark-button"><i class="fa fa-plus"></i> Add New Product</a>
    </div>

    <?php
    // Attempt select query execution
    $sql = "SELECT * FROM products";
    if ($result = mysqli_query($link, $sql)) {
        if (mysqli_num_rows($result) > 0) {
            echo '<div class="row">';
            while ($row = mysqli_fetch_array($result)) {
                echo '<div class="col-md-4 flip-card-container mb-4">';
                echo '<div class="card text-white flip-card" style="background-color: transparent; border: none; height: 220px;">';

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
            // Free result set
            mysqli_free_result($result);
        } else {
            echo '<div class="alert alert-dark"><em>No products were found.</em></div>';
        }
    } else {
        echo '<div class="alert alert-danger">Oops! Something went wrong. Please try again later.</div>';
    }

    // Close connection
    mysqli_close($link);
    ?>
</div>

<?php require_once 'footer.php'; ?>
