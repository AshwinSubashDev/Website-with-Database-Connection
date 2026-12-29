<?php
include 'connectdb.php';
include 'functions.php';

$usertext = trim($_POST["user_id"] ?? "");
$contenttext = trim($_POST["content_id"] ?? "");
$scoretext = trim($_POST["score"] ?? "");
$errors = array();
$existing = false;

if (!is_whole($usertext) || !is_whole($contenttext) || !is_whole($scoretext) || $scoretext > 5) {
    $errors[] = "Choose a user, a title and a score from 1 to 5.";
} else {
    $userid = (int) $usertext;
    $contentid = (int) $contenttext;
    $score = (int) $scoretext;

    $result = mysqli_query($connection, "SELECT score FROM rates WHERE user_id = " . $userid . " AND content_id = " . $contentid);

    if (!$result) {
        die("database query failed.");
    }

    if (mysqli_num_rows($result) > 0) {
        $existing = true;
    }

    mysqli_free_result($result);
}

$pagetitle = "Save Rating";
include 'header.php';

if (count($errors) > 0) {
    message(implode(" ", $errors), "error");
} else {
    if ($existing) {
        $query = "UPDATE rates SET score = " . $score . ", `date` = CURDATE()
                  WHERE user_id = " . $userid . " AND content_id = " . $contentid;
    } else {
        $query = "INSERT INTO rates (user_id, content_id, score, `date`)
                  VALUES (" . $userid . ", " . $contentid . ", " . $score . ", CURDATE())";
    }

    if (!mysqli_query($connection, $query)) {
        message("Could not save the rating: " . mysqli_error($connection), "error");
    } elseif ($existing) {
        message("This user had already rated the title, so the existing rating was updated.", "warn");
    } else {
        message("Rating added.");
    }
}

back_link("ratings.php", "Back to ratings");

include 'footer.php';
?>
