<?php
require_once "../db.php";
require_once "parts.php";

$errors = array();
$success = "";
// old values so the form keeps what the user typed when there is an error
$old = $_POST;

function old($key, $default = "")
{
    return htmlspecialchars($GLOBALS["old"][$key] ?? $default);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // ---------- validation ----------
    $fullname = trim($_POST["fullname"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $city = $_POST["city"] ?? "";
    $make = $_POST["make"] ?? "";
    $year = $_POST["year"] ?? "";
    $delivery = $_POST["delivery"] ?? "";
    $payment = $_POST["payment"] ?? "";
    $date = $_POST["date"] ?? "";
    $notes = trim($_POST["notes"] ?? "");
    $install = isset($_POST["install"]) ? 1 : 0;

    if ($fullname === "" || strlen($fullname) > 60) {
        $errors[] = "Full name is required (max 60 characters).";
    }
    if (!preg_match("/^05[0-9]{8}$/", $phone)) {
        $errors[] = "Phone must start with 05 and have 10 digits.";
    }
    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email address is not valid.";
    }
    if (!array_key_exists($city, CITIES)) {
        $errors[] = "Please choose a city.";
    }
    if (!array_key_exists($make, MAKES)) {
        $errors[] = "Please choose a car make.";
    }
    if (filter_var($year, FILTER_VALIDATE_INT, array("options" => array("min_range" => 1990, "max_range" => 2027))) === false) {
        $errors[] = "Model year must be between 1990 and 2027.";
    }
    if ($delivery !== "pickup" && $delivery !== "home") {
        $errors[] = "Please choose a delivery method.";
    }
    if (!array_key_exists($payment, PAYMENTS)) {
        $errors[] = "Please choose a payment method.";
    }
    if ($date !== "" && !DateTime::createFromFormat("Y-m-d", $date)) {
        $errors[] = "Delivery date is not valid.";
    }
    if (strlen($notes) > 255) {
        $errors[] = "Notes can't be longer than 255 characters.";
    }

    // quantities + total calculated here, not in the browser
    $quantities = array();
    $total = 0;
    foreach (PARTS as $key => $part) {
        $qty = filter_var($_POST[$key] ?? 0, FILTER_VALIDATE_INT, array("options" => array("min_range" => 0, "max_range" => $part["max"])));
        if ($qty === false) {
            $errors[] = $part["label"] . " quantity must be between 0 and " . $part["max"] . ".";
            $qty = 0;
        }
        $quantities[$key] = $qty;
        $total += $qty * $part["price"];
    }
    if ($total === 0) {
        $errors[] = "Please order at least one part.";
    }
    if ($delivery === "home") {
        $total += DELIVERY_FEE;
    }

    // ---------- insert with a prepared statement ----------
    if (count($errors) === 0) {
        $conn = db_connection("autoparts_db");
        $sql = "INSERT INTO orders (fullname, phone, email, city, car_make, car_year,
                    tires, oil, sparkplugs, brakepads, battery,
                    delivery, payment, delivery_date, notes, installation, total, created_at)
                VALUES (:fullname, :phone, :email, :city, :make, :year,
                    :tires, :oil, :sparkplugs, :brakepads, :battery,
                    :delivery, :payment, :date, :notes, :install, :total, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue("fullname", $fullname, PDO::PARAM_STR);
        $stmt->bindValue("phone", $phone, PDO::PARAM_STR);
        $stmt->bindValue("email", $email === "" ? null : $email, $email === "" ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue("city", $city, PDO::PARAM_STR);
        $stmt->bindValue("make", $make, PDO::PARAM_STR);
        $stmt->bindValue("year", (int)$year, PDO::PARAM_INT);
        foreach ($quantities as $key => $qty) {
            $stmt->bindValue($key, $qty, PDO::PARAM_INT);
        }
        $stmt->bindValue("delivery", $delivery, PDO::PARAM_STR);
        $stmt->bindValue("payment", $payment, PDO::PARAM_STR);
        $stmt->bindValue("date", $date === "" ? null : $date, $date === "" ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue("notes", $notes, PDO::PARAM_STR);
        $stmt->bindValue("install", $install, PDO::PARAM_INT);
        $stmt->bindValue("total", $total);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            $success = "Order #" . $conn->lastInsertId() . " saved. Total: " . number_format($total, 2) . " SAR.";
            $old = array(); // empty the form after a successful order
        } else {
            $errors[] = "Error: failed to save the order.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>LAB.8 HW - Auto Parts Order | Molham Waleed</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header>
      <h1>Molham's Auto Parts</h1>
      <p>LAB.8 Homework &mdash; the LAB.4 order form converted to PHP + MariaDB</p>
      <nav>
        <a href="order.php">New order</a>
        <a href="orders.php">All orders</a>
        <a href="../index.php">Back to LAB.8</a>
      </nav>
    </header>

    <?php if ($success !== "") { ?>
      <div class="success"><?php echo $success; ?> <a href="orders.php">View all orders</a></div>
    <?php } ?>

    <?php if (count($errors) > 0) { ?>
      <div class="error">
        <ul><?php foreach ($errors as $error) { echo "<li>" . htmlspecialchars($error) . "</li>"; } ?></ul>
      </div>
    <?php } ?>

    <form action="order.php" method="post">
      <fieldset>
        <legend>Customer information</legend>

        <label for="fullname">Full name</label>
        <input type="text" id="fullname" name="fullname" value="<?php echo old("fullname"); ?>" maxlength="60" required />

        <label for="phone">Phone number</label>
        <input type="tel" id="phone" name="phone" value="<?php echo old("phone"); ?>" placeholder="05XXXXXXXX" pattern="05[0-9]{8}" required />

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo old("email"); ?>" placeholder="you@example.com" />

        <label for="city">City</label>
        <select id="city" name="city" required>
          <option value="">-- Choose your city --</option>
          <?php foreach (CITIES as $value => $label) {
            $selected = old("city") === $value ? "selected" : "";
            echo "<option value=\"$value\" $selected>$label</option>";
          } ?>
        </select>
      </fieldset>

      <fieldset>
        <legend>Car details</legend>

        <label for="make">Car make</label>
        <select id="make" name="make" required>
          <option value="">-- Choose a make --</option>
          <?php foreach (MAKES as $value => $label) {
            $selected = old("make") === $value ? "selected" : "";
            echo "<option value=\"$value\" $selected>$label</option>";
          } ?>
        </select>

        <label for="year">Model year</label>
        <input type="number" id="year" name="year" value="<?php echo old("year"); ?>" min="1990" max="2027" placeholder="2020" required />
      </fieldset>

      <fieldset>
        <legend>Parts</legend>
        <p class="hint">Enter how many you need of each part. Leave 0 for the ones you don't want.</p>

        <table>
          <tr>
            <th>Part</th>
            <th>Price (SAR)</th>
            <th>Quantity</th>
          </tr>
          <?php foreach (PARTS as $key => $part) { ?>
            <tr>
              <td><label for="<?php echo $key; ?>"><?php echo $part["label"]; ?></label></td>
              <td><?php echo $part["price"]; ?></td>
              <td><input type="number" id="<?php echo $key; ?>" name="<?php echo $key; ?>" min="0" max="<?php echo $part["max"]; ?>" value="<?php echo old($key, "0"); ?>" /></td>
            </tr>
          <?php } ?>
        </table>
      </fieldset>

      <fieldset>
        <legend>Delivery &amp; payment</legend>

        <p class="group-title">Delivery method</p>
        <div class="choices">
          <input type="radio" id="pickup" name="delivery" value="pickup" <?php echo old("delivery") === "pickup" ? "checked" : ""; ?> required />
          <label for="pickup">Pick up from store</label>
          <input type="radio" id="home" name="delivery" value="home" <?php echo old("delivery") === "home" ? "checked" : ""; ?> />
          <label for="home">Home delivery (+<?php echo DELIVERY_FEE; ?> SAR)</label>
        </div>

        <label for="payment">Payment method</label>
        <select id="payment" name="payment">
          <?php foreach (PAYMENTS as $value => $label) {
            $selected = old("payment") === $value ? "selected" : "";
            echo "<option value=\"$value\" $selected>$label</option>";
          } ?>
        </select>

        <label for="date">Preferred delivery date</label>
        <input type="date" id="date" name="date" value="<?php echo old("date"); ?>" />

        <label for="notes">Notes</label>
        <textarea id="notes" name="notes" rows="4" maxlength="255" placeholder="Part numbers, car color, anything we should know..."><?php echo old("notes"); ?></textarea>

        <div class="choices">
          <input type="checkbox" id="install" name="install" value="yes" <?php echo isset($old["install"]) ? "checked" : ""; ?> />
          <label for="install">I need installation at the workshop</label>
        </div>
      </fieldset>

      <div class="buttons">
        <input type="submit" value="Place order" />
        <input type="reset" value="Clear form" />
      </div>
    </form>

    <footer>
      <p>&copy; 2026 Molham Waleed &mdash; CPIT-405</p>
    </footer>
  </body>
</html>
