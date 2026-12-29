<?php
include 'connectdb.php';

$sortby = "title";
$direction = "asc";

if (isset($_GET["by"]) && $_GET["by"] == "year") {
    $sortby = "year";
}

if (isset($_GET["dir"]) && $_GET["dir"] == "desc") {
    $direction = "desc";
}

if ($sortby == "year") {
    $column = "release_year";
} else {
    $column = "title";
}

$query = "SELECT content_id, title, content_type, release_year FROM content";
$query = $query . " ORDER BY " . $column . " " . $direction . ", title ASC";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("database query failed.");
}

$pagetitle = "All Content";
include 'header.php';
?>
      <section class="wide">
        <form method="get" action="index.php">
          <label for="by">Sort by</label>
          <select id="by" name="by">
            <option value="title"<?php if ($sortby == "title") { ?> selected<?php } ?>>
              Title
            </option>
            <option value="year"<?php if ($sortby == "year") { ?> selected<?php } ?>>
              Release year
            </option>
          </select>
          <label for="dir">Order</label>
          <select id="dir" name="dir">
            <option value="asc"<?php if ($direction == "asc") { ?> selected<?php } ?>>
              Ascending
            </option>
            <option value="desc"<?php if ($direction == "desc") { ?> selected<?php } ?>>
              Descending
            </option>
          </select>
          <button type="submit">Sort</button>
        </form>
        <table>
          <tr>
            <th>Title</th>
            <th>Type</th>
            <th>Year</th>
            <th>Details</th>
          </tr>
<?php
$count = 0;

while ($row = mysqli_fetch_assoc($result)) {
?>
          <tr>
            <td><?php echo htmlspecialchars($row["title"]); ?></td>
            <td><?php echo htmlspecialchars($row["content_type"]); ?></td>
            <td><?php echo $row["release_year"]; ?></td>
            <td>
              <a href="content.php?id=<?php echo $row["content_id"]; ?>">
                View
              </a>
            </td>
          </tr>
<?php
    $count++;
}

mysqli_free_result($result);

if ($count == 0) {
?>
          <tr>
            <td colspan="4">No content yet.</td>
          </tr>
<?php } ?>
        </table>
      </section>
<?php
include 'footer.php';
?>
