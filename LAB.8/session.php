<?php
// session_start must come before any HTML output
session_start();
$pageTitle = "Sessions";

if (isset($_POST["login"]) && trim($_POST["username"]) !== "") {
    $_SESSION["username"] = trim($_POST["username"]);
    $_SESSION["login_time"] = date("H:i:s");
}

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();
    header("Location: session.php"); // reload so the page shows the logged out state
    exit;
}

// count how many times this page was opened in the current session
$_SESSION["views"] = ($_SESSION["views"] ?? 0) + 1;

include "header.php";
?>

<section>
    <h2>Session example</h2>
    <p>Session ID: <code><?php echo session_id(); ?></code></p>
    <p>You opened this page <strong><?php echo $_SESSION["views"]; ?></strong> time(s) in this session.
        Refresh to see it go up.</p>

    <?php if (isset($_SESSION["username"])) { ?>
        <div class="success">
            <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>!
                You logged in at <?php echo $_SESSION["login_time"]; ?>.</p>
            <p>Open any other page and come back, the name stays because it is saved on the server.</p>
        </div>
        <form method="post">
            <input type="submit" name="logout" value="Log out (session_destroy)">
        </form>
    <?php } else { ?>
        <form method="post">
            <label for="username">Your name</label>
            <input type="text" id="username" name="username" required>
            <input type="submit" name="login" value="Log in">
        </form>
    <?php } ?>

    <h3>What is inside $_SESSION</h3>
    <pre><?php echo htmlspecialchars(print_r($_SESSION, true)); ?></pre>
</section>

<?php include "footer.php"; ?>
