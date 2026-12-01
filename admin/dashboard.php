
<?php
session_start();
require_once "../config/database.php";

// Only administrators can access this page.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        die("Invalid request. Please refresh the page.");
    }

    $donationId = (int) $_POST["donation_id"];
    $action = $_POST["action"];

    if ($donationId > 0 && in_array($action, ["approve", "reject"], true)) {

        try {
            $conn->begin_transaction();

            $stmt = $conn->prepare(
                "SELECT quantity, status FROM donations WHERE id = ? FOR UPDATE"
            );
            $stmt->bind_param("i", $donationId);
            $stmt->execute();
            $donation = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$donation || $donation["status"] !== "pending") {
                throw new Exception("This donation is no longer pending.");
            }

            if ($action === "approve") {

                $stmt = $conn->prepare(
                    "INSERT INTO stock
                    (donation_id, quantity_available, quantity_reserved, quantity_collected)
                    VALUES (?, ?, 0, 0)"
                );

                $stmt->bind_param("id", $donationId, $donation["quantity"]);
                $stmt->execute();
                $stmt->close();

                $newStatus = "approved";

            } else {
                $newStatus = "rejected";
            }

            $stmt = $conn->prepare(
                "UPDATE donations SET status = ? WHERE id = ? AND status = 'pending'"
            );
            $stmt->bind_param("si", $newStatus, $donationId);
            $stmt->execute();
            $stmt->close();

            $conn->commit();

            $message = "Donation successfully " . $newStatus . "!";

        } catch (Throwable $e) {
            $conn->rollback();
            $message = "Action could not be completed: " . $e->getMessage();
        }

    } else {
        $message = "Invalid donation action.";
    }
}

// Dashboard statistics
$usersCount = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()["total"];

$donationsCount = $conn->query("SELECT COUNT(*) AS total FROM donations")->fetch_assoc()["total"];

$pendingCount = $conn->query(
    "SELECT COUNT(*) AS total FROM donations WHERE status = 'pending'"
)->fetch_assoc()["total"];

$requestsCount = $conn->query(
    "SELECT COUNT(*) AS total FROM food_requests"
)->fetch_assoc()["total"];

// Get pending donations
$pendingDonations = $conn->query("
    SELECT donations.*, users.name AS donor_name
    FROM donations
    JOIN users ON donations.donor_id = users.id
    WHERE donations.status = 'pending'
    ORDER BY donations.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Ahaar</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f7f2;
    color: #333;
}

header {
    background: #245c3a;
    color: white;
    padding: 20px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header a {
    color: white;
    text-decoration: none;
}

.container {
    max-width: 1150px;
    margin: 35px auto;
    padding: 0 20px;
}

h1, h2 { color: #277443; }

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 18px;
}

.card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.card p { color: #666; }

.number {
    font-size: 30px;
    font-weight: bold;
    color: #277443;
}

.message {
    padding: 13px;
    background: #eaf7ec;
    color: #277443;
    border-radius: 7px;
    margin: 20px 0;
}

.table-wrapper {
    overflow-x: auto;
    background: white;
    border-radius: 10px;
    margin-top: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th { background: #eaf3eb; }

button {
    padding: 9px 13px;
    border: none;
    border-radius: 6px;
    color: white;
    cursor: pointer;
    margin: 3px;
}

.approve { background: #277443; }
.reject { background: #b42318; }

footer {
    text-align: center;
    padding: 25px;
    color: #777;
}

@media (max-width: 600px) {
    header { flex-direction: column; gap: 12px; }
}
</style>
</head>

<body>

<header>
    <h2>Ahaar | Admin Panel</h2>
    <nav>
        <a href="../index.php">Home</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h1>Admin Dashboard</h1>
    <p>Monitor donations, users and food requests.</p>

    <?php if ($message): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="stats">

        <div class="card">
            <p>Total Users</p>
            <div class="number"><?= $usersCount ?></div>
        </div>

        <div class="card">
            <p>Total Donations</p>
            <div class="number"><?= $donationsCount ?></div>
        </div>

        <div class="card">
            <p>Pending Donations</p>
            <div class="number"><?= $pendingCount ?></div>
        </div>

        <div class="card">
            <p>Food Requests</p>
            <div class="number"><?= $requestsCount ?></div>
        </div>

    </div>

    <h2>Pending Food Donations</h2>

    <div class="table-wrapper">
    <table>

        <tr>
            <th>Donor</th>
            <th>Food</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Pickup Date</th>
            <th>Action</th>
        </tr>

        <?php if ($pendingDonations->num_rows > 0): ?>

            <?php while ($row = $pendingDonations->fetch_assoc()): ?>

            <tr>
                <td><?= htmlspecialchars($row["donor_name"]) ?></td>
                <td><?= htmlspecialchars($row["food_name"]) ?></td>
                <td><?= htmlspecialchars($row["category"]) ?></td>
                <td><?= htmlspecialchars($row["quantity"] . " " . $row["unit"]) ?></td>
                <td><?= htmlspecialchars($row["pickup_date"]) ?></td>

                <td>
                    <form method="POST">
                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                        <input type="hidden" name="donation_id"
                            value="<?= (int) $row["id"] ?>">

                        <button class="approve" name="action"
                            value="approve">Approve</button>

                        <button class="reject" name="action"
                            value="reject"
                            onclick="return confirm('Reject this donation?')">
                            Reject
                        </button>
                    </form>
                </td>
            </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="6">No pending donations at the moment.</td>
            </tr>

        <?php endif; ?>

    </table>
    </div>

</div>

<footer>
    Ahaar Food Donation Management System
</footer>

</body>
</html>
