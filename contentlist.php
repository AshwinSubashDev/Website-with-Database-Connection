<?php
$contentsql = "SELECT content_id, title FROM content ORDER BY title";
$contentresult = mysqli_query($connection, $contentsql);

if (!$contentresult) {
    die("database query failed.");
}
?>
<select id="<?php echo $selectname; ?>" name="<?php echo $selectname; ?>">
<?php while ($contentrow = mysqli_fetch_assoc($contentresult)) { ?>
    <option value="<?php echo $contentrow["content_id"]; ?>">
        <?php echo htmlspecialchars($contentrow["title"]); ?>
    </option>
<?php
}

mysqli_free_result($contentresult);
?>
</select>
