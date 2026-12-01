
<?php
session_start();
require_once "../config/database.php";

// Only logged-in recipients can access this page.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "recipient") {
    header("Location: ../login.php");
    exit;
}

$name = $_SESSION["name"];

$sql = "
    SELECT
        d.id,
        d.food_name,
        d.category,
        d.description,
        d.quantity,
        d.unit,
        d.expiry_at,
        d.pickup_date,
        d.pickup_start,
        d.pickup_end,
        d.address,
        s.quantity_available
    FROM donations d
    INNER JOIN stock s ON d.id = s.donation_id
    WHERE d.status = 'approved'
    AND s.quantity_available > 0
    ORDER BY d.created_at DESC
";

$foods = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Recipient Dashboard | Ahaar</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f7f2;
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
}

.container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 0 20px;
}

h1, h2 { color: #277443; }

.intro {
    margin-bottom: 30px;
}

.food-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
    gap: 22px;
}

.food-card {
    background: white;
    border-radius: 12px;
    padding: 22px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}

.food-card h2 {
    margin-top: 0;
    font-size: 22px;
}

.category {
    display: inline-block;
    background: #eaf3eb;
    color: #277443;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 13px;
}

.detail {
    margin: 12px 0;
    line-height: 1.5;
}

.quantity {
    font-size: 20px;
    font-weight: bold;
    color: #277443;
}

.empty {
    background: white;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
}

footer {
    text-align: center;
    padding: 25px;
    color: #777;
}

@media (max-width: 600px) {
    header {
        flex-direction: column;
        gap: 12px;
    }
}
</style>
</head>

<body>

<header>
    <h2>Ahaar | Recipient Panel</h2>
    <nav>
        <a href="../index.php">Home</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <div class="intro">
        <h1>Welcome, <?= htmlspecialchars($name) ?>!</h1>
        <p>Explore available food donations and find food you need.</p>
    </div>

    <h2>Available Food Donations</h2>

    <div class="food-grid">

        <?php if ($foods->num_rows > 0): ?>

            <?php while ($food = $foods->fetch_assoc()): ?>

                <div class="food-card">

                    <h2><?= htmlspecialchars($food["food_name"]) ?></h2>

                    <span class="category">
                        <?= htmlspecialchars($food["category"]) ?>
                    </span>

                    <p class="detail">
                        <?= htmlspecialchars($food["description"] ?? "") ?>
                    </p>

                    <p class="quantity">
                        Available:
                        <?= htmlspecialchars($food["quantity_available"] . " " . $food["unit"]) ?>
                    </p>

                    <p class="detail">
                        <strong>Expiry:</strong>
                        <?= htmlspecialchars($food["expiry_at"]) ?>
                    </p>

                    <p class="detail">
                        <strong>Pickup Date:</strong>
                        <?= htmlspecialchars($food["pickup_date"]) ?>
                    </p>

                    <p class="detail">
                        <strong>Pickup Time:</strong>
                        <?= htmlspecialchars($food["pickup_start"] . " - " . $food["pickup_end"]) ?>
                    </p>

                    <p class="detail">
                        <strong>Pickup Address:</strong>
                        <?= htmlspecialchars($food["address"]) ?>
                    </p>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty">
                <h3>No food donations available right now.</h3>
                <p>Please check again later.</p>
            </div>

        <?php endif; ?>

    </div>

</div>

<footer>
    Ahaar Food Donation Management System
</footer>

</body>
</html>
