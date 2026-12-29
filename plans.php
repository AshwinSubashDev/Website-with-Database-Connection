<?php
include 'connectdb.php';

$query = "SELECT p.plan_id, p.name, p.monthly_price, COUNT(u.user_id) AS subscribers
            FROM subscription_plan p
            LEFT JOIN `user` u ON u.plan_id = p.plan_id
           GROUP BY p.plan_id, p.name, p.monthly_price
           ORDER BY p.monthly_price";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("database query failed.");
}

$pagetitle = "Subscription Plans";
include 'header.php';
?>
      <section class="wide">
        <table>
          <tr>
            <th>Plan</th>
            <th>Monthly price</th>
            <th>Subscribed users</th>
            <th>Update price</th>
          </tr>
<?php
while ($row = mysqli_fetch_assoc($result)) {
?>
          <tr>
            <td>
              <?php echo htmlspecialchars($row["name"]); ?>
            </td>
            <td>
              $<?php echo number_format((float) $row["monthly_price"], 2); ?>
            </td>
            <td>
              <?php echo $row["subscribers"]; ?>
            </td>
            <td>
              <form method="post" action="plan_update.php">
                <input type="hidden" name="plan_id" value="<?php echo $row["plan_id"]; ?>">
                <label for="price<?php echo $row["plan_id"]; ?>">
                  New price
                </label>
                <input
                  id="price<?php echo $row["plan_id"]; ?>"
                  name="price"
                  type="number"
                  step="0.01"
                  min="0"
                  max="999.99"
                  required
                >
                <button type="submit">Update</button>
              </form>
            </td>
          </tr>
<?php }
mysqli_free_result($result);
?>
        </table>
      </section>
<?php
include 'footer.php';
?>
