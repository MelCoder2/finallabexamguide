<?php
require 'config.php'; // brings in $pdo so we can talk to the database

// isset() checks if the Add button was clicked (form was submitted)
if (isset($_POST['add'])) {

    $dname = $_POST['dish_name']; // grabs dish name from the form
    $price = $_POST['price'];     // grabs price from the form
    $cat   = $_POST['category'];  // grabs category from the form

    // prepare() makes a safe SQL statement — the ? marks are placeholders
    // this protects against SQL injection (hackers can't break the query)
    $stmt = $pdo->prepare("INSERT INTO menuitems (dish_name, price, category) VALUES (?, ?, ?)");

    // execute() fills in the ? placeholders with the actual values and runs the query
    $stmt->execute([$dname, $price, $cat]);

    // prints confirmation on the page after adding
    echo "Dish added!<br>";
    echo "DISH: "     . $dname . "<br>";
    echo "PRICE: "    . $price . "<br>";
    echo "CATEGORY: " . $cat   . "<br>";
}
?>

<!DOCTYPE html>
<html>
<head>
  <!-- links the CSS file that styles this page -->
  <link rel="stylesheet" href="Designs_stylesheet/add_dish.css">
</head>
<body>

<!-- NAV BAR — links to all 3 main pages -->
<div class="nav">
  <a href="landing.php">Add Order</a>
  <a href="orders.php">View Orders</a>
  <a href="adddish.php">Add Dish</a>
</div>

<h2>Add Dish</h2>

<!-- method="POST" sends form data hidden in the request body (not in the URL) -->
<form method="POST">

  <label>Dish Name:</label>
  <!-- name="dish_name" must match $_POST['dish_name'] exactly -->
  <input type="text" name="dish_name"><br><br>

  <label>Price:</label>
  <!-- type="number" makes the browser only accept numbers -->
  <input type="number" name="price"><br><br>

  <label>Category:</label>
  <input type="text" name="category"><br><br>

  <!-- name="add" is what isset($_POST['add']) checks for at the top -->
  <button type="submit" name="add">Add Dish</button>

</form>

</body>
</html>