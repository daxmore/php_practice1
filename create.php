<?php
// Include config file
require_once "config.php";

// Define variables and initialize with empty values
$name = $description = $price = "";
$name_err = $description_err = $price_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate name
    $input_name = trim($_POST["name"]);
    if (empty($input_name)) {
        $name_err = "Please enter a name.";
    } else {
        $name = $input_name;
    }

    // Validate description
    $input_description = trim($_POST["description"]);
    if (empty($input_description)) {
        $description_err = "Please enter a description.";
    } else {
        $description = $input_description;
    }

    // Validate price
    $input_price = trim($_POST["price"]);
    if (empty($input_price)) {
        $price_err = "Please enter the price amount.";
    } elseif (!is_numeric($input_price)) {
        $price_err = "Please enter a valid price.";
    } else {
        $price = $input_price;
    }

    // Check input errors before inserting in database
    if (empty($name_err) && empty($description_err) && empty($price_err)) {
        // Prepare an insert statement
        $sql = "INSERT INTO products (name, description, price) VALUES (?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "ssd", $param_name, $param_description, $param_price);

            // Set parameters
            $param_name = $name;
            $param_description = $description;
            $param_price = $price;

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Records created successfully. Redirect to landing page
                header("location: products.php");
                exit();
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
        }

        // Close statement
        mysqli_stmt_close($stmt);
    }

    // Close connection
    mysqli_close($link);
}

require_once "header.php";

// Check if the user is logged in, if not then redirect him to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
?>

<div class="wrapper" style="background-color: rgba(30, 41, 59, 0.7); backdrop-filter: blur(5px); border-radius: 1rem; padding: 2rem; border: 1px solid rgba(255,255,255,0.1);">
    <h2 class="mt-5">Create Product</h2>
    <p class="text-muted">Please fill this form and submit to add a product to the database.</p>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control bg-dark text-white <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $name; ?>">
            <span class="invalid-feedback"><?php echo $name_err; ?></span>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control bg-dark text-white <?php echo (!empty($description_err)) ? 'is-invalid' : ''; ?>"><?php echo $description; ?></textarea>
            <span class="invalid-feedback"><?php echo $description_err; ?></span>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="text" name="price" class="form-control bg-dark text-white <?php echo (!empty($price_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $price; ?>">
            <span class="invalid-feedback"><?php echo $price_err; ?></span>
        </div>
        <input type="submit" class="btn btn-primary click-spark-button" value="Submit">
        <a href="products.php" class="btn btn-secondary ml-2">Cancel</a>
    </form>
</div>

<?php require_once 'footer.php'; ?>