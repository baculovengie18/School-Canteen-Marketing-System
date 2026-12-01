<?php
require_once "includes/auth.php";
require_once "includes/db.php";
requireRole(["Administrator"]);

$message = "";
$editSize = null;

// ADD, UPDATE, OR DELETE SIZE
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    if ($action === "save") {

        $id = $_POST["SizeID"] ?? "";
        $name = trim($_POST["SizeName"]);
        $type = $_POST["SizeType"];
        $volume = $_POST["VolumeML"] !== "" ? (int)$_POST["VolumeML"] : null;

        if ($type === "Volume" && (!$volume || $volume < 1)) {
            $message = "Please enter a valid volume in milliliters.";
        } elseif ($type !== "Volume") {
            $volume = null;
        } else {

            if ($id) {
                $stmt = $conn->prepare(
                    "UPDATE Size SET SizeName=?, SizeType=?, VolumeML=?
                     WHERE SizeID=?"
                );
                $stmt->bind_param("ssii", $name, $type, $volume, $id);

            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO Size (SizeName, SizeType, VolumeML)
                     VALUES (?, ?, ?)"
                );
                $stmt->bind_param("ssi", $name, $type, $volume);
            }

            if ($stmt->execute()) {
                header("Location: sizes.php?success=1");
                exit;
            } else {
                $message = "Error: This size may already exist.";
            }
        }
    }

    if ($action === "delete") {

        $id = (int)$_POST["SizeID"];

        $stmt = $conn->prepare(
            "DELETE FROM Size WHERE SizeID=?"
        );
        $stmt->bind_param("i", $id);

       
try {
    if ($stmt->execute()) {
        header("Location: sizes.php?deleted=1");
        exit;
    }
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1451) {
        $message = "Cannot delete this size because it is currently assigned to one or more products.";
    } else {
        $message = "An error occurred while deleting the size.";
    }
}

    }
}

// LOAD SIZE FOR EDITING
if (isset($_GET["edit"])) {

    $id = (int)$_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM Size WHERE SizeID=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editSize = $stmt->get_result()->fetch_assoc();
}

// SEARCH SIZES
$search = trim($_GET["search"] ?? "");

$stmt = $conn->prepare(
    "SELECT * FROM Size
     WHERE SizeName LIKE ?
     ORDER BY SizeID DESC"
);

$keyword = "%$search%";
$stmt->bind_param("s", $keyword);
$stmt->execute();

$sizes = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Size Management | School Canteen</title>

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
    min-width: 650px;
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
    <a href="categories.php">Categories</a>
    <a href="sizes.php" class="active">Sizes</a>
    <a href="restocks.php">Restocks</a>
    <a href="activities.php">Activities</a>
    <a href="users.php">Users</a>

</div>

<div class="main">

    <div class="header">
        <h1>Size Management</h1>
        <p>Manage product volumes, bottle sizes, and apparel sizes.</p>
    </div>

    <?php if (isset($_GET["success"])): ?>
        <div class="message">Size saved successfully!</div>
    <?php elseif (isset($_GET["deleted"])): ?>
        <div class="message">Size deleted successfully!</div>
    <?php endif; ?>

    <?php if ($message): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>


    <!-- SIZE FORM -->

    <div class="card">

        <h3>
            <?= $editSize ? "Edit Size" : "Add New Size" ?>
        </h3>

        <form method="POST">

            <input type="hidden" name="action" value="save">

            <input type="hidden"
                   name="SizeID"
                   value="<?= $editSize["SizeID"] ?? "" ?>">

            <div class="form-grid">

                <div>
                    <label>Size Name</label>

                    <input
                        type="text"
                        name="SizeName"
                        placeholder="Example: 500 mL or Medium"
                        required
                        value="<?= htmlspecialchars($editSize["SizeName"] ?? "") ?>"
                    >
                </div>

                <div>
                    <label>Size Type</label>

                    <select name="SizeType" id="SizeType" required>
                        <option value="">Select Size Type</option>

                        <option value="Volume"
                        <?= (($editSize["SizeType"] ?? "") === "Volume") ? "selected" : "" ?>>
                            Volume
                        </option>

                        <option value="Apparel"
                        <?= (($editSize["SizeType"] ?? "") === "Apparel") ? "selected" : "" ?>>
                            Apparel
                        </option>

                        <option value="Other"
                        <?= (($editSize["SizeType"] ?? "") === "Other") ? "selected" : "" ?>>
                            Other
                        </option>
                    </select>
                </div>

                <div>
                    <label>Volume (mL)</label>

                    <input
                        type="number"
                        name="VolumeML"
                        id="VolumeML"
                        min="1"
                        placeholder="Example: 500"
                        value="<?= htmlspecialchars($editSize["VolumeML"] ?? "") ?>"
                    >

                    <small>Required for Volume sizes only.</small>
                </div>

            </div>

            <br>

            <button type="submit">
                <?= $editSize ? "Update Size" : "Add Size" ?>
            </button>

            <?php if ($editSize): ?>
                <a href="sizes.php" class="btn cancel">Cancel</a>
            <?php endif; ?>

        </form>

    </div>


    <!-- SIZE TABLE -->

    <div class="card">

        <h3>Size List</h3>

        <form method="GET" class="search">

            <input
                type="text"
                name="search"
                placeholder="Search size..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <button type="submit">Search</button>

            <a href="sizes.php" class="btn cancel">Reset</a>

        </form>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Size ID</th>
                        <th>Size Name</th>
                        <th>Size Type</th>
                        <th>Volume (mL)</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($s = $sizes->fetch_assoc()): ?>

                    <tr>
                        <td><?= $s["SizeID"] ?></td>

                        <td><?= htmlspecialchars($s["SizeName"]) ?></td>

                        <td><?= htmlspecialchars($s["SizeType"]) ?></td>

                        <td><?= $s["VolumeML"] !== null ? $s["VolumeML"] . " mL" : "—" ?></td>

                        <td>
                            <div class="actions">

                                <a
                                    class="btn edit"
                                    href="sizes.php?edit=<?= $s["SizeID"] ?>"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this size?')"
                                >

                                    <input type="hidden"
                                           name="action"
                                           value="delete">

                                    <input type="hidden"
                                           name="SizeID"
                                           value="<?= $s["SizeID"] ?>">

                                    <button class="delete" type="submit">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                <?php endwhile; ?>

                <?php if ($sizes->num_rows === 0): ?>
                    <tr>
                        <td colspan="5">No sizes found.</td>
                    </tr>
                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
