<?php
require_once "includes/db.php";
require_once "includes/auth.php";

requireRole(["Administrator", "Staff"]);


// Dashboard statistics
function getCount($conn, $sql) {
    $result = $conn->query($sql);
    if (!$result) return 0;
    $row = $result->fetch_row();
    return $row[0] ?? 0;
}

$totalProducts = getCount($conn,
    "SELECT COUNT(*) FROM Product");

$totalCategories = getCount($conn,
    "SELECT COUNT(*) FROM Category");

$totalStock = getCount($conn,
    "SELECT COALESCE(SUM(Stock),0) FROM Product");

$lowStock = getCount($conn,
    "SELECT COUNT(*) FROM Product WHERE Stock <= 10");

$expiring = getCount($conn,
    "SELECT COUNT(*) FROM Product
     WHERE ExpirationDate BETWEEN CURDATE()
     AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)");

$expired = getCount($conn,
    "SELECT COUNT(*) FROM Product
     WHERE ExpirationDate < CURDATE()");

// Latest products
$recent = $conn->query("
    SELECT p.ProductName, c.CategoryName,
           s.SizeName, p.Price, p.Stock, p.ExpirationDate
    FROM Product p
    LEFT JOIN Category c ON p.CategoryID = c.CategoryID
    LEFT JOIN Size s ON p.SizeID = s.SizeID
    ORDER BY p.ProductID DESC
    LIMIT 6
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Canteen Marketing System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            
<div class="brand-icon">
    <img src="assets/OMSU.png" alt="School Logo">
</div>

            <div>
                <h2>School Canteen</h2>
                <small>Marketing System</small>
            </div>
        </div>

        <p class="menu-label">MAIN MENU</p>

        <nav>
            <a class="active" href="index.php">
                <span>▦</span> Dashboard
            </a>
            <a href="products.php">
                <span>▣</span> Products
            </a>
            <?php if (isAdmin()): ?>
<a href="categories.php">
    <span>▤</span> Categories
</a>

<a href="sizes.php">
    <span>◫</span> Size Management
</a>
<?php endif; ?>
            <a href="restocks.php">
                <span>↻</span> Restock Records
            </a>
            <a href="activities.php">
                <span>◷</span> Activity Logs
            </a>
           

        </nav>

        
<div class="sidebar-bottom">

    <p class="menu-label">SYSTEM</p>

    <?php if (isAdmin()): ?>
        <a href="users.php">
            <span>♙</span> User Management
        </a>
    <?php endif; ?>

    <div class="admin-info">
        <div class="avatar">
            <?= strtoupper(substr($_SESSION["UserName"], 0, 1)) ?>
        </div>

        <div>
            <strong><?= htmlspecialchars($_SESSION["UserName"]) ?></strong>
            <small><?= htmlspecialchars($_SESSION["Role"]) ?></small>
        </div>
    </div>
    <div class="logout">
        <a href="logout.php">Logout</a>
</div>
    

</div>
</aside>


    <main class="main-content">

        <header class="topbar">
            <div>
                <h2>Dashboard Overview</h2>
                <p>Welcome to your canteen management system.</p>
            </div>
            <div class="top-right">
                <span class="status-dot"></span>
                System Online
            </div>
        </header>

        <section class="welcome">
            <div>
               <h1>Good day, <?= htmlspecialchars($_SESSION["UserName"]) ?>!</h1>
                <p>Here's what's happening in your school canteen today.</p>
            </div>
            <div class="welcome-icon">▦</div>
        </section>

        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon blue">▣</div>
                <p>Total Products</p>
                <h2><?= $totalProducts ?></h2>
                <small>Registered products</small>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">▤</div>
                <p>Categories</p>
                <h2><?= $totalCategories ?></h2>
                <small>Product categories</small>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">▥</div>
                <p>Total Stock</p>
                <h2><?= number_format($totalStock) ?></h2>
                <small>Units in inventory</small>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">⚠</div>
                <p>Low Stock Items</p>
                <h2><?= $lowStock ?></h2>
                <small>Products with 10 or fewer units</small>
            </div>

        </section>

        <section class="alert-grid">
            <div class="alert-card warning">
                <div>
                    <small>EXPIRING WITHIN 30 DAYS</small>
                    <h2><?= $expiring ?></h2>
                </div>
                <span>◷</span>
            </div>

            <div class="alert-card danger">
                <div>
                    <small>EXPIRED PRODUCTS</small>
                    <h2><?= $expired ?></h2>
                </div>
                <span>⚠</span>
            </div>
        </section>

        <section class="table-card">
            <div class="table-heading">
                <div>
                    <h3>Recently Added Products</h3>
                    <p>Latest products registered in the inventory.</p>
                </div>
                <a href="products.php" class="view-link">View Products →</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Size</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Expiration Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($recent && $recent->num_rows > 0): ?>
                        <?php while ($row = $recent->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['ProductName']) ?></strong></td>
                            <td><?= htmlspecialchars($row['CategoryName'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['SizeName'] ?? '—') ?></td>
                            <td>₱<?= number_format($row['Price'], 2) ?></td>
                            <td>
                                <span class="stock-badge <?= $row['Stock'] <= 10 ? 'low' : 'good' ?>">
                                    <?= (int)$row['Stock'] ?>
                                </span>
                            </td>
                            <td>
                                <?= $row['ExpirationDate']
                                    ? htmlspecialchars($row['ExpirationDate'])
                                    : '—' ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No products found.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <footer>
            School Canteen Marketing System © 2026
        </footer>

    </main>
</div>

</body>
</html>
