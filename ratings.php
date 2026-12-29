<?php
include 'connectdb.php';

$query = "SELECT u.name AS user_name, c.title, r.score, r.`date` AS rate_date
            FROM rates r
            JOIN `user` u ON u.user_id = r.user_id
            JOIN content c ON c.content_id = r.content_id
           ORDER BY c.title, u.name";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("database query failed.");
}

$pagetitle = "Ratings";
include 'header.php';
?>
      <section>
        <header>
          <h3>Rate a Title</h3>
        </header>
        <form method="post" action="rating_save.php">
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
          <label for="score">Score (1 to 5)</label>
          <input id="score" name="score" type="number" min="1" max="5" required>
          <button type="submit">Save rating</button>
        </form>
        <p>If this user has already rated the title, the old score is replaced.</p>
      </section>
      <section>
        <header>
          <h3>Existing Ratings</h3>
        </header>
        <table>
          <tr>
            <th>Title</th>
            <th>User</th>
            <th>Score</th>
            <th>Date</th>
          </tr>
<?php
$count = 0;

while ($row = mysqli_fetch_assoc($result)) {
?>
          <tr>
            <td><?php echo htmlspecialchars($row["title"]); ?></td>
            <td><?php echo htmlspecialchars($row["user_name"]); ?></td>
            <td><?php echo $row["score"]; ?></td>
            <td><?php echo $row["rate_date"]; ?></td>
          </tr>
<?php
    $count++;
}

mysqli_free_result($result);

if ($count == 0) {
?>
          <tr>
            <td colspan="4">No ratings yet.</td>
          </tr>
<?php } ?>
        </table>
      </section>
<?php
include 'footer.php';
?>
