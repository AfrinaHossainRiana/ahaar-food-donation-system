
<?php
require_once "config/database.php";

$name = readline("Enter admin name: ");
$email = readline("Enter admin email: ");
$password = readline("Create admin password: ");

if (strlen($password) < 8 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Invalid email or password must be at least 8 characters.\n");
}

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    exit("This email is already registered.\n");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$role = "admin";

$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password, role)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param("ssss", $name, $email, $hashedPassword, $role);

if ($stmt->execute()) {
    echo "Admin account created successfully!\n";
} else {
    echo "Could not create admin account.\n";
}

$stmt->close();
$check->close();
$conn->close();
?>
