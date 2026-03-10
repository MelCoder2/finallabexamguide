<?php
require 'config.php'; // brings in $pdo so we can talk to the database

// get the order_id — from URL (?id=) when page first loads, or from hidden form field on submit
// ?? is the null coalescing operator — uses $_GET['id'] first, falls back to $_POST['order_id']
$id = $_GET['id'] ?? $_POST['order_id'];

// fetch the current order data so we can pre-fill the form
// JOIN customers — we need first_name and last_name from the customers table
$stmt = $pdo->prepare("
    SELECT o.*, c.first_name, c.last_name
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    WHERE o.order_id = ?
");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC); // fetch() gets just one row (we only need one order)

// fetch all dishes for the dropdown — needed whether or not the form was submitted
$dishes = $pdo->query("SELECT * FROM menuitems")->fetchAll(PDO::FETCH_ASSOC);

// checks if the Update button was clicked
if (isset($_POST['update'])) {

    $id    = $_POST['order_id'];   // hidden field — carries the order id through the form
    $fname = $_POST['first_name']; // new first name from form
    $lname = $_POST['last_name'];  // new last name from form
    $iid   = $_POST['item_id'];    // new dish selected from dropdown
    $quant = $_POST['quantity'];   // new quantity from form

    // UPDATE customers table — changes the name linked to this order's customer
    $stmt = $pdo->prepare("UPDATE customers SET first_name = ?, last_name = ? WHERE customer_id = ?");
    $stmt->execute([$fname, $lname, $order['customer_id']]); // uses customer_id from the fetched order

    // UPDATE orders table — changes the dish and quantity
    $stmt2 = $pdo->prepare("UPDATE orders SET item_id = ?, quantity = ? WHERE order_id = ?");
    $stmt2->execute([$iid, $quant, $id]);

    // redirect back to orders page after saving — header() sends the browser to a new URL
    header("Location: orders.php");
}
?>

<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="Designs_stylesheet/edit_order.css">
</head>
<body>

<!-- NAV BAR — links to all 3 main pages -->
<div class="nav">
  <a href="landing.php">Add Order</a>
  <a href="orders.php">View Orders</a>
  <a href="adddish.php">Add Dish</a>
</div>

<h2>Edit Order</h2>

<form method="POST">

  <!-- hidden field — stores the order_id invisibly so PHP can read it on submit -->
  <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">

  <label>First Name:</label>
  <!-- value= pre-fills the input with the current name from the database -->
  <input type="text" name="first_name" value="<?= $order['first_name'] ?>"><br><br>

  <label>Last Name:</label>
  <input type="text" name="last_name" value="<?= $order['last_name'] ?>"><br><br>

  <label>Dish:</label>
  <select name="item_id">
    <?php foreach ($dishes as $d): ?>
      <!-- selected marks the current dish so it shows as pre-selected in the dropdown -->
      <!-- ternary: condition ? value_if_true : value_if_false -->
      <option value="<?= $d['item_id'] ?>" <?= $d['item_id'] == $order['item_id'] ? 'selected' : '' ?>>
        <?= $d['dish_name'] ?> - $<?= $d['price'] ?>
      </option>
    <?php endforeach; ?>
  </select><br><br>

  <label>Quantity:</label>
  <input type="number" name="quantity" value="<?= $order['quantity'] ?>"><br><br>

  <!-- name="update" is what isset($_POST['update']) checks for at the top -->
  <button type="submit" name="update">Update</button>

  <!-- Cancel goes back without saving anything -->
  <a href="orders.php" class="cancel">Cancel</a>

</form>

</body>
</html>