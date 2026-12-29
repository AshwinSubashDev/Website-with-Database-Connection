<?php
include 'connectdb.php';
include 'functions.php';

$idtext = trim($_POST["content_id"] ?? "");
$title = trim($_POST["title"] ?? "");
$age = trim($_POST["age"] ?? "");
$lang = trim($_POST["lang"] ?? "");
$errors = array();
$id = 0;

if (!is_whole($idtext)) {
    $errors[] = "Unknown content item.";
} else {
    $id = (int) $idtext;
}

if ($title == "" || $age == "" || $lang == "") {
    $errors[] = "Title, age rating and language are required.";
}

$pagetitle = "Edit Content";
include 'header.php';

if (count($errors) > 0) {
    message(implode(" ", $errors), "error");

    if ($id > 0) {
        back_link("content_edit.php?id=" . $id, "Go back to the form");
    } else {
        back_link("index.php", "Back to all content");
    }
} else {
    $safetitle = mysqli_real_escape_string($connection, $title);
    $safeage = mysqli_real_escape_string($connection, $age);
    $safelang = mysqli_real_escape_string($connection, $lang);

    $query = "UPDATE content SET title = '" . $safetitle . "', age_rating = '" . $safeage . "', language = '" . $safelang . "'
              WHERE content_id = " . $id;

    if (!mysqli_query($connection, $query)) {
        message("Update failed: " . mysqli_error($connection), "error");
    } else {
        message("Content updated.");
    }

    back_link("content.php?id=" . $id, "View details");
}

include 'footer.php';
?>
