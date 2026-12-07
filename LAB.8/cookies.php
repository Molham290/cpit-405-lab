<?php
// setcookie() sends an HTTP header, so it must run before any HTML
$pageTitle = "Cookies";
$message = "";

if (isset($_POST["save"])) {
    $theme = $_POST["theme"] === "dark" ? "dark" : "light";
    $team = trim($_POST["team"] ?? "");

    setcookie("theme", $theme, time() + (86400 * 30), "/"); // 30 days
    setcookie("favorite_team", $team, time() + (86400 * 30), "/");

    // $_COOKIE only gets the new values on the next request, so update it for this page too
    $_COOKIE["theme"] = $theme;
    $_COOKIE["favorite_team"] = $team;
    $message = "Preferences saved for 30 days.";
}

if (isset($_POST["delete"])) {
    // deleting = setting the expiry time in the past
    setcookie("theme", "", time() - 3600, "/");
    setcookie("favorite_team", "", time() - 3600, "/");
    unset($_COOKIE["theme"], $_COOKIE["favorite_team"]);
    $message = "Cookies deleted.";
}

// count visits with a cookie (stored in the browser, unlike the session counter)
$visits = isset($_COOKIE["visits"]) ? (int)$_COOKIE["visits"] + 1 : 1;
setcookie("visits", $visits, time() + (86400 * 365), "/");

include "header.php";
?>

<section>
    <h2>Cookie example</h2>
    <p>You visited this page <strong><?php echo $visits; ?></strong> time(s). This number is kept in a
        cookie, so it survives closing the browser.</p>

    <?php if ($message !== "") { echo "<p class='success'>$message</p>"; } ?>

    <?php if (isset($_COOKIE["favorite_team"]) && $_COOKIE["favorite_team"] !== "") { ?>
        <p>Your favorite team from the cookie: <strong><?php echo htmlspecialchars($_COOKIE["favorite_team"]); ?></strong></p>
    <?php } else { ?>
        <p>'favorite_team' cookie is not set.</p>
    <?php } ?>

    <form method="post">
        <label for="team">Favorite team</label>
        <input type="text" id="team" name="team" value="<?php echo htmlspecialchars($_COOKIE["favorite_team"] ?? ""); ?>">

        <label for="theme">Theme</label>
        <select id="theme" name="theme">
            <option value="light">Light</option>
            <option value="dark" <?php echo ($_COOKIE["theme"] ?? "") === "dark" ? "selected" : ""; ?>>Dark</option>
        </select>

        <input type="submit" name="save" value="Save in cookies">
        <input type="submit" name="delete" value="Delete cookies">
    </form>

    <h3>What is inside $_COOKIE</h3>
    <pre><?php echo htmlspecialchars(print_r($_COOKIE, true)); ?></pre>
</section>

<?php include "footer.php"; ?>
