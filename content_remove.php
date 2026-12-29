<?php
include 'connectdb.php';
include 'functions.php';

$idtext = trim($_POST["content_id"] ?? "");

$pagetitle = "Delete Content";
include 'header.php';

if ($_SERVER["REQUEST_METHOD"] != "POST" || !is_whole($idtext)) {
    message("Nothing was deleted. Use the delete page to confirm a deletion.", "warn");
    back_link("index.php", "Back to all content");
} else {
    $id = (int) $idtext;
    $result = mysqli_query($connection, "SELECT title FROM content WHERE content_id = " . $id);

    if (!$result) {
        die("database query failed.");
    }

    $content = mysqli_fetch_assoc($result);
    mysqli_free_result($result);

    if (!$content) {
        message("That content item does not exist.", "error");
        back_link("index.php", "Back to all content");
    } else {
        mysqli_begin_transaction($connection);

        $first = mysqli_query($connection, "DELETE FROM episode WHERE content_id = " . $id);
        $second = mysqli_query($connection, "DELETE FROM content WHERE content_id = " . $id);

        if ($first && $second) {
            mysqli_commit($connection);
            message('"' . $content["title"] . '" was permanently deleted.');
            back_link("index.php", "Back to all content");
        } else {
            $error = mysqli_error($connection);
            mysqli_rollback($connection);
            message("Could not delete this item: " . $error, "error");
            back_link("content.php?id=" . $id, "Back to details");
        }
    }
}

include 'footer.php';
?>
