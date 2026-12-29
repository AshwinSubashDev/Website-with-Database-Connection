<?php
if (!isset($pagetitle)) {
    $pagetitle = "Streaming Catalogue";
}

if (!isset($mainclass)) {
    $mainclass = "";
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pagetitle); ?></title>
    <link rel="stylesheet" href="Styles/app.css">
  </head>
  <body>
    <header>
      <nav aria-label="Main">
        <ul>
          <li>
            <a href="index.php">Home</a>
          </li>
          <li>
            <a href="content_add.php">Add</a>
          </li>
          <li>
            <a href="history.php">History</a>
          </li>
          <li>
            <a href="ratings.php">Ratings</a>
          </li>
          <li>
            <a href="plans.php">Plans</a>
          </li>
        </ul>
      </nav>
    </header>
    <div id="HeaderBackground" role="img" aria-label="Banner image"></div>
    <div id="HeaderText">
      <h2><?php echo htmlspecialchars($pagetitle); ?></h2>
    </div>
<?php if ($mainclass != "") { ?>
    <main class="<?php echo $mainclass; ?>">
<?php } else { ?>
    <main>
<?php } ?>
