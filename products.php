<?php
require_once "includes/auth.php";
require_once "includes/db.php";
requireRole(["Administrator", "Staff"]);


$message = "";
$editProduct = null;


// ADD OR UPDATE PRODUCT
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isAdmin()) {
        http_response_code(403);
        exit("Access Denied: Staff members cannot modify products.");
    }

    $action = $_POST["action"];


    if ($action === "save") {
        $id = $_POST["ProductID"] ?? "";
        $name = trim($_POST["ProductName"]);
        $category = $_POST["CategoryID"];
        $size = $_POST["SizeID"] ?: null;
        $price = $_POST["Price"];
        $stock = $_POST["Stock"];
        $expiry = $_POST["ExpirationDate"] ?: null;

        if ($id) {
            $stmt = $conn->prepare(
                "UPDATE Product SET ProductName=?, CategoryID=?, SizeID=?,
                 Price=?, Stock=?, ExpirationDate=? WHERE ProductID=?"
            );
           $stmt->bind_param("siidsii", $name, $category, $size, $price, $stock, $expiry, $id);
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO Product
                 (ProductName, CategoryID, SizeID, Price, Stock, ExpirationDate)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
           $stmt->bind_param("siidis", $name, $category, $size, $price, $stock, $expiry);
        }

        if ($stmt->execute()) {
            header("Location: products.php?success=1");
            exit;
        } else {
            $message = "Error: " . $stmt->error;
        }
    }

    if ($action === "delete") {
        $id = $_POST["ProductID"];
        $stmt = $conn->prepare("DELETE FROM Product WHERE ProductID=?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header("Location: products.php?deleted=1");
            exit;
        } else {
            $message = "Cannot delete this product because it has related records.";
        }
    }
}

// LOAD PRODUCT FOR EDITING
if (isset($_GET["edit"]) && isAdmin()) {
    $id = (int) $_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM Product WHERE ProductID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editProduct = $stmt->get_result()->fetch_assoc();
}

// GET CATEGORIES AND SIZES
$categories = $conn->query("SELECT * FROM Category ORDER BY CategoryName");
$sizes = $conn->query("SELECT * FROM Size ORDER BY SizeName");

// SEARCH PRODUCTS
$search = trim($_GET["search"] ?? "");
$stmt = $conn->prepare(
    "SELECT p.*, c.CategoryName, s.SizeName
     FROM Product p
     JOIN Category c ON p.CategoryID=c.CategoryID
     LEFT JOIN Size s ON p.SizeID=s.SizeID
     WHERE p.ProductName LIKE ?
     ORDER BY p.ProductID DESC"
);
$keyword = "%$search%";
$stmt->bind_param("s", $keyword);
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product Management | School Canteen</title>
<link rel="stylesheet" href="assets/style.css">

<style>
body { margin:0; font-family:Arial,sans-serif; background:#f3f6fb; color:#26364a; }
.sidebar { position:fixed; width:230px; height:100vh; background:#17365d; padding:25px 18px; box-sizing:border-box; color:white; }
.sidebar h2 { font-size:20px; margin:0 0 30px; }
.sidebar a { display:block; color:#dce6f2; text-decoration:none; padding:13px; border-radius:7px; margin:5px 0; }
.sidebar a:hover, .sidebar a.active { background:#315783; color:white; }
.main { margin-left:230px; padding:30px; }
.header { margin-bottom:25px; }
.header h1 { margin:0 0 8px; color:#17365d; }
.card { background:white; padding:22px; border-radius:10px; margin-bottom:22px; box-shadow:0 2px 10px #0000000d; }
.form-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:15px; }
input,select { width:100%; padding:11px; border:1px solid #ccd5e0; border-radius:6px; box-sizing:border-box; margin-top:7px; }
label { font-size:14px; font-weight:bold; }
button,.btn { background:#17365d; color:white; border:0; padding:11px 17px; border-radius:6px; cursor:pointer; text-decoration:none; display:inline-block; }
.cancel { background:#6b7280; }
.delete { background:#c0392b; }
.edit { background:#2875b9; }
.table-wrap { overflow-x:auto; }
table { width:100%; border-collapse:collapse; min-width:850px; }
th,td { padding:13px; border-bottom:1px solid #e5eaf0; text-align:left; font-size:14px; }
th { background:#edf2f8; color:#17365d; }
.actions { display:flex; gap:7px; align-items:center; }
.actions form { margin:0; }
.message { background:#e4f5e9; padding:12px; border-radius:6px; margin-bottom:15px; }
.search { display:flex; gap:10px; margin-bottom:15px; }
.search input { margin:0; max-width:350px; }
@media(max-width:750px) {
.sidebar { position:static; width:100%; height:auto; }
.main { margin-left:0; padding:15px; }
.form-grid { grid-template-columns:1fr; }
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>School Canteen</h2>
    <a href="index.php">Dashboard</a>
    <a href="products.php" class="active">Products</a>
    <a href="categories.php">Categories</a>
    <a href="sizes.php">Sizes</a>
    <a href="restocks.php">Restocks</a>
    <a href="activities.php">Activities</a>
    <a href="users.php">Users</a>
</div>

<div class="main">

<div class="header">
    <h1>Product Management</h1>
    <p>Manage canteen products, prices, stocks, sizes, and expiration dates.</p>
</div>

<?php if (isset($_GET["success"])): ?>
<div class="message">Product saved successfully!</div>
<?php elseif (isset($_GET["deleted"])): ?>
<div class="message">Product deleted successfully!</div>
<?php endif; ?>

<?php if ($message): ?>
<div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<?php if (isAdmin()): ?>
<div class="card">
<h3><?= $editProduct ? "Edit Product" : "Add New Product" ?></h3>

<form method="POST">
<input type="hidden" name="action" value="save">
<input type="hidden" name="ProductID" value="<?= $editProduct["ProductID"] ?? "" ?>">

<div class="form-grid">

<div>
<label>Product Name</label>
<input type="text" name="ProductName" required value="<?= htmlspecialchars($editProduct["ProductName"] ?? "") ?>">
</div>

<div>
<label>Category</label>
<select name="CategoryID" required>
<option value="">Select Category</option>
<?php while ($c = $categories->fetch_assoc()): ?>
<option value="<?= $c["CategoryID"] ?>"
<?= (($editProduct["CategoryID"] ?? "") == $c["CategoryID"]) ? "selected" : "" ?>>
<?= htmlspecialchars($c["CategoryName"]) ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div>
<label>Size</label>
<select name="SizeID">
<option value="">No Size</option>
<?php while ($s = $sizes->fetch_assoc()): ?>
<option value="<?= $s["SizeID"] ?>"
<?= (($editProduct["SizeID"] ?? "") == $s["SizeID"]) ? "selected" : "" ?>>
<?= htmlspecialchars($s["SizeName"]) ?> (<?= $s["SizeType"] ?>)
</option>
<?php endwhile; ?>
</select>
</div>

<div>
<label>Price (₱)</label>
<input type="number" name="Price" step="0.01" min="0" required value="<?= $editProduct["Price"] ?? "" ?>">
</div>

<div>
<label>Stock Quantity</label>
<input type="number" name="Stock" min="0" required value="<?= $editProduct["Stock"] ?? "0" ?>">
</div>

<div>
<label>Expiration Date</label>
<input type="date" name="ExpirationDate" value="<?= $editProduct["ExpirationDate"] ?? "" ?>">
</div>

</div>
<br>
<button type="submit"><?= $editProduct ? "Update Product" : "Add Product" ?></button>

<?php if ($editProduct): ?>
<a href="products.php" class="btn cancel">Cancel</a>
<?php endif; ?>

</form>
</div>

<?php endif; ?>

<div class="card">
<h3>Product List</h3>

<form method="GET" class="search">
<input type="text" name="search" placeholder="Search product name..." value="<?= htmlspecialchars($search) ?>">
<button type="submit">Search</button>
<a href="products.php" class="btn cancel">Reset</a>
</form>

<div class="table-wrap">
<table>
<thead>
<tr>
<th>ID</th>
<th>Product</th>
<th>Category</th>
<th>Size</th>
<th>Price</th>
<th>Stock</th>
<th>Expiration</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
<?php while ($p = $products->fetch_assoc()): ?>
<tr>
<td><?= $p["ProductID"] ?></td>
<td><?= htmlspecialchars($p["ProductName"]) ?></td>
<td><?= htmlspecialchars($p["CategoryName"]) ?></td>
<td><?= htmlspecialchars($p["SizeName"] ?? "—") ?></td>
<td>₱<?= number_format($p["Price"],2) ?></td>
<td><?= $p["Stock"] ?></td>
<td><?= $p["ExpirationDate"] ?: "—" ?></td>
<td>
<?php if (isAdmin()): ?>
<div class="actions">
<a class="btn edit" href="products.php?edit=<?= $p["ProductID"] ?>">Edit</a>

<form method="POST" onsubmit="return confirm('Are you sure you want to delete this product?')">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="ProductID" value="<?= $p["ProductID"] ?>">
<button class="delete" type="submit">Delete</button>
</form>
</div>
<?php else: ?>
View Only
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>

<?php if ($products->num_rows === 0): ?>
<tr><td colspan="8">No products found.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

</div>
</body>
</html>
