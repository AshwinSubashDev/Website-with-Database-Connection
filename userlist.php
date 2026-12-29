<?php
$usersql = "SELECT user_id, name FROM `user` ORDER BY name";
$userresult = mysqli_query($connection, $usersql);

if (!$userresult) {
    die("database query failed.");
}
?>
<select id="<?php echo $selectname; ?>" name="<?php echo $selectname; ?>">
<?php
while ($userrow = mysqli_fetch_assoc($userresult)) {
    $selected = "";

    if (isset($selecteduser) && $selecteduser == $userrow["user_id"]) {
        $selected = "selected";
    }
?>
    <option value="<?php echo $userrow["user_id"]; ?>" <?php echo $selected; ?>>
        <?php echo htmlspecialchars($userrow["name"]); ?>
    </option>
<?php
}

mysqli_free_result($userresult);
?>
</select>
