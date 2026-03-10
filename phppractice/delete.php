<?php
require 'config.php'; // brings in $pdo so we can talk to the database

// isset() checks if 'delete' exists in the URL — e.g. delete.php?delete=5
// this prevents the delete from running if someone just visits the page directly
if (isset($_GET['delete'])) {

    // $_GET reads values from the URL (the ?delete=5 part)
    $id = $_GET['delete']; // grabs the order_id from the URL

    // DELETE removes the row where order_id matches
    // using a prepared statement so the id can't be manipulated maliciously
    $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt->execute([$id]); // runs the delete with the actual id

    // redirect back to orders page after deleting
    // header() tells the browser to go to a different URL
    header("Location: orders.php");
}
?>