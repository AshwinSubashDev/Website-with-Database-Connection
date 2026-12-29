<?php
function is_whole($value) {
    return ctype_digit((string) $value) && (int) $value > 0;
}

function valid_date($value) {
    $date = DateTime::createFromFormat("Y-m-d", $value);

    return $date && $date->format("Y-m-d") == $value;
}

function message($text, $type = "ok") {
?>
      <section class="wide">
        <p class="flash <?php echo $type; ?>">
          <?php echo htmlspecialchars($text); ?>
        </p>
      </section>
<?php
}

function back_link($url, $text) {
?>
      <section class="wide">
        <p>
          <a href="<?php echo $url; ?>">
            <?php echo htmlspecialchars($text); ?>
          </a>
        </p>
      </section>
<?php
}
?>

