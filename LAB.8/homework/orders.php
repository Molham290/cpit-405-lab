<?php
require_once "../db.php";
require_once "parts.php";

$conn = db_connection("autoparts_db");
$message = "";

// delete an order (POST so it can't happen by just opening a link)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = :id_value");
    $stmt->bindValue("id_value", (int)$_POST["delete_id"], PDO::PARAM_INT);
    $stmt->execute();
    $message = $stmt->rowCount() == 1 ? "Order deleted." : "Order not found.";
}

$stmt = $conn->prepare("SELECT * FROM orders ORDER BY created_at DESC");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$grandTotal = 0;
foreach ($orders as $order) {
    $grandTotal += $order["total"];
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>LAB.8 HW - All Orders | Molham Waleed</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header>
      <h1>Molham's Auto Parts</h1>
      <p>All orders saved in the <code>autoparts_db.orders</code> table</p>
      <nav>
        <a href="order.php">New order</a>
        <a href="orders.php">All orders</a>
        <a href="../index.php">Back to LAB.8</a>
      </nav>
    </header>

    <?php if ($message !== "") { echo "<div class='success'>$message</div>"; } ?>

    <section class="orders">
      <h2><?php echo count($orders); ?> order(s) &mdash; <?php echo number_format($grandTotal, 2); ?> SAR in total</h2>

      <?php if (count($orders) === 0) { ?>
        <p>No orders yet. <a href="order.php">Place the first one</a>.</p>
      <?php } else { ?>
        <table>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Phone</th>
            <th>City</th>
            <th>Car</th>
            <th>Parts</th>
            <th>Delivery</th>
            <th>Payment</th>
            <th>Total (SAR)</th>
            <th>Date</th>
            <th></th>
          </tr>
          <?php foreach ($orders as $order) {
            // build "2 x Tires, 1 x Battery" from the quantity columns
            $items = array();
            foreach (PARTS as $key => $part) {
              if ($order[$key] > 0) {
                $items[] = $order[$key] . " x " . $part["label"];
              }
            }
          ?>
            <tr>
              <td><?php echo $order["id"]; ?></td>
              <td><?php echo htmlspecialchars($order["fullname"]); ?></td>
              <td><?php echo htmlspecialchars($order["phone"]); ?></td>
              <td><?php echo CITIES[$order["city"]] ?? htmlspecialchars($order["city"]); ?></td>
              <td><?php echo (MAKES[$order["car_make"]] ?? htmlspecialchars($order["car_make"])) . " " . $order["car_year"]; ?></td>
              <td><?php echo implode(", ", $items); ?><?php echo $order["installation"] ? " + install" : ""; ?></td>
              <td><?php echo $order["delivery"] === "home" ? "Home" : "Pickup"; ?></td>
              <td><?php echo PAYMENTS[$order["payment"]] ?? htmlspecialchars($order["payment"]); ?></td>
              <td><?php echo number_format($order["total"], 2); ?></td>
              <td><?php echo date("Y-m-d H:i", strtotime($order["created_at"])); ?></td>
              <td>
                <form method="post" onsubmit="return confirm('Delete order #<?php echo $order["id"]; ?>?');">
                  <input type="hidden" name="delete_id" value="<?php echo $order["id"]; ?>" />
                  <button type="submit" class="delete-btn">Delete</button>
                </form>
              </td>
            </tr>
          <?php } ?>
        </table>
      <?php } ?>
    </section>
  </body>
</html>
