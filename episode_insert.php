<?php
include 'connectdb.php';
include 'functions.php';

$idtext = trim($_POST["content_id"] ?? "");
$numtext = trim($_POST["num"] ?? "");
$title = trim($_POST["etitle"] ?? "");
$durtext = trim($_POST["dur"] ?? "");
$rdate = trim($_POST["rdate"] ?? "");
$errors = array();
$id = 0;

if (!is_whole($idtext) || !is_whole($numtext) || !is_whole($durtext) || $title == "" || !valid_date($rdate)) {
    $errors[] = "Please fill in every episode field with valid values.";
} else {
    $id = (int) $idtext;
    $num = (int) $numtext;

    $result = mysqli_query($connection, "SELECT content_type FROM content WHERE content_id = " . $id);

    if (!$result) {
        die("database query failed.");
    }

    $content = mysqli_fetch_assoc($result);
    mysqli_free_result($result);

    if (!$content || $content["content_type"] != "TV Series") {
        $errors[] = "Episodes can only be added to an existing TV series.";
    } else {
        $result = mysqli_query($connection, "SELECT episode_number FROM episode WHERE content_id = " . $id . " AND episode_number = " . $num);

        if (!$result) {
            die("database query failed.");
        }

        if (mysqli_num_rows($result) > 0) {
            $errors[] = "Episode " . $num . " already exists for this series.";
        }

        mysqli_free_result($result);
    }
}

$pagetitle = "Add Episode";
include 'header.php';

if (count($errors) > 0) {
    message(implode(" ", $errors), "error");

    if ($id > 0) {
        back_link("content.php?id=" . $id, "Back to the series");
    } else {
        back_link("index.php", "Back to all content");
    }
} else {
    $safetitle = mysqli_real_escape_string($connection, $title);
    $duration = (int) $durtext;

    $query = "INSERT INTO episode (content_id, episode_number, title, duration, release_date)
              VALUES (" . $id . ", " . $num . ", '" . $safetitle . "', " . $duration . ", '" . $rdate . "')";

    if (!mysqli_query($connection, $query)) {
        message("Insert failed: " . mysqli_error($connection), "error");
    } else {
        message("Episode " . $num . " added.");
    }

    back_link("content.php?id=" . $id, "Back to the series");
}

include 'footer.php';
?>
