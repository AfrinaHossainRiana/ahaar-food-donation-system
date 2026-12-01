
<?php
$donations = [
    [
        "food" => "Freshly Cooked Rice & Curry",
        "quantity" => "5 meals",
        "location" => "Dhanmondi, Dhaka",
        "status" => "Available"
    ],
    [
        "food" => "Vegetable Khichuri",
        "quantity" => "10 portions",
        "location" => "Uttara, Dhaka",
        "status" => "Available"
    ],
    [
        "food" => "Fresh Bakery Items",
        "quantity" => "15 items",
        "location" => "Mirpur, Dhaka",
        "status" => "Available"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ahaar | Food Donation Platform</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8faf7;
            color: #26352b;
        }

        header {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #00000010;
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            color: #27834b;
        }

        nav a {
            text-decoration: none;
            color: #333;
            margin-left: 22px;
            font-size: 14px;
        }

        .hero {
            padding: 85px 8%;
            background: #e8f5e9;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 17px;
            color: #526458;
            margin-bottom: 28px;
        }

        .button {
            display: inline-block;
            background: #27834b;
            color: white;
            padding: 13px 25px;
            border-radius: 7px;
            text-decoration: none;
        }

        .section {
            padding: 55px 8%;
        }

        .section h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .donation-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .donation-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000c;
        }

        .donation-card h3 {
            margin-bottom: 15px;
            color: #27834b;
        }

        .donation-card p {
            margin: 10px 0;
            color: #58645b;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            background: #e0f3e5;
            color: #27834b;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-top: 10px;
        }

        footer {
            text-align: center;
            background: #26352b;
            color: white;
            padding: 25px;
        }
    </style>
</head>

<body>

<header>
    <div class="logo">Ahaar.</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="#donations">Available Food</a>
        <a href="donate.php">Donate Food</a>
    </nav>
</header>

<section class="hero">
    <h1>Share Food, Spread Kindness.</h1>

    <p>
        Connecting surplus food with people who need it.
        Together, we can reduce food waste and fight hunger.
    </p>

    <a href="donate.php" class="button">Donate Food</a>
</section>

<section class="section" id="donations">
    <h2>Available Food Donations</h2>

    <div class="donation-container">

        <?php foreach ($donations as $donation): ?>

            <div class="donation-card">

                <h3>
                    <?= htmlspecialchars($donation["food"]) ?>
                </h3>

                <p>
                    Quantity: <?= htmlspecialchars($donation["quantity"]) ?>
                </p>

                <p>
                    Location: <?= htmlspecialchars($donation["location"]) ?>
                </p>

                <span class="status">
                    <?= htmlspecialchars($donation["status"]) ?>
                </span>

            </div>

        <?php endforeach; ?>

    </div>
</section>

<footer>
    <p>© 2026 Ahaar Food Donation System | Sharing Food, Sharing Hope</p>
</footer>

</body>
</html>
