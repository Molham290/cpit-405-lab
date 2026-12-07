<?php
$pageTitle = "MariaDB Databases";
require_once "db.php";
include "header.php";

// connect to the server without a database name, then list them all
$conn = db_connection();
$stmt = $conn->prepare("SHOW DATABASES");
$stmt->execute();
$databases = $stmt->fetchAll(PDO::FETCH_COLUMN);

$version = $conn->query("SELECT VERSION()")->fetchColumn();
?>

<section>
    <h2>Available databases</h2>
    <p class="success">Connected successfully to <?php echo htmlspecialchars($version); ?>
        as <code><?php echo DB_USER; ?>@<?php echo DB_HOST; ?></code></p>

    <table>
        <tr><th>#</th><th>Database name</th></tr>
        <?php foreach ($databases as $i => $db) { ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td><?php echo htmlspecialchars($db); ?></td>
            </tr>
        <?php } ?>
    </table>
    <p>Total: <?php echo count($databases); ?> databases.</p>
</section>

<?php include "footer.php"; ?>
