<?php
session_start();
include('C:\xampp\htdocs\shoes_website\db_connection.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// Get user data
$user = null;
if (isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM `signup_db` WHERE `user_id` = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            die("User not found.");
        }
        $user = $result->fetch_assoc();
        $stmt->close();
    } else {
        die("Invalid user ID.");
    }
} else {
    die("No user ID provided.");
}

// Update user
if (isset($_POST['update_user'])) {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

    // Validation checks
    if (!$username || !$email) {
        $error_message = "Username and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format.";
    } else {
        // Check if username or email is already taken by another user
        $stmt = $conn->prepare("SELECT `user_id` FROM `signup_db` WHERE (`username` = ? OR `user_email` = ?) AND `user_id` != ?");
        $stmt->bind_param("ssi", $username, $email, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $error_message = "Username or email already taken.";
        } else {
            if ($password) {
                // If a new password is provided, hash it
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE `signup_db` SET `username` = ?, `user_email` = ?, `user_phone` = ?, `user_address` = ?, `user_password` = ? WHERE `user_id` = ?");
                $stmt->bind_param("sssssi", $username, $email, $phone, $address, $hashed_password, $id);
            } else {
                // If no new password, update other fields only
                $stmt = $conn->prepare("UPDATE `signup_db` SET `username` = ?, `user_email` = ?, `user_phone` = ?, `user_address` = ? WHERE `user_id` = ?");
                $stmt->bind_param("ssssi", $username, $email, $phone, $address, $id);
            }

            if ($stmt->execute()) {
                header("Location: manage_users.php");
                exit;
            } else {
                $error_message = "Failed to update user. Please try again.";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f8f9fa;
        }
        .form-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: 600px;
            margin: 0 auto;
        }
        .form-container h2 {
            font-size: 24px;
            margin-bottom: 20px;
        }
        .form-container label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        .form-container input,
        .form-container textarea {
            width: 100%;
            margin: 8px 0;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .form-container textarea {
            resize: vertical;
            min-height: 80px;
        }
        .form-container button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .form-container button:hover {
            background-color: #218838;
        }
        a.back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #007bff;
            text-decoration: none;
        }
        a.back-link:hover {
            text-decoration: underline;
        }
        .error {
            color: #721c24;
            background-color: #f8d7da;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<a href="manage_users.php" class="back-link">← Back to Manage Users</a>

<div class="form-container">
    <h2>Edit User</h2>
    <?php if (isset($error_message)) { ?>
        <div class="error"><?= htmlspecialchars($error_message) ?></div>
    <?php } ?>
    <form method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['user_email']) ?>" required>

        <label for="phone">Phone (Optional)</label>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user['user_phone'] ?: '') ?>">

        <label for="address">Address (Optional)</label>
        <textarea id="address" name="address"><?= htmlspecialchars($user['user_address'] ?: '') ?></textarea>

        <label for="password">New Password (Optional)</label>
        <input type="password" id="password" name="password" placeholder="Leave blank to keep current password">

        <button type="submit" name="update_user">Update User</button>
    </form>
</div>

</body>
</html>