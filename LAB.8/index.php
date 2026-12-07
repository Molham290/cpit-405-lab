<?php
$pageTitle = "PHP Basics";
include "header.php";

// ---------- variables, constants and strings ----------
define("COURSE", "CPIT-405");
$name = "Molham";
$year = 2026;
$gpa = 4.5;
$isStudent = true;

// ---------- arrays ----------
$teams = array("Lakers", "Warriors", "Bulls", "Celtics", "Nuggets");

$ages = array("Molham" => 21, "Ali" => 22, "Sara" => 20); // associative

$players = array(
    array("Nikola Jokic", "Nuggets", 26.4),
    array("Luka Doncic", "Mavericks", 33.9),
    array("Stephen Curry", "Warriors", 26.4),
    array("LeBron James", "Lakers", 25.7)
);

// ---------- functions ----------
function grade($score)
{
    if ($score >= 90) {
        return "A";
    } elseif ($score >= 80) {
        return "B";
    } elseif ($score >= 70) {
        return "C";
    } else {
        return "F";
    }
}

function average($numbers)
{
    return count($numbers) > 0 ? array_sum($numbers) / count($numbers) : 0;
}
?>

<section>
    <h2>1. Variables, constants and data types</h2>
    <?php
    echo "<p>Welcome to " . COURSE . ", my name is $name.</p>";
    echo "<p>Year: $year, GPA: $gpa, student: " . ($isStudent ? "yes" : "no") . "</p>";
    ?>
    <pre><?php var_dump($name, $year, $gpa, $isStudent); ?></pre>
</section>

<section>
    <h2>2. String functions</h2>
    <?php $sentence = "Learning PHP is fun"; ?>
    <ul>
        <li>strlen: <?php echo strlen($sentence); ?></li>
        <li>strrev: <?php echo strrev($sentence); ?></li>
        <li>strpos of "PHP": <?php echo strpos($sentence, "PHP"); ?></li>
        <li>substr from 9: <?php echo substr($sentence, 9); ?></li>
        <li>str_replace: <?php echo str_replace("fun", "awesome", $sentence); ?></li>
        <li>strtoupper: <?php echo strtoupper($sentence); ?></li>
    </ul>
</section>

<section>
    <h2>3. Control statements</h2>
    <p>for loop (1 to 10, even numbers only using continue):
        <?php
        for ($i = 1; $i <= 10; $i++) {
            if ($i % 2 != 0) {
                continue;
            }
            echo $i . " ";
        }
        ?>
    </p>

    <p>while loop countdown:
        <?php
        $count = 5;
        while ($count > 0) {
            echo $count-- . " ";
        }
        echo "Go!";
        ?>
    </p>

    <p>switch on the day:
        <?php
        switch (date("l")) {
            case "Friday":
            case "Saturday":
                echo "It's the weekend.";
                break;
            default:
                echo "Today is " . date("l") . ", a study day.";
        }
        ?>
    </p>

    <p>Grades using a function with if/elseif:
        <?php
        foreach (array(95, 84, 72, 50) as $score) {
            echo "$score = " . grade($score) . " &nbsp; ";
        }
        ?>
    </p>
</section>

<section>
    <h2>4. Arrays</h2>
    <h3>Indexed array with foreach</h3>
    <ul>
        <?php foreach ($teams as $team) { echo "<li>$team</li>"; } ?>
    </ul>

    <h3>Associative array</h3>
    <ul>
        <?php foreach ($ages as $person => $age) { echo "<li>$person is $age years old</li>"; } ?>
    </ul>

    <h3>Multidimensional array in a table</h3>
    <table>
        <tr><th>Player</th><th>Team</th><th>PPG</th></tr>
        <?php
        $points = array();
        foreach ($players as $player) {
            echo "<tr><td>$player[0]</td><td>$player[1]</td><td>$player[2]</td></tr>";
            $points[] = $player[2];
        }
        ?>
    </table>
    <p>Average PPG: <?php echo number_format(average($points), 1); ?></p>
    <?php sort($teams); ?>
    <p>Teams sorted: <?php echo implode(", ", $teams); ?></p>
</section>

<section>
    <h2>5. Superglobals ($_SERVER)</h2>
    <ul>
        <li>Server name: <?php echo $_SERVER["SERVER_NAME"]; ?></li>
        <li>Request method: <?php echo $_SERVER["REQUEST_METHOD"]; ?></li>
        <li>Script: <?php echo $_SERVER["PHP_SELF"]; ?></li>
        <li>Operating system: <?php echo PHP_OS_FAMILY; ?></li>
    </ul>
</section>

<?php include "footer.php"; ?>
