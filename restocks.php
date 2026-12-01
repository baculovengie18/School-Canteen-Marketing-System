<?php
require_once "includes/auth.php";
require_once "includes/db.php";

requireRole(["Administrator", "Staff"]);

$message = "";
$messageType = "";

if (isset($_GET["success"])) {
    $message = "Restock record added successfully! Product stock has been updated.";
    $messageType = "success";
}

// Save restock record
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save"])) {

    $productID = (int)($_POST["ProductID"] ?? 0);
    $quantity = (int)($_POST["Quantity"] ?? 0);
    $date = $_POST["Date"] ?? "";

    if ($productID <= 0 || $quantity <= 0 || empty($date)) {
        $message = "Please select a product, enter a valid quantity, and choose a date.";
        $messageType = "error";
    } else {
        try {
            $conn->begin_transaction();

            // Insert restock record
            $stmt = $conn->prepare(
                "INSERT INTO Restock (ProductID, Quantity, `Date`)
                 VALUES (?, ?, ?)"
            );
            $stmt->bind_param("iis", $productID, $quantity, $date);
            $stmt->execute();

            // Automatically increase product stock
            $stmt = $conn->prepare(
                "UPDATE Product SET Stock = Stock + ? WHERE ProductID = ?"
            );
            $stmt->bind_param("ii", $quantity, $productID);
            $stmt->execute();
            
            // Record activity

$stmt = $conn->prepare(
    "INSERT INTO Activity (Action, ProductID, UserID)
     VALUES (?, ?, ?)"
);

$action = "Restock recorded";
$userID = (int)$_SESSION["UserID"];

$stmt->bind_param("sii", $action, $productID, $userID);
$stmt->execute();


            if ($stmt->affected_rows === 0) {
                throw new Exception("Selected product was not found.");
            }

            $conn->commit();

            header("Location: restocks.php?success=1");
            exit;

        } catch (Throwable $e) {
            $conn->rollback();
            $message = "Unable to save restock record. Please check your information.";
            $messageType = "error";
        }
    }
}

// Get products for dropdown
$products = $conn->query(
    "SELECT p.ProductID, p.ProductName, p.Stock,
            s.SizeName
     FROM Product p
     LEFT JOIN Size s ON p.SizeID = s.SizeID
     ORDER BY p.ProductName ASC"
);

// Search restock history
$search = trim($_GET["search"] ?? "");
$searchTerm = "%" . $search . "%";

$stmt = $conn->prepare(
    "SELECT r.RestockID, p.ProductName, r.Quantity, r.`Date`
     FROM Restock r
     INNER JOIN Product p ON r.ProductID = p.ProductID
     WHERE p.ProductName LIKE ?
     ORDER BY r.`Date` DESC, r.RestockID DESC"
);
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$restocks = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restock Management - School Canteen</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #26364a;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #17365d;
            position: fixed;
            padding: 25px 15px;
            color: white;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 6px;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #315783;
        }

        .main {
            margin-left: 240px;
            padding: 30px;
        }

        h1 {
            margin-top: 0;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        label {
            display: block;
            font-weight: bold;
            margin: 12px 0 7px;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccd5e0;
            border-radius: 5px;
            font-size: 14px;
        }

        button {
            background: #17365d;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 18px;
        }

        button:hover {
            background: #315783;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .search-form input {
            flex: 1;
        }

        .search-form button {
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e5eaf0;
            text-align: left;
        }

        th {
            background: #17365d;
            color: white;
        }

        .message {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 18px;
        }

        .success {
            background: #e5f6eb;
            color: #207a55;
        }

        .error {
            background: #fdecea;
            color: #c0392b;
        }

        @media (max-width: 750px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .search-form {
                flex-direction: column;
            }

            table {
                font-size: 13px;
            }

            th, td {
                padding: 9px;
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
    <a href="sizes.php">Sizes</a>
    <a href="restocks.php" class="active">Restocks</a>
    <a href="activities.php">Activity Logs</a>
    <a href="users.php">Users</a>
</div>

<div class="main">

    <h1>Restock Management</h1>
    <p>Record new product deliveries and monitor restock history.</p>

    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>Record New Restock</h2>

        <form method="POST">

            <label>Select Product</label>
            <select name="ProductID" required>
                <option value="">-- Choose Product --</option>

                <?php while ($product = $products->fetch_assoc()): ?>
                    <option value="<?php echo $product["ProductID"]; ?>">
                        <?php
                        echo htmlspecialchars($product["ProductName"]);

if (!empty($product["SizeName"])) {
    echo " - " . htmlspecialchars($product["SizeName"]);
}

echo " (Current Stock: " . $product["Stock"] . ")";
                        ?>
                    </option>
                <?php endwhile; ?>

            </select>

            <label>Restock Quantity</label>
            <input type="number" name="Quantity" min="1" required
                   placeholder="Enter quantity delivered">

            <label>Restock Date</label>
            <input type="date" name="Date"
                   value="<?php echo date('Y-m-d'); ?>" required>

            <button type="submit" name="save">Save Restock</button>

        </form>
    </div>

    <div class="card">
        <h2>Restock History</h2>

        <form method="GET" class="search-form">
            <input type="text" name="search"
                   placeholder="Search product name..."
                   value="<?php echo htmlspecialchars($search); ?>">

            <button type="submit">Search</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Restock ID</th>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($restocks->num_rows > 0): ?>

                    <?php while ($row = $restocks->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row["RestockID"]; ?></td>
                            <td><?php echo htmlspecialchars($row["ProductName"]); ?></td>
                            <td><?php echo $row["Quantity"]; ?></td>
                            <td><?php echo htmlspecialchars($row["Date"]); ?></td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center;">
                            No restock records found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
