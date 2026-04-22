<?php
include 'config/config.php';

// Check if user is logged in
requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Get user's accounts
$accounts = getUserAccounts($user_id, $conn);
$accounts_array = [];

while ($account = $accounts->fetch_assoc()) {
    $accounts_array[] = $account;
}

// If account_id is specified, filter transactions for that account
$selected_account_id = null;
$selected_account = null;
$transactions = null;

if (isset($_GET['account_id']) && !empty($_GET['account_id'])) {
    $selected_account_id = intval($_GET['account_id']);
    
    // Verify account belongs to user
    $account = getAccountDetails($selected_account_id, $conn);
    if ($account && $account['user_id'] == $user_id) {
        $selected_account = $account;
        $transactions = getTransactionHistory($selected_account_id, $conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - Bank Management System</title>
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
            <div class="card">
                <h2 class="card-title">Transaction History</h2>

                <?php if (count($accounts_array) > 0): ?>
                    <div class="form-group">
                        <label for="accountSelect">Select Account:</label>
                        <select id="accountSelect" onchange="window.location.href = 'view_transactions.php?account_id=' + this.value;">
                            <option value="">-- All Transactions --</option>
                            <?php foreach ($accounts_array as $acc): ?>
                                <option value="<?php echo $acc['account_id']; ?>" <?php echo ($selected_account_id == $acc['account_id']) ? 'selected' : ''; ?>>
                                    <?php echo $acc['account_number'] . ' (' . $acc['account_type'] . ') - ' . formatCurrency($acc['balance']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if ($selected_account): ?>
                        <div style="background: #e8f4f8; padding: 1rem; border-radius: 4px; margin: 1.5rem 0;">
                            <p><strong>Account Number:</strong> <?php echo $selected_account['account_number']; ?></p>
                            <p><strong>Account Type:</strong> <?php echo $selected_account['account_type']; ?></p>
                            <p><strong>Current Balance:</strong> <span style="font-size: 1.3rem; color: #27ae60; font-weight: bold;">
                                <?php echo formatCurrency($selected_account['balance']); ?>
                            </span></p>
                        </div>

                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>Type</th>
                                        <th>Description</th>
                                        <th>Amount</th>
                                        <th>Balance After</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if ($transactions && $transactions->num_rows > 0) {
                                        while ($trans = $transactions->fetch_assoc()) {
                                            $transType = strtolower($trans['type']);
                                            ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y H:i:s', strtotime($trans['created_at'])); ?></td>
                                                <td>
                                                    <span class="transaction-type <?php echo $transType; ?>">
                                                        <?php echo ucfirst($trans['type']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $trans['description'] ?? '-'; ?></td>
                                                <td class="transaction-amount">
                                                    <?php echo formatCurrency($trans['amount']); ?>
                                                </td>
                                                <td><?php echo formatCurrency($trans['balance_after']); ?></td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="5" style="text-align: center; padding: 2rem;">
                                                No transactions found for this account.
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php elseif (!isset($_GET['account_id'])): ?>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
                            <?php foreach ($accounts_array as $acc): ?>
                                <div style="background: white; border: 1px solid #ecf0f1; padding: 1.5rem; border-radius: 4px;">
                                    <h3 style="color: var(--secondary-color); margin-bottom: 1rem;">
                                        <?php echo $acc['account_number']; ?>
                                    </h3>
                                    <p><strong>Type:</strong> <?php echo $acc['account_type']; ?></p>
                                    <p><strong>Balance:</strong> <?php echo formatCurrency($acc['balance']); ?></p>
                                    <a href="view_transactions.php?account_id=<?php echo $acc['account_id']; ?>" class="btn btn-primary" style="display: block; margin-top: 1rem; text-align: center;">
                                        View Transactions
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        No accounts found. <a href="dashboard.php">Create an account</a> to view transactions.
                    </div>
                <?php endif; ?>

                <a href="dashboard.php" class="btn btn-primary" style="margin-top: 2rem; display: inline-block;">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Bank Management System. All rights reserved.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
