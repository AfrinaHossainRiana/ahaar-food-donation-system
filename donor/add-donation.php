
<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "donor") {
    header("Location: ../login.php");
    exit;
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $foodName = trim($_POST["food_name"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);
    $quantity = (float) $_POST["quantity"];
    $unit = trim($_POST["unit"]);
    $preparedAt = !empty($_POST["prepared_at"])
        ? str_replace("T", " ", $_POST["prepared_at"]) . ":00"
        : null;
    $expiryAt = str_replace("T", " ", $_POST["expiry_at"]) . ":00";
    $pickupDate = $_POST["pickup_date"];
    $pickupStart = $_POST["pickup_start"];
    $pickupEnd = $_POST["pickup_end"];
    $address = trim($_POST["address"]);

    if (
        $foodName === "" || $category === "" ||
        $quantity <= 0 || $unit === "" ||
        $expiryAt === "" || $pickupDate === "" ||
        $pickupStart === "" || $pickupEnd === "" ||
        $address === ""
    ) {
        $error = "Please complete all required fields correctly.";
    } elseif ($pickupStart >= $pickupEnd) {
        $error = "Pickup end time must be later than start time.";
    } else {
        $donorId = $_SESSION["user_id"];

        $stmt = $conn->prepare("
            INSERT INTO donations
            (donor_id, food_name, category, description, quantity,
             unit, prepared_at, expiry_at, pickup_date,
             pickup_start, pickup_end, address)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "isssdsssssss",
            $donorId,
            $foodName,
            $category,
            $description,
            $quantity,
            $unit,
            $preparedAt,
            $expiryAt,
            $pickupDate,
            $pickupStart,
            $pickupEnd,
            $address
        );

        if ($stmt->execute()) {
            $message = "Your food donation has been submitted successfully!";
        } else {
            $error = "Could not submit your donation. Please try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Food Donation | Ahaar</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f7f2;
    color: #333;
}

.container {
    max-width: 750px;
    margin: 35px auto;
    padding: 30px;
    background: white;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
}

h1 { color: #277443; }

label {
    display: block;
    margin: 16px 0 7px;
    font-weight: bold;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
    font-size: 15px;
}

textarea {
    min-height: 90px;
    resize: vertical;
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 22px;
    background: #277443;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 16px;
    cursor: pointer;
}

button:hover { background: #1d5b34; }

.message {
    background: #eaf7ec;
    color: #277443;
    padding: 12px;
    border-radius: 7px;
}

.error {
    background: #fff0f0;
    color: #b42318;
    padding: 12px;
    border-radius: 7px;
}

.back {
    display: inline-block;
    margin-top: 20px;
    color: #277443;
}
</style>
</head>

<body>

<div class="container">

<h1>Add a Food Donation</h1>
<p>Share surplus food with people who need it.</p>

<?php if ($message): ?>
    <p class="message"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">

<label>Food Name *</label>
<input type="text" name="food_name" maxlength="150" required>

<label>Food Category *</label>
<select name="category" required>
    <option value="">Select category</option>
    <option value="Cooked Meals">Cooked Meals</option>
    <option value="Rice and Grains">Rice and Grains</option>
    <option value="Bakery">Bakery</option>
    <option value="Fruits and Vegetables">Fruits and Vegetables</option>
    <option value="Packaged Food">Packaged Food</option>
    <option value="Other">Other</option>
</select>

<label>Description</label>
<textarea name="description" placeholder="Describe the food and its condition..."></textarea>

<label>Quantity *</label>
<input type="number" name="quantity" min="0.01" step="0.01" required>

<label>Unit *</label>
<select name="unit" required>
    <option value="">Select unit</option>
    <option value="kg">Kilograms</option>
    <option value="packets">Packets</option>
    <option value="servings">Servings</option>
    <option value="boxes">Boxes</option>
    <option value="pieces">Pieces</option>
</select>

<label>Preparation Date and Time</label>
<input type="datetime-local" name="prepared_at">

<label>Expiry Date and Time *</label>
<input type="datetime-local" name="expiry_at" required>

<label>Pickup Date *</label>
<input type="date" name="pickup_date" required>

<label>Pickup Start Time *</label>
<input type="time" name="pickup_start" required>

<label>Pickup End Time *</label>
<input type="time" name="pickup_end" required>

<label>Pickup Address *</label>
<textarea name="address" required placeholder="Enter the complete pickup address"></textarea>

<button type="submit">Submit Donation</button>

</form>

<a class="back" href="dashboard.php">← Back to Dashboard</a>

</div>

</body>
</html>
