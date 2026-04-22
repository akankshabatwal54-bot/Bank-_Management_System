<?php
include 'config/config.php';

// Check if user is logged in
requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$error = '';
$success = '';

// Check if account_id is provided
if (!isset($_GET['account_id']) || empty($_GET['account_id'])) {
    header("Location: dashboard.php");
    exit();
}

$account_id = intval($_GET['account_id']);

// Verify account belongs to user
$account = getAccountDetails($account_id, $conn);
if (!$account || $account['user_id'] != $user_id) {
    header("Location: dashboard.php");
    exit();
}

// Process withdrawal form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = floatval($_POST['amount'] ?? 0);
    $description = sanitize($_POST['description'] ?? 'Withdrawal');

    if ($amount <= 0) {
        $error = "Please enter a valid withdrawal amount.";
    } elseif ($amount > 1000000) {
        $error = "Withdrawal amount cannot exceed 10,00,000.";
    } elseif ($amount > $account['balance']) {
        $error = "Insufficient balance. Available balance: " . formatCurrency($account['balance']);
    } else {
        // Update account balance
        $new_balance = $account['balance'] - $amount;
        $updateQuery = "UPDATE accounts SET balance = ? WHERE account_id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("di", $new_balance, $account_id);

        if ($stmt->execute()) {
            // Record transaction
            $insertTransaction = "INSERT INTO transactions (account_id, type, amount, description, balance_after) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insertTransaction);
            $type = "withdrawal";
            $stmt->bind_param("isdsd", $account_id, $type, $amount, $description, $new_balance);
            $stmt->execute();

            $success = "Withdrawal successful! New balance: " . formatCurrency($new_balance);
            
            // Update account variable for display
            $account['balance'] = $new_balance;
        } else {
            $error = "Withdrawal failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdraw Money - Bank Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <div class="container">
            <div class="navbar-brand">Bank Management System</div>
            <ul class="navbar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="view_transactions.php">Transactions</a></li>
                <li>Welcome, <?php echo $user_name; ?></li>
                <li><a href="logout.php" class="logout-btn">Logout</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <div class="container">
            <div style="max-width: 600px; margin: 2rem auto;">
                <div class="card">
                    <h2 class="card-title">Withdraw Money</h2>

                    <div style="background: #f9e8e8; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                        <p><strong>Account Number:</strong> <?php echo $account['account_number']; ?></p>
                        <p><strong>Account Type:</strong> <?php echo $account['account_type']; ?></p>
                        <p><strong>Current Balance:</strong> <span style="font-size: 1.3rem; color: #27ae60; font-weight: bold;">
                            <?php echo formatCurrency($account['balance']); ?>
                        </span></p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <?php echo $success; ?>
                        </div>
                    <?php endif; ?>

                    <form id="withdrawForm" method="POST" action="">
                        <div class="form-group">
                            <label for="amount">Withdrawal Amount (₹)</label>
                            <input type="number" id="amount" name="amount" min="0.01" step="0.01" placeholder="Enter amount" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description (Optional)</label>
                            <input type="text" id="description" name="description" placeholder="e.g., ATM Withdrawal" value="">
                        </div>

                        <button type="submit" class="btn btn-danger btn-block">Withdraw Now</button>
                        <a href="dashboard.php" class="btn btn-primary btn-block" style="margin-top: 0.5rem; display: block; text-decoration: none;">
                            Back to Dashboard
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Bank Management System. All rights reserved.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
