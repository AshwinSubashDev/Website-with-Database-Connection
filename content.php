<?php
include 'connectdb.php';
include 'functions.php';

$id = 0;

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

$query = "SELECT c.*,
                 (SELECT AVG(score) FROM rates WHERE content_id = c.content_id) AS avg_score,
                 (SELECT COUNT(*) FROM watches WHERE content_id = c.content_id) AS views
            FROM content c
           WHERE c.content_id = " . $id;
$result = mysqli_query($connection, $query);

if (!$result) {
    die("database query failed.");
}

$details = mysqli_fetch_assoc($result);
mysqli_free_result($result);

if (!$details) {
    $pagetitle = "Not Found";
    include 'header.php';
    message("That content item does not exist.", "error");
    back_link("index.php", "Back to all content");
    include 'footer.php';
    exit;
}

if ($details["avg_score"] == null) {
    $average = "No ratings yet";
} else {
    $average = number_format((float) $details["avg_score"], 2);
}

$pagetitle = $details["title"];
include 'header.php';
?>
      <section>
        <header>
          <h3>Details</h3>
        </header>
        <p>
          Title: <?php echo htmlspecialchars($details["title"]); ?>
        </p>
        <p>
          Type: <?php echo htmlspecialchars($details["content_type"]); ?>
        </p>
        <p>
          Release year: <?php echo $details["release_year"]; ?>
        </p>
        <p>
          Age rating: <?php echo htmlspecialchars($details["age_rating"]); ?>
        </p>
        <p>
          Language: <?php echo htmlspecialchars($details["language"]); ?>
        </p>
<?php if ($details["content_type"] == "Movie") { ?>
        <p>
          Duration: <?php echo $details["duration"]; ?> minutes
        </p>
<?php } ?>
        <p>
          Average rating: <?php echo $average; ?>
        </p>
        <p>
          Total views: <?php echo $details["views"]; ?>
        </p>
        <p>
          <a href="content_edit.php?id=<?php echo $id; ?>">
            Edit
          </a>
          |
          <a href="content_delete.php?id=<?php echo $id; ?>">
            Delete
          </a>
        </p>
      </section>
<?php
if ($details["content_type"] == "TV Series") {
    $query = "SELECT episode_number, title, duration, release_date
                FROM episode
               WHERE content_id = " . $id . "
               ORDER BY episode_number";
    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("database query failed.");
    }

    $count = 0;
?>
      <section>
        <header>
          <h3>Episodes</h3>
        </header>
        <table>
          <tr>
            <th>#</th>
            <th>Title</th>
            <th>Minutes</th>
            <th>Released</th>
          </tr>
<?php
while ($row = mysqli_fetch_assoc($result)) {
?>
          <tr>
            <td><?php echo $row["episode_number"]; ?></td>
            <td><?php echo htmlspecialchars($row["title"]); ?></td>
            <td><?php echo $row["duration"]; ?></td>
            <td><?php echo $row["release_date"]; ?></td>
          </tr>
<?php
    $count++;
}

mysqli_free_result($result);

if ($count == 0) {
?>
          <tr>
            <td colspan="4">No episodes yet.</td>
          </tr>
<?php } ?>
        </table>
      </section>
      <section>
        <header>
          <h3>Add Episode</h3>
        </header>
        <form method="post" action="episode_insert.php">
          <input
            type="hidden"
            name="content_id"
            value="<?php echo $id; ?>"
          >
          <label for="num">Episode number</label>
          <input id="num" name="num" type="number" min="1" required>
          <label for="etitle">Episode title</label>
          <input id="etitle" name="etitle" type="text" required>
          <label for="dur">Duration (minutes)</label>
          <input id="dur" name="dur" type="number" min="1" required>
          <label for="rdate">Release date</label>
          <input id="rdate" name="rdate" type="date" required>
          <button type="submit">Add episode</button>
        </form>
      </section>
<?php
}

include 'footer.php';
?>
