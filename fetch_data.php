<?php
$selectedMonth = isset($_GET['month']) ? $_GET['month'] : date('n');
function daysInMonth($month, $year)
{
    return cal_days_in_month(CAL_GREGORIAN, $month, $year);
}
function isLeapYear($year)
{
    return ($year % 4 == 0) && (($year % 100 != 0) || ($year % 400 == 0));
}
include 'db.php';
$distinctMonths = [];
$sqlDistinctMonths = "SELECT DISTINCT MONTH(invoice_date) AS month FROM invoices";
$resultDistinctMonths = $conn->query($sqlDistinctMonths);
if ($resultDistinctMonths->num_rows > 0) {
    while ($row = $resultDistinctMonths->fetch_assoc()) {
        $distinctMonths[] = $row['month'];
    }
}
$data = [];
$totalInvoiceTillDate = 0;
$totalDailyProfit = 0;

$totalDailyFixedExpense = 0;
$otherAmounts = [];
$laborPrices = [];

if (in_array($selectedMonth, $distinctMonths)) {

    $sql = "SELECT invoice_date, SUM(invoice_total) AS total_invoice, SUM(fixed_field) AS total_fixed, sales AS sales FROM invoices WHERE MONTH(invoice_date) = $selectedMonth GROUP BY invoice_date";
    $result = $conn->query($sql);
    $monthlyProfit = 0;
    if ($result->num_rows > 0) {
        $rowCount = 0;
        while ($row = $result->fetch_assoc()) {
            $rowCount++;
            $totalInvoiceTillDate += $row['total_invoice'];
            $row['total_invoice_till_date'] = $totalInvoiceTillDate;
            $daysPassed = date('j', strtotime($row['invoice_date'])); 
            $dailyCogs = $totalInvoiceTillDate / $daysPassed; 
            $data[] = $row;
        }
    }
}
$selectedYear = date('Y');
$daysInSelectedMonth = daysInMonth($selectedMonth, $selectedYear);
$daysInYear = isLeapYear($selectedYear) ? 366 : 365;
$daysPassed = date('j');
$sqlFixed = "SELECT Id, name, duration, enddate, amount FROM fixed";
$resultFixed = $conn->query($sqlFixed);
$fixedExpensesDaily = [];
while ($fixed = $resultFixed->fetch_assoc()) {
    $dailyAmount = 0;
    switch ($fixed['duration']) {
        case 'Daily':
            $dailyAmount = $fixed['amount'];
            break;
        case 'Monthly':
            $dailyAmount = $fixed['amount'] / $daysInSelectedMonth;
            break;
        case 'Yearly':
            $dailyAmount = $fixed['amount'] / $daysInYear;
            break;
    }
    if (!empty($fixed['enddate']) && new DateTime($fixed['enddate']) < new DateTime("$selectedYear-$selectedMonth-01")) {

        $dailyAmount = 0;
    }
    $fixedExpensesDaily[] = $dailyAmount;
}
$totalDailyFixedExpense = array_sum($fixedExpensesDaily);
$sqlOther = "SELECT date, amount FROM other WHERE MONTH(date) = $selectedMonth";
$resultOther = $conn->query($sqlOther);
if ($resultOther->num_rows > 0) {
    while ($row = $resultOther->fetch_assoc()) {
        $otherAmounts[$row['date']] = $row['amount'];
    }
}
$sqlLabor = "SELECT date, price FROM labor WHERE MONTH(date) = $selectedMonth";
$resultLabor = $conn->query($sqlLabor);
if ($resultLabor->num_rows > 0) {
    while ($row = $resultLabor->fetch_assoc()) {
        $laborPrices[$row['date']] = $row['price'];
    }
}
function calculateDailyProfit($invoiceDate, $dailyCogs, $totalFixed, $otherAmounts, $laborPrice, $conn)
{
    $sqlSales = "SELECT amount FROM sales WHERE sale_date = '$invoiceDate'";
    $resultSales = $conn->query($sqlSales);
    $sales = 1000;
    if ($resultSales->num_rows > 0) {
        $rowSales = $resultSales->fetch_assoc();
        $sales = $rowSales['amount'];
    }
    $otherAmount = isset($otherAmounts[$invoiceDate]) ? $otherAmounts[$invoiceDate] : 0;
    $finalDailyProfit = $sales - $dailyCogs - $otherAmount - $totalFixed - $laborPrice;
    return $finalDailyProfit;
}
$totalMonthlyProfit = 0;
$monthlyProfits = [];
$firstIndex = 0;
$lastIndex = count($data) - 1;
$startDate = new DateTime("$selectedYear-$selectedMonth-01");
$endDate = new DateTime("$selectedYear-$selectedMonth-" . $startDate->format('t'));
$maxInvoiceDate = null;
foreach ($data as $row) {
    $invoiceDate = new DateTime($row['invoice_date']);
    if ($invoiceDate > $maxInvoiceDate) {
        $maxInvoiceDate = $invoiceDate;
    }
}
$currentDate = new DateTime();
$currentMonth = date('n');
if ($selectedMonth == $currentMonth) {
    $endDate = $maxInvoiceDate > $currentDate ? $maxInvoiceDate : $currentDate;
    $endDatePlusOne = (new DateTime($endDate->format('Y-m-d')))->modify('+1 day');
    $daysPassed = date('j');
} else {
    $endDate = new DateTime("$selectedYear-$selectedMonth-" . $startDate->format('t'));
    $endDatePlusOne = (new DateTime($endDate->format('Y-m-d')))->modify('+1 day');
    $daysPassed = $endDate->format('j');
}
$interval = new DateInterval('P1D');
$daterange = new DatePeriod($startDate, $interval, $endDatePlusOne);

foreach ($daterange as $date) {
    $formattedDate = $date->format('Y-m-d');
    $dailyCogs = $totalInvoiceTillDate / $daysPassed;
    $laborPrice = isset($laborPrices[$formattedDate]) ? $laborPrices[$formattedDate] : 0;
    $dailyProfit = calculateDailyProfit($formattedDate, $dailyCogs, $totalDailyFixedExpense, $otherAmounts, $laborPrice, $conn);
    $totalMonthlyProfit += $dailyProfit;
    $monthlyProfits[$formattedDate] = $totalMonthlyProfit;
}

$totalMonthlyFixedExpense = array_sum($fixedExpensesDaily);
$totalLabor = array_sum($laborPrices);
$totalInvoices = $totalInvoiceTillDate;
$totalFixedExpenses = $totalMonthlyFixedExpense;
$totalOtherExpenses = array_sum($otherAmounts);
$lastIndexMonthlyProfit = end($monthlyProfits);
$netProfit = $lastIndexMonthlyProfit;
$totalAll = $totalLabor + $totalInvoices + $totalFixedExpenses + $totalOtherExpenses + $lastIndexMonthlyProfit;

$cogsPercentage = ($totalInvoices / $totalAll) * 100;
$laborPercentage = ($totalLabor / $totalAll) * 100;
$fixedPercentage = ($totalFixedExpenses / $totalAll) * 100;
$otherPercentage = ($totalOtherExpenses / $totalAll) * 100;
$netPercentage = ($netProfit / $totalAll) * 100;

usort($data, function ($a, $b) {
    return strtotime($b['invoice_date']) - strtotime($a['invoice_date']);
});
arsort($monthlyProfits);
?>

<table class="table">
    <thead>
        <tr class="table-header">
            <th>Dates</th>
            <th>Sales</th>
            <th id="cogs-header" class="clickable">COGS</th>
            <th>Others</th>
            <th>Fixed</th>
            <th>Labor</th>
            <th>Final Daily Profit</th>
            <th>Final Monthly Profit</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $startDate = new DateTime("$selectedYear-$selectedMonth-01");
        $endDate = new DateTime("$selectedYear-$selectedMonth-" . $startDate->format('t'));
        $maxInvoiceDate = null;
        foreach ($data as $row) {
            $invoiceDate = new DateTime($row['invoice_date']);
            if ($invoiceDate > $maxInvoiceDate) {
                $maxInvoiceDate = $invoiceDate;
            }
        }
        $currentDate = new DateTime();
        $currentMonth = date('n');
        if ($selectedMonth == $currentMonth) {
            $endDate = $maxInvoiceDate > $currentDate ? $maxInvoiceDate : $currentDate;
            $endDatePlusOne = (new DateTime($endDate->format('Y-m-d')))->modify('+1 day');
            $daysPassed = date('j');
        } else {
            $endDate = new DateTime("$selectedYear-$selectedMonth-" . $startDate->format('t'));
            $endDatePlusOne = (new DateTime($endDate->format('Y-m-d')))->modify('+1 day');
            $daysPassed = $endDate->format('j');
        }
        $interval = new DateInterval('P1D');
        $daterange = new DatePeriod($startDate, $interval, $endDatePlusOne);
        $daterange = iterator_to_array($daterange);
        $daterange = array_reverse($daterange);
        if (empty($data)) {
            // Iterate over the range of dates and display the logic for each date
            foreach ($daterange as $date) {
                $formattedDate = $date->format('Y-m-d');
                if ($date->format('n') == $selectedMonth) {
                    $dailyCogs = $totalInvoiceTillDate / $daysPassed;
                    $laborPrice = isset($laborPrices[$formattedDate]) ? $laborPrices[$formattedDate] : 0;
                    $dailyProfit = calculateDailyProfit($formattedDate, $dailyCogs, $totalDailyFixedExpense, $otherAmounts, $laborPrice, $conn);
                    $existingRecordSQL = "SELECT COUNT(*) AS count FROM sales WHERE sale_date = '$formattedDate'";
                    $resultExistingRecord = $conn->query($existingRecordSQL);
                    if ($resultExistingRecord) {
                        $existingRecord = $resultExistingRecord->fetch_assoc();
                        $existingCount = $existingRecord['count'];
                        if ($existingCount == 0) {
                            $dailyProfit = 1000;
                            $insertSaleSQL = "INSERT INTO sales (sale_date, amount) VALUES ('$formattedDate', $dailyProfit)";
                            $conn->query($insertSaleSQL);
                        }
                    }
                    $monthlyProfit = isset($monthlyProfits[$formattedDate]) ? $monthlyProfits[$formattedDate] : 0;
                    $otherAmount = isset($otherAmounts[$formattedDate]) ? $otherAmounts[$formattedDate] : 0;
                    $dailyProfitClass = $dailyProfit >= 0 ? 'profit-positive' : 'profit-negative';
                    $monthlyProfitClass = $monthlyProfit >= 0 ? 'profit-positive' : 'profit-negative';
                    ?>
                    <tr>
                        <td id="c1" data-date="<?php echo $formattedDate; ?>"><?php echo $date->format('M j, Y'); ?></td>
                        <td class="editable" contenteditable="true">
                            <?php
                            $sqlSales = "SELECT amount FROM sales WHERE sale_date = '$formattedDate'";
                            $resultSales = $conn->query($sqlSales);
                            $sales = 1000;
                            if ($resultSales->num_rows > 0) {
                                $rowSales = $resultSales->fetch_assoc();
                                $sales = $rowSales['amount'];
                            }
                            echo "$" . number_format($sales, 2);
                            ?>
                        </td>
                        <td>$<?php echo number_format($dailyCogs, 2); ?></td>
                        <td>$<?php echo number_format($otherAmount, 2); ?></td>
                        <td>$<?php echo number_format($totalDailyFixedExpense, 2); ?></td>
                        <td>$<?php echo number_format($laborPrice, 2); ?></td>
                        <td><span class="<?php echo $dailyProfitClass; ?>"><?php echo "$" . number_format($dailyProfit, 2); ?></span></td>
                        <td><span class="<?php echo $monthlyProfitClass; ?>"><?php echo "$" . number_format($monthlyProfit, 2); ?></span></td>
                        <td></td>
                    </tr>
                <?php
                }
            }
        }  else {
            foreach ($daterange as $date) {
                $formattedDate = $date->format('Y-m-d');
                // Ensure the date is within the selected month
                if ($date->format('n') == $selectedMonth) {
                    $found = false;
                    foreach ($data as $index => $row) {
                        if ($row['invoice_date'] === $formattedDate) {
                            $found = true;
                            $dailyCogs = $totalInvoiceTillDate / $daysPassed; // Recalculate daily COGS
                            // Fetch labor price for the current date
                            $laborPrice = isset($laborPrices[$formattedDate]) ? $laborPrices[$formattedDate] : 0;
                            $dailyProfit = calculateDailyProfit($formattedDate, $dailyCogs, $totalDailyFixedExpense, $otherAmounts, $laborPrice, $conn);
                            $monthlyProfit = isset($monthlyProfits[$formattedDate]) ? $monthlyProfits[$formattedDate] : 0;
                            $otherAmount = isset($otherAmounts[$formattedDate]) ? $otherAmounts[$formattedDate] : 0;

                            $dailyProfitClass = $dailyProfit >= 0 ? 'profit-positive' : 'profit-negative';
                            $monthlyProfitClass = $monthlyProfit >= 0 ? 'profit-positive' : 'profit-negative';
        ?>
                            <tr>
                                <td class="clickable" id="c1" data-date="<?php echo $formattedDate; ?>"><?php echo $date->format('M j, Y'); ?></td>
                                <td class="editable" contenteditable="true">
                                    <?php
                                    $sqlSales = "SELECT amount FROM sales WHERE sale_date = '$formattedDate'";
                                    $resultSales = $conn->query($sqlSales);
                                    $sales = 1000;
                                    if ($resultSales->num_rows > 0) {
                                        $rowSales = $resultSales->fetch_assoc();
                                        $sales = $rowSales['amount'];
                                    }
                                    echo "$" . number_format($sales, 2);
                                    ?>
                                </td>
                                <td>$<?php echo number_format($dailyCogs, 2); ?></td>
                                <td>$<?php echo number_format($otherAmount, 2); ?></td>
                                <td>$<?php echo number_format($totalDailyFixedExpense, 2); ?></td>
                                <td>$<?php echo number_format($laborPrice, 2); ?></td>
                                <td><span class="<?php echo $dailyProfitClass; ?>"><?php echo "$" . number_format($dailyProfit, 2); ?></span></td>
                                <td><span class="<?php echo $monthlyProfitClass; ?>"><?php echo "$" . number_format($monthlyProfit, 2); ?></span></td>
                                <td></td>
                            </tr>
                        <?php
                            unset($data[$index]);
                            break;
                        }
                    }
                    if (!$found) {
                        $dailyCogs = $totalInvoiceTillDate / $daysPassed;
                        $laborPrice = isset($laborPrices[$formattedDate]) ? $laborPrices[$formattedDate] : 0;
                        $dailyProfit = calculateDailyProfit($formattedDate, $dailyCogs, $totalDailyFixedExpense, $otherAmounts, $laborPrice, $conn);
                        $existingRecordSQL = "SELECT COUNT(*) AS count FROM sales WHERE sale_date = '$formattedDate'";
                        $resultExistingRecord = $conn->query($existingRecordSQL);
                        if ($resultExistingRecord) {
                            $existingRecord = $resultExistingRecord->fetch_assoc();
                            $existingCount = $existingRecord['count'];
                            if ($existingCount == 0) {
                                $dailyProfit = 1000;
                                $insertSaleSQL = "INSERT INTO sales (sale_date, amount) VALUES ('$formattedDate', $dailyProfit)";
                                $conn->query($insertSaleSQL);
                            }
                        }
                        $monthlyProfit = isset($monthlyProfits[$formattedDate]) ? $monthlyProfits[$formattedDate] : 0;
                        $otherAmount = isset($otherAmounts[$formattedDate]) ? $otherAmounts[$formattedDate] : 0;
                        $dailyProfitClass = $dailyProfit >= 0 ? 'profit-positive' : 'profit-negative';
                        $monthlyProfitClass = $monthlyProfit >= 0 ? 'profit-positive' : 'profit-negative';
                        ?>
                        <tr>
                            <td id="c1" data-date="<?php echo $formattedDate; ?>"><?php echo $date->format('M j, Y'); ?></td>
                            <td class="editable" contenteditable="true">
                                <?php
                                $sqlSales = "SELECT amount FROM sales WHERE sale_date = '$formattedDate'";
                                $resultSales = $conn->query($sqlSales);
                                $sales = 1000;
                                if ($resultSales->num_rows > 0) {
                                    $rowSales = $resultSales->fetch_assoc();
                                    $sales = $rowSales['amount'];
                                }
                                echo "$" . number_format($sales, 2);
                                ?>
                            </td>
                            <td>$<?php echo number_format($dailyCogs, 2); ?></td>
                            <td>$<?php echo number_format($otherAmount, 2); ?></td>
                            <td>$<?php echo number_format($totalDailyFixedExpense, 2); ?></td>
                            <td>$<?php echo number_format($laborPrice, 2); ?></td>
                            <td><span class="<?php echo $dailyProfitClass; ?>"><?php echo "$" . number_format($dailyProfit, 2); ?></span></td>
                            <td><span class="<?php echo $monthlyProfitClass; ?>"><?php echo "$" . number_format($monthlyProfit, 2); ?></span></td>
                            <td></td>
                        </tr>
            <?php
                    }
                }
            }
            ?>
        <?php
        }
        ?>

    </tbody>
</table>
<h5>Monthly Profit</h5>