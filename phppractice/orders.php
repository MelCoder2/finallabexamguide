<?php
require 'config.php'; // brings in $pdo so we can talk to the database

// JOIN query — pulls data from 3 tables at once so we don't have to query them separately
// o = orders table, c = customers table, m = menuitems table (aliases to keep it short)
// JOIN customers ON customer_id — links order to the right customer
// JOIN menuitems ON item_id    — links order to the right dish
$orders = $pdo->query("
    SELECT o.order_id, o.quantity, o.order_date,
           c.first_name, c.last_name,
           m.dish_name, m.price
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    JOIN menuitems m ON o.item_id = m.item_id
")->fetchAll(PDO::FETCH_ASSOC); // fetchAll returns all rows as an array
?>

<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="Designs_stylesheet/order_style.css">
</head>
<body>

<!-- NAV BAR — links to all 3 main pages -->
<div class="nav">
  <a href="landing.php">Add Order</a>
  <a href="orders.php">View Orders</a>
  <a href="adddish.php">Add Dish</a>
</div>

<h2>Orders</h2>

<table>
  <tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Dish</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Order Date</th>
    <th>Action</th>
  </tr>

  <!-- loop through each order row from the database -->
  <?php foreach ($orders as $row): ?>
  <tr>
    <td><?= $row['order_id'] ?></td>

    <!-- concatenate first and last name with a space in between -->
    <td><?= $row['first_name'] . ' ' . $row['last_name'] ?></td>

    <td><?= $row['dish_name'] ?></td>
    <td>$<?= $row['price'] ?></td>
    <td><?= $row['quantity'] ?></td>

    <!-- total is calculated in PHP: price x quantity (not stored in DB) -->
    <td>$<?= $row['price'] * $row['quantity'] ?></td>

    <td><?= $row['order_date'] ?></td>
    <td>
      <!-- passes order_id in the URL so edit.php knows which order to load -->
      <a href="edit.php?id=<?= $row['order_id'] ?>" class="edit">Edit</a> |

      <!-- confirm() pops up a browser dialog before deleting -->
      <!-- passes order_id in URL so delete.php knows which one to remove -->
      <a href="delete.php?delete=<?= $row['order_id'] ?>" class="del" onclick="return confirm('Delete?')">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>

</table>

</body>
</html>