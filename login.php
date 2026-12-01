<?php
session_start();

require_once "includes/db.php";

// Redirect if already logged in
if (isset($_SESSION["UserID"])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["UserName"] ?? "");
    $password = $_POST["Password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT UserID, UserName, PasswordHash, Role
         FROM Users
         WHERE UserName = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["PasswordHash"])) {

        session_regenerate_id(true);

        $_SESSION["UserID"] = $user["UserID"];
        $_SESSION["UserName"] = $user["UserName"];
        $_SESSION["Role"] = $user["Role"];

        header("Location: index.php");
        exit;

    } else {
        $error = "Incorrect username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - School Canteen</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-container {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
         .login-logo {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 18px;
}
.login-logo img {
    width: 100px;
    height: 100px;
    object-fit: contain;
    display: block;
}
        h1 {
            color: #17365d;
            text-align: center;
            margin-bottom: 8px;
            margin-top:-18px;
        }

        .subtitle {
            text-align: center;
            color: #718096;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 15px 0 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd5e0;
            border-radius: 6px;
            font-size: 15px;
        }

        .password-wrapper {
            display: flex;
            gap: 8px;
        }

        .password-wrapper input {
            flex: 1;
            min-width: 0;
        }

        .show-btn {
            background: #e7edf5;
            color: #17365d;
            border: none;
            border-radius: 6px;
            padding: 0 12px;
            cursor: pointer;
        }

        .login-btn {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            background: #17365d;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #315783;
        }

        .error {
            background: #fdecea;
            color: #c0392b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }

        .footer {
            text-align: center;
            color: #718096;
            font-size: 12px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

<div class="login-container">
<div class="login-logo">
    <img src="assets/OMSU.png" alt="OMSU Logo">
</div>
    <h1>School Canteen</h1>
    <p class="subtitle">Marketing System Login</p>

    <?php if ($error): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Username</label>
        <input
            type="text"
            name="UserName"
            placeholder="Enter your username"
            required
            autocomplete="username"
        >

        <label>Password</label>

        <div class="password-wrapper">
            <input
                type="password"
                name="Password"
                id="loginPassword"
                placeholder="Enter your password"
                required
                autocomplete="current-password"
            >

            <button
                type="button"
                class="show-btn"
                onclick="toggleLoginPassword()"
            >Show</button>
        </div>

        <button type="submit" class="login-btn">
            Login
        </button>

    </form>

    <div class="footer">
        School Canteen Marketing System
    </div>

</div>

<script>
function toggleLoginPassword() {
    const field = document.getElementById("loginPassword");
    const button = document.querySelector(".show-btn");

    if (field.type === "password") {
        field.type = "text";
        button.textContent = "Hide";
    } else {
        field.type = "password";
        button.textContent = "Show";
    }
}
</script>

</body>
</html>
