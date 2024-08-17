<?php
include 'db.php';

// SQL to fetch data from fixed table
$sql = "SELECT Id, name, duration, enddate, amount FROM fixed";
$result = $conn->query($sql);

// Check if there are any fixed expenses in the database
if ($result->num_rows > 0) {
    // Initialize an array to hold the fixed expenses
    $fixedExpenses = [];
    
    // Calculate total amount for the percentage calculation
    $totalAmount = 0;

    // Loop through the results and populate the $fixedExpenses array
    while ($row = $result->fetch_assoc()) {
        $fixedExpenses[] = $row;
        $totalAmount += $row['amount'];
    }

    // Close the database connection
    $conn->close();
} else {
    // If no fixed expenses are found, display a message
    $fixedExpenses = []; // Set an empty array
    $totalAmount = 0; // Set total amount to 0

    // Close the database connection
    $conn->close();

}
?>


<html>
  <head>
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Bootstrap JS (make sure it's loaded after jQuery) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
  </head>
  <main role="main ">
    <div class="dashboard-top-bar">
      <button id="mobile-menu-button" class="btn d-lg-none d-md-none">
      <i class="fa fa-bars"></i>
      </button>
      <div class="dashboard-title">
        <h4><b>Fixed</b></h4>
      </div>
      <div class="dashboard-actions">
        <div class="dashboard-search">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text" id="basic-addon1">
              <i class="fa fa-search"></i>
              </span>
            </div>
            <input id="search1" type="search" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="basic-addon1">
          </div>
          <button class="btn">
          <i class="fa-regular fa-bell"></i>
          </button>
          <button class="btn">
          <i class="fa-regular fa-envelope"></i>
          </button>
          <button class="btn">
          <i class="fa-regular fa-message"></i>
          </button>
        </div>
      </div>
    </div>
    <div class="table-responsive">
      <div class="month-navigation-container">
        <hr class="month-navigation-line">
        <div class="month-navigation py-2">
        <?php
// Get the current month and year
$currentMonth = (int)date('n');
$currentYear = (int)date('Y');

// Initialize an array to hold month names
$months = array();

// Loop to generate the month names in reverse order
for ($i = 4; $i >= 0; $i--) {
    // Calculate the month and year for each iteration
    $month = $currentMonth - $i;
    $year = $currentYear;
    
    // Adjust month and year if necessary for wrapping around the beginning of the year
    if ($month <= 0) {
        $month += 12; // Wrap around to December of the previous year
        $year--;
    }

    // Get the month name and add it to the array
    $monthName = date('F', mktime(0, 0, 0, $month, 1, $year)); // Full month name
    $months[] = array('name' => $monthName, 'value' => $month, 'year' => $year);
}

// Output the month navigation buttons in reverse order
foreach ($months as $monthData) {
    $monthValue = $monthData['value'];
    $yearValue = $monthData['year'];
    $monthName = $monthData['name'];
    $activeClass = ($monthValue === $currentMonth) ? 'active' : '';
    
    echo "<button class='month-btn rounded-pill $activeClass' data-month='$monthValue' data-year='$yearValue'>$monthName</button>";
}
?>

</div>

      </div>
    </div>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr class="table-header">
            <th>Item</th>
            <th>Amount</th>
            <th>Amount %</th>
            <th>Recurring</th>
            <th>End Date</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($fixedExpenses as $expense): ?>
    <?php 
    $formattedEndDate = ''; // Start with an empty string for end date
    if (!empty($expense['enddate'])) { // Check if there's an end date
        $date = new DateTime($expense['enddate']);
        $formattedEndDate = $date->format('F j, Y'); // Format it
    }
    // Output the table row with other expense details
    ?>
    <tr>
      <td id="c1"><?php echo htmlspecialchars($expense['name']); ?></td>
      <td>$<?php echo number_format($expense['amount'], 2); ?></td>
      <td><?php echo $totalAmount > 0 ? round(($expense['amount'] / $totalAmount) * 100, 2) . '%' : 'N/A'; ?></td>
      <td><?php echo htmlspecialchars($expense['duration']); ?></td>
      <td><?php echo $formattedEndDate; ?></td>
      <td><i class="fa-solid fa-trash delete-fixed-btn"></i></td>
    </tr>
<?php endforeach; ?>

</tbody>

      </table>
      <h3>
        <b>Total $<span id="total-amount"><?php echo number_format($totalAmount, 2); ?></span></b>
      </h3>
      <h5>
    <b>Average Daily: $<span id="average-daily">0.00</span></b>
</h5>

    </div>
    <br><br>
    <button class="fixed-expense-btn">ADD FIXED EXPENSE</button>
    <div class="modal" id="addFixedExpenseModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Fixed Expense</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="add_fixed_expense.php" method="POST">
        <div class="modal-body">
          <!-- Expense Name -->
          <div class="form-group">
            <label for="name">Expense Name:<span style="color:red">*</span></label>
            <input type="text" class="form-control inv-form" id="name" name="name" required>
          </div>
          <div class="form-group">
                <label for="amount">Amount:<span style="color:red">*</span></label>
                <div class="input-group" style="margin:0">
                  <div class="input-group-prepend">
                    <span class="input-group-text inv-form2">$</span>
                  </div>
                  <input type="text" class="form-control inv-form1" id="invoiceTotal" name="amount" pattern="\d+(\.\d{1})?" title="Please enter a valid amount." required>
                </div>
              </div>
          <!-- Duration Dropdown -->
          <div class="form-group">
            <label for="duration">Duration:<span style="color:red">*</span></label>
            <select class="form-control inv-form" id="duration" name="duration">
              <option value="Daily">Daily</option>
              <option value="Monthly">Monthly</option>
              <option value="Yearly">Yearly</option>
            </select>
          </div>
          
          <!-- Optional End Date -->
          <div class="form-group">
  <label for="endDate">End Date (optional):</label>
  <input type="date" class="form-control inv-form" id="endDate" name="endDate">
</div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary" style="border-radius: 20px; color:white ; background-color: black;border-color: black;">Add Expense</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 20px; color:black ; background-color: #dee2e6;border-color: #dee2e6;font-weight: 600;">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

  </main>
  <script>
    function changeMonth(button) {
       const monthButtons = document.querySelectorAll('.month-btn');
       monthButtons.forEach((btn) => {
          btn.classList.remove('active');
       });
       button.classList.add('active');
    }
  </script>
  <script>
    $(document).ready(function() {
       $('.accordion-toggle').click(function(e) {
          e.preventDefault();
          e.stopPropagation();
          var chevronIcon = $(this).find('.fas');
          chevronIcon.toggleClass('rotate-icon');
          var targetId = $(this).attr('data-target');
          $(targetId).collapse('toggle');
       });
    });
  </script> 
  <script>
    var $sidebar = $(".sidebar");
       var $mobileMenuButton = $("#mobile-menu-button");
       var $sidebarBackdrop = $("#sidebar-backdrop");
       $mobileMenuButton.click(function() {
          $sidebar.toggleClass("open");
          $(this).toggleClass("active");
          $sidebarBackdrop.toggle();
       });
       $(".nav-link").click(function(e) {
          e.preventDefault();
          var contentToLoad = $(this).data("content");
          $(".nav-link").removeClass('active');
          $(this).addClass('active');
          if (contentToLoad === "daily-profit" || contentToLoad === "sales" || contentToLoad === "cogs" || contentToLoad === "labor" || contentToLoad === "fixed" || contentToLoad === "others") {
             $sidebar.removeClass("open");
             $mobileMenuButton.removeClass("active");
             $sidebarBackdrop.hide();
          }
       });
       $sidebarBackdrop.on("swipeleft", function() {
          if ($sidebar.hasClass("open")) {
             $sidebar.removeClass("open");
             $mobileMenuButton.removeClass("active");
             $(this).hide();
          }
       });
          
  </script>
<script>
$(document).ready(function() {
    // Function to calculate and update the average daily expense
    function updateAverageDailyExpense(selectedMonth) {
        var year = new Date().getFullYear(); // Current year
        var daysInMonth = new Date(year, selectedMonth, 0).getDate(); // Days in selected month

        // Check for leap year if February is selected
        var isLeap = selectedMonth === 2 && ((year % 4 === 0 && year % 100 !== 0) || year % 400 === 0);
        daysInMonth = isLeap && daysInMonth === 28 ? 29 : daysInMonth;

        // Initialize total amounts
        var totalDailyAmount = 0.00;
        var totalMonthlyAmount = 0.00;
        var totalYearlyAmount = 0.00;

        // Loop through fixed expenses to calculate total amounts for each duration
        <?php foreach ($fixedExpenses as $expense): ?>
            <?php if ($expense['duration'] == 'Daily'): ?>
                totalDailyAmount += <?php echo $expense['amount']; ?>;
            <?php elseif ($expense['duration'] == 'Monthly'): ?>
                totalMonthlyAmount += <?php echo $expense['amount']; ?>;
            <?php elseif ($expense['duration'] == 'Yearly'): ?>
                totalYearlyAmount += <?php echo $expense['amount']; ?>;
            <?php endif; ?>
        <?php endforeach; ?>

        // Calculate average daily expense for each duration
        var averageDailyDaily = totalDailyAmount;
        var averageDailyMonthly = totalMonthlyAmount / daysInMonth;
        var averageDailyYearly = totalYearlyAmount / (isLeap ? 366 : 365); // Adjust for leap year

        // Calculate total average daily expense
        var totalAverageDaily = averageDailyDaily + averageDailyMonthly + averageDailyYearly;

        // Update the Average Daily text
        $('#average-daily').text(totalAverageDaily.toFixed(2));
    }

    // Initial call for the default selected month
    var initialSelectedMonth = $('.month-btn.active').data('month');
    updateAverageDailyExpense(initialSelectedMonth);

    // Handle month button click
    $('.month-btn').click(function() {
        $('.month-btn').removeClass('active'); // Remove active class from all month buttons
        $(this).addClass('active'); // Add active class to the clicked month button

        var selectedMonth = $(this).data('month');
        updateAverageDailyExpense(selectedMonth); // Call the update function with the new month
    });
 // Function to handle delete button clicks
 $('.delete-fixed-btn').click(function() {
        // Store the reference to the row
        var row = $(this).closest('tr');
        
        // Ask for confirmation before deleting
        if (confirm("Are you sure you want to delete this expense?")) {
            // Find the expense name associated with the clicked delete button
            var expenseName = row.find('td:first').text();

            // Send AJAX request to delete the expense
            $.ajax({
                type: 'POST',
                url: 'delete_fixed_expense.php',
                data: { name: expenseName }, // Send the expense name to identify the expense to delete
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // Remove the row from the HTML table upon successful deletion
                        row.remove();
                        
                        // Refresh total and average daily
                        updateTotalAndAverageDaily();
                    } else {
                        alert('Failed to delete expense. Please try again.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    });

    $('.fixed-expense-btn').click(function() {
        $('#addFixedExpenseModal').modal('show');
    });

    // Function to recalculate and update total and average daily
function updateTotalAndAverageDaily() {
    var totalAmount = 0;
    var totalDailyAmount = 0;
    var totalMonthlyAmount = 0;
    var totalYearlyAmount = 0;

    // Loop through remaining fixed expenses to calculate total amounts for each duration
    $('.table tbody tr').each(function() {
        var amount = parseFloat($(this).find('td:eq(1)').text().replace('$', '').replace(',', ''));
        var duration = $(this).find('td:eq(3)').text();

        totalAmount += amount;

        if (duration === 'Daily') {
            totalDailyAmount += amount;
        } else if (duration === 'Monthly') {
            totalMonthlyAmount += amount;
        } else if (duration === 'Yearly') {
            totalYearlyAmount += amount;
        }
    });

    // Calculate total average daily expense
    var now = new Date();
    var daysInMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
    var averageDaily = (totalDailyAmount + totalMonthlyAmount / daysInMonth + totalYearlyAmount / (now.getFullYear() % 4 === 0 ? 366 : 365)).toFixed(2);

    // Update HTML elements with new values
    $('#total-amount').text(totalAmount.toFixed(2));
    $('#average-daily').text(averageDaily);
}

});
</script>

  </body>
</html>