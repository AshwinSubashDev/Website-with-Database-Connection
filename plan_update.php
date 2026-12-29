<?php
include 'connectdb.php';
include 'functions.php';

$plantext = trim($_POST["plan_id"] ?? "");
$pricetext = trim($_POST["price"] ?? "");

$pagetitle = "Update Plan Price";
include 'header.php';

if (!is_whole($plantext) || !is_numeric($pricetext) || $pricetext < 0 || $pricetext > 999.99) {
    message("Enter a valid price between 0 and 999.99.", "error");
} else {
    $planid = (int) $plantext;
    $price = round((float) $pricetext, 2);

    $query = "UPDATE subscription_plan SET monthly_price = " . $price . " WHERE plan_id = " . $planid;

    if (!mysqli_query($connection, $query)) {
        message("Could not update the price: " . mysqli_error($connection), "error");
    } elseif (mysqli_affected_rows($connection) == 0) {
        message("Price saved (it was already that amount, or the plan does not exist).", "warn");
    } else {
        message("Plan price updated.");
    }
}

back_link("plans.php", "Back to plans");

include 'footer.php';
?>
