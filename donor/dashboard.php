
<?php
session_start();
require_once "../config/database.php";

// Protect this page: only logged-in donors can access it.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "donor") {
    header("Location: ../login.php");
    exit;
}

$donorId = $_SESSION["user_id"];
$name = $_SESSION["name"];

// Get donation statistics
$stmt = $conn->prepare("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'pending') AS pending,
        SUM(status = 'approved') AS approved,
        SUM(status = 'completed') AS completed
    FROM donations
    WHERE donor_id = ?
");

$stmt->bind_param("i", $donorId);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get recent donations
$stmt = $conn->prepare("
    SELECT food_name, quantity, unit, pickup_date, status
    FROM donations
    WHERE donor_id = ?
    ORDER BY created_at DESC
    LIMIT 5
");

$stmt->bind_param("i", $donorId);
$stmt->execute();
$donations = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Donor Dashboard | Ahaar</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f7f4;
    color: #333;
}

header {
    background: #277443;
    color: white;
    padding: 20px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header a {
    color: white;
    text-decoration: none;
    margin-left: 15px;
}

.container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 0 20px;
}

.welcome {
    margin-bottom: 25px;
}

.welcome h1 { color: #277443; }

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 18px;
}

.card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.card h3 {
    color: #666;
    font-size: 15px;
}

.number {
    font-size: 30px;
    font-weight: bold;
    color: #277443;
}

.action {
    display: inline-block;
    background: #277443;
    color: white;
    padding: 12px 18px;
    border-radius: 7px;
    text-decoration: none;
    margin: 20px 0;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th { background: #eaf3eb; }

.status {
    text-transform: capitalize;
    font-weight: bold;
}

footer {
    text-align: center;
    padding: 25px;
    color: #777;
}

@media (max-width: 600px) {
    header { flex-direction: column; gap: 12px; }
    table { font-size: 13px; }
    th, td { padding: 9px; }
}
</style>
</head>

<body>

<header>
    <h2>Ahaar | Donor Panel</h2>
    <nav>
        <span>Hello, <?= htmlspecialchars($name) ?></span>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?= htmlspecialchars($name) ?>!</h1>
        <p>Thank you for helping reduce food waste and feed people in need.</p>
    </div>

    <div class="stats">

        <div class="card">
            <h3>Total Donations</h3>
            <div class="number"><?= $stats["total"] ?? 0 ?></div>
        </div>

        <div class="card">
            <h3>Pending</h3>
            <div class="number"><?= $stats["pending"] ?? 0 ?></div>
        </div>

        <div class="card">
            <h3>Approved</h3>
            <div class="number"><?= $stats["approved"] ?? 0 ?></div>
        </div>

        <div class="card">
            <h3>Completed</h3>
            <div class="number"><?= $stats["completed"] ?? 0 ?></div>
        </div>

    </div>

    <a class="action" href="add-donation.php">+ Add New Donation</a>

    <h2>Recent Donations</h2>

    <table>
        <tr>
            <th>Food</th>
            <th>Quantity</th>
            <th>Pickup Date</th>
            <th>Status</th>
        </tr>

        <?php if ($donations->num_rows > 0): ?>
            <?php while ($row = $donations->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row["food_name"]) ?></td>
                <td><?= htmlspecialchars($row["quantity"] . " " . $row["unit"]) ?></td>
                <td><?= htmlspecialchars($row["pickup_date"]) ?></td>
                <td class="status"><?= htmlspecialchars($row["status"]) ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">You have not made any donations yet.</td>
            </tr>
        <?php endif; ?>

    </table>

</div>

<footer>
    Ahaar Food Donation Management System
</footer>

</body>
</html>
