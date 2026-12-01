<?php
require_once "includes/auth.php";
require_once "includes/db.php";
requireRole(["Administrator"]);

$message = "";
$messageType = "";

// Save or update user
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save"])) {

    $id = (int)($_POST["UserID"] ?? 0);
    $username = trim($_POST["UserName"] ?? "");
    $password = $_POST["Password"] ?? "";
    $role = $_POST["Role"] ?? "";

    if ($username === "" || !in_array($role, ["Administrator", "Staff"], true)) {
        $message = "Please enter a username and select a valid role.";
        $messageType = "error";

    } elseif ($id === 0 && $password === "") {
        $message = "Please enter a password for the new user.";
        $messageType = "error";

    } else {
        try {
            if ($id > 0) {

                if ($password !== "") {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                    $stmt = $conn->prepare(
                        "UPDATE Users
                         SET UserName = ?, PasswordHash = ?, Role = ?
                         WHERE UserID = ?"
                    );
                    $stmt->bind_param(
                        "sssi",
                        $username,
                        $passwordHash,
                        $role,
                        $id
                    );

                } else {
                    $stmt = $conn->prepare(
                        "UPDATE Users
                         SET UserName = ?, Role = ?
                         WHERE UserID = ?"
                    );
                    $stmt->bind_param("ssi", $username, $role, $id);
                }

                $stmt->execute();
                $message = "User updated successfully!";

            } else {

                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare(
                    "INSERT INTO Users (UserName, PasswordHash, Role)
                     VALUES (?, ?, ?)"
                );

                $stmt->bind_param(
                    "sss",
                    $username,
                    $passwordHash,
                    $role
                );

                $stmt->execute();
                $message = "New user added successfully!";
            }

            $messageType = "success";

        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $message = "This username already exists. Please choose another.";
            } else {
                $message = "Unable to save user. Please check your information.";
            }

            $messageType = "error";
        }
    }
}

// Delete user
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {

    $id = (int)($_POST["UserID"] ?? 0);

    try {
        $stmt = $conn->prepare("DELETE FROM Users WHERE UserID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $message = "User deleted successfully.";
        $messageType = "success";

    } catch (mysqli_sql_exception $e) {
        $message = "Unable to delete this user.";
        $messageType = "error";
    }
}

// Load user for editing
$editUser = null;

if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT UserID, UserName, Role
         FROM Users
         WHERE UserID = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editUser = $stmt->get_result()->fetch_assoc();
}

// Search users
$search = trim($_GET["search"] ?? "");
$searchTerm = "%" . $search . "%";

$stmt = $conn->prepare(
    "SELECT UserID, UserName, Role
     FROM Users
     WHERE UserName LIKE ? OR Role LIKE ?
     ORDER BY UserID DESC"
);

$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$users = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Management - School Canteen</title>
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
            padding: 11px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #315783;
        }

        .cancel {
            display: inline-block;
            margin-left: 8px;
            color: #17365d;
            text-decoration: none;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        .search-form input {
            flex: 1;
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

        .edit-btn {
            display: inline-block;
            background: #2875b9;
            color: white;
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 5px;
        }

        .delete-btn {
            background: #c0392b;
            padding: 7px 12px;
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

        .role {
            font-weight: bold;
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
    <a href="activities.php">Activity Logs</a>
    <a href="users.php" class="active">Users</a>
</div>

<div class="main">

    <h1>User Management</h1>
    <p>Manage system users and their assigned roles.</p>

    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="card">

        <h2><?php echo $editUser ? "Edit User" : "Add New User"; ?></h2>

        <form method="POST">

            <input
                type="hidden"
                name="UserID"
                value="<?php echo htmlspecialchars($editUser["UserID"] ?? ""); ?>"
            >

            <label>Username</label>
            <input
                type="text"
                name="UserName"
                maxlength="100"
                required
                placeholder="Enter username"
                value="<?php echo htmlspecialchars($editUser["UserName"] ?? ""); ?>"
            >

            <label>
                Password
                <?php if ($editUser): ?>
                    (Leave blank to keep current password)
                <?php endif; ?>
            </label>

            <div style="display:flex; gap:8px; align-items:center;">
    <input
        type="password"
        name="Password"
        id="passwordField"
        <?php echo $editUser ? "" : "required"; ?>
        placeholder="<?php echo $editUser ? "Enter new password if changing" : "Enter password"; ?>"
    >

    <button
        type="button"
        onclick="togglePassword()"
        id="togglePasswordBtn"
        style="margin:0; white-space:nowrap;"
    >
        Show
    </button>
</div>
            <label>Role</label>
            <select name="Role" required>
                <option value="">-- Select Role --</option>

                <option value="Administrator"
                    <?php echo (($editUser["Role"] ?? "") === "Administrator") ? "selected" : ""; ?>>
                    Administrator
                </option>

                <option value="Staff"
                    <?php echo (($editUser["Role"] ?? "") === "Staff") ? "selected" : ""; ?>>
                    Staff
                </option>
            </select>

            <button type="submit" name="save">
                <?php echo $editUser ? "Update User" : "Save User"; ?>
            </button>

            <?php if ($editUser): ?>
                <a href="users.php" class="cancel">Cancel</a>
            <?php endif; ?>

        </form>

    </div>

    <div class="card">

        <h2>Registered Users</h2>

        <form method="GET" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Search username or role..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <button type="submit">Search</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($users->num_rows > 0): ?>

                    <?php while ($row = $users->fetch_assoc()): ?>

                        <tr>
                            <td><?php echo $row["UserID"]; ?></td>

                            <td>
                                <?php echo htmlspecialchars($row["UserName"]); ?>
                            </td>

                            <td class="role">
                                <?php echo htmlspecialchars($row["Role"]); ?>
                            </td>

                            <td>
                                <a
                                    class="edit-btn"
                                    href="users.php?edit=<?php echo $row["UserID"]; ?>"
                                >Edit</a>

                                <form method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Are you sure you want to delete this user?');">

                                    <input
                                        type="hidden"
                                        name="UserID"
                                        value="<?php echo $row["UserID"]; ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="delete"
                                        class="delete-btn"
                                    >Delete</button>

                                </form>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" style="text-align:center;">
                            No users found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>
<script>
function togglePassword() {
    const password = document.getElementById("passwordField");
    const button = document.getElementById("togglePasswordBtn");

    if (password.type === "password") {
        password.type = "text";
        button.textContent = "Hide";
    } else {
        password.type = "password";
        button.textContent = "Show";
    }
}
</script>
</body>
</html>
