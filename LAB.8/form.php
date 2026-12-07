<?php
$pageTitle = "Form Handling";

$errors = array();
$name = $email = $age = $team = "";
$submitted = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // server-side validation, never trust the browser
    $name = trim($_POST["name"] ?? "");
    $email = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $age = trim($_POST["age"] ?? "");
    $team = $_POST["team"] ?? "";

    if ($name === "") {
        $errors[] = "Name is required.";
    } elseif (!preg_match("/^[a-zA-Z\x{0600}-\x{06FF} ]{2,40}$/u", $name)) {
        $errors[] = "Name can only contain letters and spaces (2-40 characters).";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (filter_var($age, FILTER_VALIDATE_INT, array("options" => array("min_range" => 10, "max_range" => 100))) === false) {
        $errors[] = "Age must be a whole number between 10 and 100.";
    }

    $allowedTeams = array("Ittihad", "Ahli", "Hilal", "Nassr", "Other");
    if (!in_array($team, $allowedTeams)) {
        $errors[] = "Please choose a team from the list.";
    }

    $submitted = count($errors) === 0;
}

include "header.php";
?>

<section>
    <h2>Fan registration form (POST to the same page)</h2>

    <?php if ($submitted) { ?>
        <div class="success">
            <p>Thank you, <strong><?php echo htmlspecialchars($name); ?></strong>, for signing up!</p>
            <p>Email: <?php echo htmlspecialchars($email); ?> &mdash; Age: <?php echo (int)$age; ?> &mdash; Team: <?php echo htmlspecialchars($team); ?></p>
        </div>
    <?php } ?>

    <?php if (count($errors) > 0) { ?>
        <ul class="error">
            <?php foreach ($errors as $error) { echo "<li>$error</li>"; } ?>
        </ul>
    <?php } ?>

    <!-- novalidate so we can see the PHP validation working -->
    <form action="form.php" method="post" novalidate>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">

        <label for="age">Age</label>
        <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($age); ?>">

        <label for="team">Favorite team</label>
        <select id="team" name="team">
            <option value="">-- choose --</option>
            <?php
            foreach (array("Ittihad", "Ahli", "Hilal", "Nassr", "Other") as $option) {
                $selected = $option === $team ? "selected" : "";
                echo "<option value='$option' $selected>$option</option>";
            }
            ?>
        </select>

        <input type="submit" value="Sign up">
    </form>
</section>

<section>
    <h2>Same form with GET</h2>
    <form action="form.php" method="get">
        <label for="q">Search word</label>
        <input type="text" id="q" name="q" value="<?php echo htmlspecialchars($_GET["q"] ?? ""); ?>">
        <input type="submit" value="Send with GET">
    </form>
    <?php if (isset($_GET["q"])) { ?>
        <p>You searched for: <strong><?php echo htmlspecialchars($_GET["q"]); ?></strong>
            (look at the URL, the value is in the query string)</p>
    <?php } ?>
</section>

<?php include "footer.php"; ?>
