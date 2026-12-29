<?php
include 'connectdb.php';
include 'functions.php';

$usertext = trim($_POST["user_id"] ?? "");
$contenttext = trim($_POST["content_id"] ?? "");
$date = trim($_POST["date"] ?? "");
$durtext = trim($_POST["dur"] ?? "");
$completed = isset($_POST["completed"]) ? 1 : 0;
$errors = array();
$userid = 0;

if (!is_whole($usertext) || !is_whole($contenttext) || !is_whole($durtext) || !valid_date($date)) {
    $errors[] = "Please choose a user, content, a valid date and a duration.";
} else {
    $userid = (int) $usertext;
    $contentid = (int) $contenttext;
    $duration = (int) $durtext;

    $query = "SELECT user_id FROM watches
               WHERE user_id = " . $userid . " AND content_id = " . $contentid . " AND `date` = '" . $date . "'";
    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("database query failed.");
    }

    if (mysqli_num_rows($result) > 0) {
        $errors[] = "That user already has a viewing event for this title on that date.";
    }

    mysqli_free_result($result);
}

$pagetitle = "Add Viewing Event";
include 'header.php';

if (count($errors) > 0) {
    message(implode(" ", $errors), "error");
    back_link("history.php", "Back to history");
} else {
    $query = "INSERT INTO watches (user_id, content_id, `date`, duration, completed)
              VALUES (" . $userid . ", " . $contentid . ", '" . $date . "', " . $duration . ", " . $completed . ")";

    if (!mysqli_query($connection, $query)) {
        message("Could not add the event: " . mysqli_error($connection), "error");
        back_link("history.php", "Back to viewing history");
    } else {
        message("Viewing event added.");
        back_link("history.php?userid=" . $userid, "View this user's history");
    }
}

include 'footer.php';
?>
