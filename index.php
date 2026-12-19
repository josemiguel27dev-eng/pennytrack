<?php

$projectName = "PennyTrack";

$monthlyBudget = 10000;
$totalExpenses = 2500.50;

$isBudgetExceeded = $totalExpenses > $monthlyBudget;
$remainingBudget = $monthlyBudget - $totalExpenses;
$budgetUsage = ($totalExpenses / $monthlyBudget) * 100;

if ($isBudgetExceeded) {
    $budgetStatus = "Over Budget";
} elseif ($totalExpenses == $monthlyBudget) {
    $budgetStatus = "Budget Fully Used";
} else {
    $budgetStatus = "Within Budget";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $projectName; ?> | Expense Tracker</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1><?php echo $projectName; ?></h1>
        <p>Your personal expense tracker</p>
    </header>

    <main>
        <h2>Dashboard</h2>
        <p>Here's an overview of your finances.</p>

        <div class ="summary-grid">
            <section>
                <h3>Monthly Budget</h3>
                <p>₱<?php echo number_format($monthlyBudget, 2); ?></p>
            </section>

            <section>
                <h3>Total Expenses</h3>
                <p>₱<?php echo number_format($totalExpenses, 2); ?></p>
            </section>

            <section>
                <h3>Remaining Budget</h3>
                <p>₱<?php echo number_format($remainingBudget, 2); ?></p>
            </section>

            <section>
                <h3>Budget Status</h3>
                <p class="budget-status <?php echo strtolower(str_replace(' ', '-', $budgetStatus)); ?>">
                    <?php echo $budgetStatus; ?>
                </p>
            </section>

            <section>
                <h3>Budget Usage</h3>
                <p><?php echo number_format($budgetUsage, 1); ?>%</p>

                <div class="progress-bar">
                    <div class="progress" style="width: <?php echo $budgetUsage; ?>%;"></div>
                </div>
            </section>
        </div>
    </main>

    

</body>
</html>
