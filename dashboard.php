<?php
include 'config/config.php';

// Check if user is logged in
requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$error = '';
$success = '';

// Process create account form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_account') {
    $account_type = sanitize($_POST['account_type'] ?? '');
    $initial_balance = floatval($_POST['initial_balance'] ?? 0);

    if (empty($account_type)) {
        $error = "Account type is required.";
    } elseif ($initial_balance < 0) {
        $error = "Initial balance cannot be negative.";
    } else {
        // Generate unique account number
        $account_number = 'ACC' . time() . rand(1000, 9999);

        // Insert account
        $insertQuery = "INSERT INTO accounts (user_id, account_number, account_type, balance) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("issd", $user_id, $account_number, $account_type, $initial_balance);

        if ($stmt->execute()) {
            $account_id = $conn->insert_id;

            // If initial balance > 0, create a transaction record
            if ($initial_balance > 0) {
                $insertTransaction = "INSERT INTO transactions (account_id, type, amount, description, balance_after) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($insertTransaction);
                $description = "Initial Deposit";
                $stmt->bind_param("isdsd", $account_id, $type, $initial_balance, $description, $initial_balance);
                $type = "deposit";
                $stmt->execute();
            }

            $success = "Account created successfully! Account Number: " . $account_number;
        } else {
            $error = "Failed to create account. Please try again.";
        }
    }
}

// Get user's accounts
$accounts = getUserAccounts($user_id, $conn);

// Calculate total balance
$totalBalance = 0;
$accountCount = 0;
$accounts_array = [];

while ($account = $accounts->fetch_assoc()) {
    $accounts_array[] = $account;
    $totalBalance += $account['balance'];
    $accountCount++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bank Management System</title>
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
            <div class="dashboard-header">
                <h1>Welcome, <?php echo $user_name; ?>! 👋</h1>
                <p>Manage your bank accounts and transactions</p>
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

            <!-- Stats Section -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Accounts</div>
                    <div class="stat-value"><?php echo $accountCount; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Balance</div>
                    <div class="stat-value"><?php echo formatCurrency($totalBalance); ?></div>
                </div>
            </div>

            <!-- Create Account Section -->
            <div class="card">
                <h2 class="card-title">Create New Account</h2>
                <form id="createAccountForm" method="POST" action="">
                    <input type="hidden" name="action" value="create_account">

                    <div class="form-group">
                        <label for="accountType">Account Type</label>
                        <select id="accountType" name="account_type" required>
                            <option value="">Select Account Type</option>
                            <option value="Savings">Savings Account</option>
                            <option value="Checking">Checking Account</option>
                            <option value="Student">Student Account</option>
                            <option value="Senior Citizen">Senior Citizen Account</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="initialBalance">Initial Balance (Optional)</label>
                        <input type="number" id="initialBalance" name="initial_balance" min="0" step="0.01" value="0">
                    </div>

                    <button type="submit" class="btn btn-primary">Create Account</button>
                </form>
            </div>

            <!-- Accounts Section -->
            <h2 style="color: white; margin: 2rem 0 1rem 0;">Your Bank Accounts</h2>
            
            <?php if (count($accounts_array) > 0): ?>
                <div class="accounts-grid">
                    <?php foreach ($accounts_array as $account): ?>
                        <div class="account-card">
                            <div class="account-card-header">
                                <div>
                                    <div class="account-number">
                                        Account: <?php echo substr($account['account_number'], -4); ?>
                                    </div>
                                    <span class="account-type"><?php echo $account['account_type']; ?></span>
                                </div>
                            </div>

                            <div class="balance-label">Available Balance</div>
                            <div class="balance-amount">
                                <?php echo formatCurrency($account['balance']); ?>
                            </div>

                            <div class="account-actions">
                                <a href="deposit.php?account_id=<?php echo $account['account_id']; ?>" class="btn btn-success">
                                    Deposit
                                </a>
                                <a href="withdraw.php?account_id=<?php echo $account['account_id']; ?>" class="btn btn-danger">
                                    Withdraw
                                </a>
                                <a href="view_transactions.php?account_id=<?php echo $account['account_id']; ?>" class="btn btn-primary">
                                    History
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    No accounts found. Create your first account above!
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Bank Management System. All rights reserved.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
