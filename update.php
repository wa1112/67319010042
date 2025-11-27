<?php
require_once "config.php";

$productname = $price = $category = "";
$productname_err = $price_err = $category_err = "";

if (isset($_POST["id"]) && !empty($_POST["id"])) {
    $id = $_POST["id"];

    // Validate productname
    $input_productname = trim($_POST["productname"]);
    if (empty($input_productname)) {
        $productname_err = "Please enter a product name.";
    } else {
        $productname = $input_productname;
    }

    // Validate price
    $input_price = trim($_POST["price"]);
    if (empty($input_price)) {
        $price_err = "Please enter the price.";
    } else {
        $price = $input_price;
    }

    // Validate category
    $input_category = trim($_POST["category"]);
    if (empty($input_category)) {
        $category_err = "Please select a category.";
    } else {
        $category = $input_category;
    }

    if (empty($productname_err) && empty($price_err) && empty($category_err)) {
        $sql = "UPDATE products SET productname=?, price=?, category=? WHERE id=?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sssi", $param_productname, $param_price, $param_category, $param_id);

            $param_productname = $productname;
            $param_price = $price;
            $param_category = $category;
            $param_id = $id;

            if (mysqli_stmt_execute($stmt)) {
                header("location: index.php");
                exit();
            } else {
                echo "Something went wrong. Please try again later.";
            }

            mysqli_stmt_close($stmt);
        }
    }

    mysqli_close($link);

} else {
    if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
        $id = trim($_GET["id"]);
        $sql = "SELECT * FROM products WHERE id = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id;

            if (mysqli_stmt_execute($stmt)) {
                $result = mysqli_stmt_get_result($stmt);

                if (mysqli_num_rows($result) == 1) {
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    $productname = $row["productname"];
                    $price = $row["price"];
                    $category = $row["category"];
                } else {
                    header("location: error.php");
                    exit();
                }
            } else {
                echo "Something went wrong. Please try again later.";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_close($link);
    } else {
        header("location: error.php");
        exit();
    }
}
?>

 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Product</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .wrapper { width: 600px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2 class="mt-5">Update Product</h2>
        <p>Please update the product details below.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="productname" class="form-control <?php echo (!empty($productname_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($productname); ?>">
                <span class="invalid-feedback"><?php echo $productname_err; ?></span>
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="text" name="price" class="form-control <?php echo (!empty($price_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($price); ?>">
                <span class="invalid-feedback"><?php echo $price_err; ?></span>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" class="form-control <?php echo (!empty($category_err)) ? 'is-invalid' : ''; ?>">
                    <option value="">-- Select Category --</option>
                    <option value="food" <?php echo ($category == "food") ? "selected" : ""; ?>>Food</option>
                    <option value="drink" <?php echo ($category == "drink") ? "selected" : ""; ?>>Drink</option>
                </select>
                <span class="invalid-feedback"><?php echo $category_err; ?></span>
            </div>

            <input type="hidden" name="id" value="<?php echo $id; ?>"/>
            <input type="submit" class="btn btn-primary" value="Update">
            <a href="index.php" class="btn btn-secondary ml-2">Cancel</a>
        </form>
    </div>
</body>
</html>