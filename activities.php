
<?php
require_once "includes/db.php";

$search = trim($_GET["search"] ?? "");
$searchTerm = "%" . $search . "%";

// Retrieve activity records
$stmt = $conn->prepare(
    "SELECT
        a.ActivityID,
        a.Action,
        p.ProductName,
        u.UserName,
        a.`Timestamp`
     FROM Activity a
     LEFT JOIN Product p ON a.ProductID = p.ProductID
     LEFT JOIN Users u ON a.UserID = u.UserID
     WHERE a.Action LIKE ?
        OR p.ProductName LIKE ?
        OR u.UserName LIKE ?
     ORDER BY a.`Timestamp` DESC"
);

$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$activities = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Activity Logs - School Canteen</title>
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

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-form input {
            flex: 1;
            padding: 11px;
            border: 1px solid #ccd5e0;
            border-radius: 5px;
            font-size: 14px;
        }

        button {
            background: #17365d;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #315783;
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

        .empty {
            text-align: center;
            color: #718096;
            padding: 25px;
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
    <a href="restocks.php">Restocks</a>
    <a href="activities.php" class="active">Activity Logs</a>
    <a href="users.php">Users</a>
</div>

<div class="main">

    <h1>Activity Logs</h1>
    <p>Monitor and review recorded activities in the system.</p>

    <div class="card">

        <h2>Activity History</h2>

        <form method="GET" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Search action, product, or user..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <button type="submit">Search</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Activity ID</th>
                    <th>Action</th>
                    <th>Product</th>
                    <th>User</th>
                    <th>Date & Time</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($activities->num_rows > 0): ?>

                    <?php while ($row = $activities->fetch_assoc()): ?>

                        <tr>
                            <td><?php echo $row["ActivityID"]; ?></td>

                            <td>
                                <?php echo htmlspecialchars($row["Action"]); ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $row["ProductName"] ?? "N/A"
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $row["UserName"] ?? "System / N/A"
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars($row["Timestamp"]);
                                ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="empty">
                            No activity records found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
