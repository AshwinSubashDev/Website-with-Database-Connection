<?php
include 'connectdb.php';
include 'functions.php';

$userid = 0;
$from = "";
$to = "";
$errors = array();
$result = null;
$username = "";

if (isset($_GET["userid"])) {
    $userid = (int) $_GET["userid"];
}

if (isset($_GET["from"])) {
    $from = trim($_GET["from"]);
}

if (isset($_GET["to"])) {
    $to = trim($_GET["to"]);
}

if ($from != "" && !valid_date($from)) {
    $errors[] = "The from date is not a valid date.";
}

if ($to != "" && !valid_date($to)) {
    $errors[] = "The to date is not a valid date.";
}

if ($userid > 0 && count($errors) == 0) {
    $namequery = mysqli_query($connection, "SELECT name FROM `user` WHERE user_id = " . $userid);

    if (!$namequery) {
        die("database query failed.");
    }

    $namerow = mysqli_fetch_assoc($namequery);
    mysqli_free_result($namequery);

    if ($namerow) {
        $username = $namerow["name"];

        $query = "SELECT c.title, w.`date` AS watch_date, w.duration, w.completed
                    FROM watches w
                    JOIN content c ON c.content_id = w.content_id
                   WHERE w.user_id = " . $userid;

        if ($from != "") {
            $query = $query . " AND DATE(w.`date`) >= '" . $from . "'";
        }

        if ($to != "") {
            $query = $query . " AND DATE(w.`date`) <= '" . $to . "'";
        }

        $query = $query . " ORDER BY w.`date` DESC";
        $result = mysqli_query($connection, $query);

        if (!$result) {
            die("database query failed.");
        }
    } else {
        $errors[] = "That user does not exist.";
    }
}

$pagetitle = "History";
$mainclass = "three-across";
include 'header.php';
?>
      <section>
        <header>
          <h3>View History</h3>
        </header>
        <form method="get" action="history.php">
          <label for="userid">User</label>
<?php
$selectname = "userid";
$selecteduser = $userid;
include 'userlist.php';
?>
          <label for="from">From date</label>
          <input id="from" name="from" type="date" value="<?php echo htmlspecialchars($from); ?>">
          <label for="to">To date</label>
          <input id="to" name="to" type="date" value="<?php echo htmlspecialchars($to); ?>">
          <button type="submit">Show history</button>
        </form>
      </section>
      <section>
        <header>
          <h3>Add Viewing Event</h3>
        </header>
        <form method="post" action="watch_insert.php">
          <label for="user_id">User</label>
<?php
$selectname = "user_id";
include 'userlist.php';
?>
          <label for="content_id">Content</label>
<?php
$selectname = "content_id";
include 'contentlist.php';
?>
          <label for="date">Watch date</label>
          <input id="date" name="date" type="date" required>
          <label for="dur">Watch duration (minutes)</label>
          <input id="dur" name="dur" type="number" min="1" required>
          <label><input type="checkbox" name="completed" value="1"> Completed</label>
          <button type="submit">Add event</button>
        </form>
      </section>
      <section>
        <header>
          <h3>
            Results
            <?php if ($username != "") { ?>
              for <?php echo htmlspecialchars($username); ?>
            <?php } ?>
          </h3>
        </header>
<?php if (count($errors) > 0) { ?>
        <p class="flash error">
          <?php echo htmlspecialchars(implode(" ", $errors)); ?>
        </p>
<?php } elseif ($result == null) { ?>
        <p>Choose a user and press "Show history".</p>
<?php } else { ?>
        <table>
          <tr>
            <th>Title</th>
            <th>Date</th>
            <th>Minutes watched</th>
            <th>Completed</th>
          </tr>
<?php
    $count = 0;

    while ($row = mysqli_fetch_assoc($result)) {
?>
          <tr>
            <td><?php echo htmlspecialchars($row["title"]); ?></td>
            <td><?php echo $row["watch_date"]; ?></td>
            <td><?php echo $row["duration"]; ?></td>
            <td>
              <?php
              if ($row["completed"]) {
                  echo "Yes";
              } else {
                  echo "No";
              }
              ?>
            </td>
          </tr>
<?php
        $count++;
    }

    mysqli_free_result($result);

    if ($count == 0) {
?>
          <tr>
            <td colspan="4">No viewing events found.</td>
          </tr>
<?php } ?>
        </table>
<?php } ?>
      </section>
<?php
include 'footer.php';
?>
