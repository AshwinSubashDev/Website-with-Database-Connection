<?php
include 'connectdb.php';
include 'functions.php';

$idtext = trim($_POST["id"] ?? "");
$title = trim($_POST["title"] ?? "");
$yeartext = trim($_POST["year"] ?? "");
$age = trim($_POST["age"] ?? "");
$lang = trim($_POST["lang"] ?? "");
$type = $_POST["type"] ?? "";
$durtext = trim($_POST["dur"] ?? "");
$errors = array();

if (!is_whole($idtext)) {
    $errors[] = "Content ID must be a positive whole number.";
}

if ($title == "" || $age == "" || $lang == "") {
    $errors[] = "Title, age rating and language are required.";
}

if (!is_whole($yeartext) || $yeartext < 1888 || $yeartext > 2100) {
    $errors[] = "Release year must be a valid year.";
}

if ($type != "Movie" && $type != "TV Series") {
    $errors[] = "Choose Movie or TV Series.";
}

if ($type == "Movie" && !is_whole($durtext)) {
    $errors[] = "A movie needs a duration in minutes.";
}

if (count($errors) == 0) {
    $id = (int) $idtext;
    $result = mysqli_query($connection, "SELECT content_id FROM content WHERE content_id = " . $id);

    if (!$result) {
        die("database query failed.");
    }

    if (mysqli_num_rows($result) > 0) {
        $errors[] = "Content ID " . $id . " already exists. Choose a different ID.";
    }

    mysqli_free_result($result);
}

$pagetitle = "Add";
include 'header.php';

if (count($errors) > 0) {
    message(implode(" ", $errors), "error");
    back_link("content_add.php", "Go back to the form");
} else {
    $year = (int) $yeartext;
    $safetitle = mysqli_real_escape_string($connection, $title);
    $safeage = mysqli_real_escape_string($connection, $age);
    $safelang = mysqli_real_escape_string($connection, $lang);

    if ($type == "Movie") {
        $duration = (int) $durtext;
    } else {
        $duration = "NULL";
    }

    $query = "INSERT INTO content (content_id, title, release_year, age_rating, language, content_type, duration)
              VALUES (" . $id . ", '" . $safetitle . "', " . $year . ", '" . $safeage . "', '" . $safelang . "', '" . $type . "', " . $duration . ")";

    if (!mysqli_query($connection, $query)) {
        if (mysqli_errno($connection) == 1062) {
            message("Content ID " . $id . " already exists.", "error");
        } else {
            message("Insert failed: " . mysqli_error($connection), "error");
        }

        back_link("content_add.php", "Go back to the form");
    } else {
        if ($type == "TV Series") {
            message("Series added. Now add its episodes from its details page.");
        } else {
            message("Movie added.");
        }

        back_link("content.php?id=" . $id, "View " . $title);
    }
}

include 'footer.php';
?>
