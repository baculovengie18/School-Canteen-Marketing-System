
<?php

// Start session if it is not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in
function requireLogin() {

    if (!isset($_SESSION["UserID"])) {
        header("Location: login.php");
        exit;
    }
}

// Check if the user has the required role
function requireRole($allowedRoles) {

    requireLogin();

    if (!in_array($_SESSION["Role"], $allowedRoles, true)) {

        http_response_code(403);

        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Access Denied</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background: #f3f6fb;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: 100vh;
                    margin: 0;
                }

                .message {
                    background: white;
                    padding: 35px;
                    border-radius: 10px;
                    text-align: center;
                    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
                }

                h1 {
                    color: #c0392b;
                }

                a {
                    color: #17365d;
                    text-decoration: none;
                    font-weight: bold;
                }
            </style>
        </head>
        <body>
            <div class='message'>
                <h1>Access Denied</h1>
                <p>You do not have permission to access this page.</p>
                <a href='index.php'>Return to Dashboard</a>
            </div>
        </body>
        </html>";

        exit;
    }
}

// Check if the logged-in user is an administrator
function isAdmin() {
    return isset($_SESSION["Role"])
        && $_SESSION["Role"] === "Administrator";
}
