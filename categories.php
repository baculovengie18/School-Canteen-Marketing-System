
<?php
require_once "includes/auth.php";
require_once "includes/db.php";

requireRole(["Administrator"]);


$message = "";
$editCategory = null;

// ADD, UPDATE, OR DELETE CATEGORY
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    // ADD OR UPDATE
    if ($action === "save") {

        $id = $_POST["CategoryID"] ?? "";
        $name = trim($_POST["CategoryName"]);
        $priority = $_POST["Priority"];

        if ($id) {
            $stmt = $conn->prepare(
                "UPDATE Category
                 SET CategoryName=?, Priority=?
                 WHERE CategoryID=?"
            );

            $stmt->bind_param("ssi", $name, $priority, $id);

        } else {
            $stmt = $conn->prepare(
                "INSERT INTO Category (CategoryName, Priority)
                 VALUES (?, ?)"
            );

            $stmt->bind_param("ss", $name, $priority);
        }

        if ($stmt->execute()) {
            header("Location: categories.php?success=1");
            exit;
        } else {
            $message = "Error: Category name may already exist.";
        }
    }

    // DELETE CATEGORY
    if ($action === "delete") {

        $id = (int) $_POST["CategoryID"];

        $stmt = $conn->prepare(
            "DELETE FROM Category WHERE CategoryID=?"
        );

        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header("Location: categories.php?deleted=1");
            exit;
        } else {
            $message = "Cannot delete this category because it is being used by existing products.";
        }
    }
}

// LOAD CATEGORY FOR EDITING
if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM Category WHERE CategoryID=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editCategory = $stmt->get_result()->fetch_assoc();
}

// SEARCH CATEGORIES
$search = trim($_GET["search"] ?? "");

$stmt = $conn->prepare(
    "SELECT * FROM Category
     WHERE CategoryName LIKE ?
     ORDER BY CategoryID DESC"
);

$keyword = "%$search%";
$stmt->bind_param("s", $keyword);
$stmt->execute();

$categories = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Category Management | School Canteen</title>

<link rel="stylesheet" href="assets/style.css">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f6fb;
    color: #26364a;
}

.sidebar {
    position: fixed;
    width: 230px;
    height: 100vh;
    background: #17365d;
    padding: 25px 18px;
    box-sizing: border-box;
    color: white;
}

.sidebar h2 {
    font-size: 20px;
    margin: 0 0 30px;
}

.sidebar a {
    display: block;
    color: #dce6f2;
    text-decoration: none;
    padding: 13px;
    border-radius: 7px;
    margin: 5px 0;
}

.sidebar a:hover,
.sidebar a.active {
    background: #315783;
    color: white;
}

.main {
    margin-left: 230px;
    padding: 30px;
}

.header {
    margin-bottom: 25px;
}

.header h1 {
    margin: 0 0 8px;
    color: #17365d;
}

.card {
    background: white;
    padding: 22px;
    border-radius: 10px;
    margin-bottom: 22px;
    box-shadow: 0 2px 10px #0000000d;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

input, select {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccd5e0;
    border-radius: 6px;
    box-sizing: border-box;
    margin-top: 7px;
}

label {
    font-size: 14px;
    font-weight: bold;
}

button, .btn {
    background: #17365d;
    color: white;
    border: 0;
    padding: 11px 17px;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.cancel {
    background: #6b7280;
}

.delete {
    background: #c0392b;
}

.edit {
    background: #2875b9;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #e5eaf0;
    text-align: left;
    font-size: 14px;
}

th {
    background: #edf2f8;
    color: #17365d;
}

.actions {
    display: flex;
    gap: 7px;
    align-items: center;
}

.actions form {
    margin: 0;
}

.message {
    background: #e4f5e9;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 15px;
}

.search {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.search input {
    margin: 0;
    max-width: 350px;
}

.priority {
    font-weight: bold;
}

@media(max-width:750px) {
    .sidebar {
        position: static;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 15px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }
}
</style>

</head>

<body>

<div class="sidebar">

    <h2>School Canteen</h2>

    <a href="index.php">Dashboard</a>
    <a href="products.php">Products</a>
    <a href="categories.php" class="active">Categories</a>
    <a href="sizes.php">Sizes</a>
    <a href="restocks.php">Restocks</a>
    <a href="activities.php">Activities</a>
    <a href="users.php">Users</a>

</div>

<div class="main">

    <div class="header">
        <h1>Category Management</h1>
        <p>Organize canteen products into categories and manage their priority levels.</p>
    </div>

    <?php if (isset($_GET["success"])): ?>
        <div class="message">
            Category saved successfully!
        </div>
    <?php elseif (isset($_GET["deleted"])): ?>
        <div class="message">
            Category deleted successfully!
        </div>
    <?php endif; ?>

    <?php if ($message): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>


    <!-- CATEGORY FORM -->

    <div class="card">

        <h3>
            <?= $editCategory ? "Edit Category" : "Add New Category" ?>
        </h3>

        <form method="POST">

            <input type="hidden" name="action" value="save">

            <input type="hidden"
                   name="CategoryID"
                   value="<?= $editCategory["CategoryID"] ?? "" ?>">

            <div class="form-grid">

                <div>
                    <label>Category Name</label>

                    <input
                        type="text"
                        name="CategoryName"
                        placeholder="Enter category name"
                        required
                        value="<?= htmlspecialchars($editCategory["CategoryName"] ?? "") ?>"
                    >
                </div>

                <div>
                    <label>Priority Level</label>

                    <select name="Priority" required>

                        <option value="">Select Priority</option>

                        <option value="High"
                        <?= (($editCategory["Priority"] ?? "") === "High") ? "selected" : "" ?>>
                            High
                        </option>

                        <option value="Medium"
                        <?= (($editCategory["Priority"] ?? "") === "Medium") ? "selected" : "" ?>>
                            Medium
                        </option>

                        <option value="Low"
                        <?= (($editCategory["Priority"] ?? "") === "Low") ? "selected" : "" ?>>
                            Low
                        </option>

                    </select>
                </div>

            </div>

            <br>

            <button type="submit">
                <?= $editCategory ? "Update Category" : "Add Category" ?>
            </button>

            <?php if ($editCategory): ?>
                <a href="categories.php" class="btn cancel">
                    Cancel
                </a>
            <?php endif; ?>

        </form>

    </div>


    <!-- CATEGORY TABLE -->

    <div class="card">

        <h3>Category List</h3>

        <form method="GET" class="search">

            <input
                type="text"
                name="search"
                placeholder="Search category..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <button type="submit">Search</button>

            <a href="categories.php" class="btn cancel">
                Reset
            </a>

        </form>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Category ID</th>
                        <th>Category Name</th>
                        <th>Priority</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($c = $categories->fetch_assoc()): ?>

                    <tr>

                        <td><?= $c["CategoryID"] ?></td>

                        <td>
                            <?= htmlspecialchars($c["CategoryName"]) ?>
                        </td>

                        <td class="priority">
                            <?= htmlspecialchars($c["Priority"]) ?>
                        </td>

                        <td>

                            <div class="actions">

                                <a
                                    class="btn edit"
                                    href="categories.php?edit=<?= $c["CategoryID"] ?>"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this category?')"
                                >

                                    <input type="hidden"
                                           name="action"
                                           value="delete">

                                    <input type="hidden"
                                           name="CategoryID"
                                           value="<?= $c["CategoryID"] ?>">

                                    <button class="delete" type="submit">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endwhile; ?>

                <?php if ($categories->num_rows === 0): ?>

                    <tr>
                        <td colspan="4">No categories found.</td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
