<?php
include 'connectdb.php';
include 'functions.php';

$id = 0;

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

$result = mysqli_query($connection, "SELECT * FROM content WHERE content_id = " . $id);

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

$pagetitle = "Edit Content";
include 'header.php';
?>
      <section>
        <header>
          <h3>Edit <?php echo htmlspecialchars($content["title"]); ?></h3>
        </header>
        <form method="post" action="content_update.php">
          <input type="hidden" name="content_id" value="<?php echo $id; ?>">
          <label>Content ID (cannot be changed)</label>
          <input value="<?php echo $id; ?>" disabled>
          <label for="title">Title</label>
          <input
            id="title"
            name="title"
            type="text"
            value="<?php echo htmlspecialchars($content["title"]); ?>"
            required
          >
          <label for="age">Age rating</label>
          <input
            id="age"
            name="age"
            type="text"
            value="<?php echo htmlspecialchars($content["age_rating"]); ?>"
            required
          >
          <label for="lang">Language</label>
          <input
            id="lang"
            name="lang"
            type="text"
            value="<?php echo htmlspecialchars($content["language"]); ?>"
            required
          >
          <button type="submit">Save</button>
        </form>
        <p>
          <a href="content.php?id=<?php echo $id; ?>">Back to details</a>
        </p>
      </section>
<?php
include 'footer.php';
?>
