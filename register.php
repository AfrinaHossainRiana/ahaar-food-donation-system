
<?php
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } elseif (!in_array($role, ["donor", "recipient"], true)) {
        $message = "Please select a valid account type.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "This email is already registered.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, phone, address, password, role)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssssss",
                $name,
                $email,
                $phone,
                $address,
                $hashedPassword,
                $role
            );

            if ($stmt->execute()) {
                $message = "Registration successful! You can now log in.";
            } else {
                $message = "Registration failed. Please try again.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Ahaar</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f7f2;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: white;
            width: 100%;
            max-width: 480px;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        h1 { color: #277443; margin-bottom: 8px; }
        p { color: #666; }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 22px;
            background: #277443;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover { background: #1d5b34; }

        .message {
            background: #edf7ed;
            padding: 12px;
            border-radius: 7px;
            color: #277443;
            margin-top: 15px;
        }

        .back { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Join Ahaar</h1>
    <p>Create an account to donate or request food.</p>

    <?php if ($message): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" required maxlength="100">

        <label>Email Address</label>
        <input type="email" name="email" required maxlength="150">

        <label>Phone Number</label>
        <input type="text" name="phone" maxlength="20">

        <label>Address</label>
        <input type="text" name="address">

        <label>Password</label>
        <input type="password" name="password" required minlength="8">

        <label>Account Type</label>
        <select name="role" required>
            <option value="">Choose account type</option>
            <option value="donor">Donor</option>
            <option value="recipient">Recipient</option>
        </select>

        <button type="submit">Create Account</button>
    </form>

    <div class="back">
        <a href="index.php">Back to Home</a>
    </div>
</div>

</body>
</html>
