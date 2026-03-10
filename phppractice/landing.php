<?php
require 'config.php'; // brings in $pdo so we can talk to the database

// fetch all dishes BEFORE the form loads so the dropdown has options
// query() is used for simple SELECTs that don't need user input (no ? placeholders needed)
// fetchAll() returns every row as an array we can loop through
$dishes = $pdo->query("SELECT * FROM menuitems")->fetchAll(PDO::FETCH_ASSOC);

// checks if the Submit button was clicked
if (isset($_POST['add'])) {

    $fname = $_POST['first_name'];   // gets first name from form
    $lname = $_POST['last_name'];    // gets last name from form
    $phone = $_POST['phone_number']; // gets phone number from form
    $menu  = $_POST['MenuItems'];    // gets the selected dish's item_id from dropdown
    $quant = $_POST['quantity'];     // gets quantity from form

    // STEP 1: save the customer first — we need their ID before we can save the order
    $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, phone_number) VALUES (?, ?, ?)");
    $stmt->execute([$fname, $lname, $phone]);

    // lastInsertId() gives us the auto-generated ID of the customer we just saved
    // we need this to link the order to the right customer
    $customer_id = $pdo->lastInsertId();

    // STEP 2: save the order, using the customer_id we just got
    // NOW() is a MySQL function that automatically inserts the current date and time
    $stmt2 = $pdo->prepare("INSERT INTO orders (customer_id, item_id, quantity, order_date) VALUES (?, ?, ?, NOW())");
    $stmt2->execute([$customer_id, $menu, $quant]);

    // print confirmation after saving
    echo "Added!<br>";
    echo "NAME: "      . $fname . "<br>";
    echo "LAST NAME: " . $lname . "<br>";
    echo "PHONE: "     . $phone . "<br>";
}
?>

<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="Designs_stylesheet/add_order.css">
</head>
<body>

<!-- NAV BAR — links to all 3 main pages -->
<div class="nav">
  <a href="landing.php">Add Order</a>
  <a href="orders.php">View Orders</a>
  <a href="adddish.php">Add Dish</a>
</div>

<h2>Add Order</h2>

<!-- form posts back to this same page (no action="" means it submits to itself) -->
<form method="POST">

  <label>First Name:</label>
  <input type="text" name="first_name"><br><br>

  <label>Last Name:</label>
  <input type="text" name="last_name"><br><br>

  <label>Phone:</label>
  <input type="text" name="phone_number"><br><br>

  <label>Menu</label>
  <!-- dropdown populated from the $dishes array we fetched at the top -->
  <select name="MenuItems">
    <?php foreach ($dishes as $d): ?>
      <!-- value is item_id — this is what gets sent to $_POST['MenuItems'] -->
      <option value="<?= $d['item_id'] ?>">
        <?= $d['dish_name'] ?> - $<?= $d['price'] ?> - <?= $d['category'] ?>
      </option>
    <?php endforeach; ?>
  </select><br><br>

  <label>Quantity:</label>
  <input type="number" name="quantity"><br><br>

  <!-- name="add" is what isset($_POST['add']) checks for at the top -->
  <button type="submit" name="add">Submit</button>

</form>

</body>
</html>