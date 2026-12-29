<?php
include 'connectdb.php';
include 'functions.php';

$id = 0;

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

$result = mysqli_query($connection, "SELECT title FROM content WHERE content_id = " . $id);

if (!$result) {
    die("database query failed.");
}

$content = mysqli_fetch_assoc($result);
mysqli_free_result($result);

if (!$content) {
    $pagetitle = "Not Found";
    include 'header.php';
    message("That content item does not exist.", "error");
    back_link("index.php", "Back to all content");
    include 'footer.php';
    exit;
}

$query = "SELECT (SELECT COUNT(*) FROM watches WHERE content_id = " . $id . ") AS watches,
                 (SELECT COUNT(*) FROM rates WHERE content_id = " . $id . ") AS ratings,
                 (SELECT COUNT(*) FROM episode WHERE content_id = " . $id . ") AS episodes";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("database query failed.");
}

$counts = mysqli_fetch_assoc($result);
mysqli_free_result($result);

$pagetitle = "Delete Content";
include 'header.php';
?>
      <section>
        <header>
          <h3>Are you sure?</h3>
        </header>
        <p>
          You are about to permanently delete <strong><?php echo htmlspecialchars($content["title"]); ?></strong>.
          This also deletes its <?php echo $counts["watches"]; ?> viewing event(s),
          <?php echo $counts["ratings"]; ?> rating(s) and <?php echo $counts["episodes"]; ?> episode(s).
          This cannot be undone.
        </p>
        <form method="post" action="content_remove.php">
          <input type="hidden" name="content_id" value="<?php echo $id; ?>">
          <button type="submit" class="danger">Yes, delete permanently</button>
          <a class="btn" href="content.php?id=<?php echo $id; ?>">Cancel</a>
        </form>
      </section>
<?php
include 'footer.php';
?>
