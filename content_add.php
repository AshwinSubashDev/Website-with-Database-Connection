<?php
include 'connectdb.php';

$pagetitle = "Add";
include 'header.php';
?>
      <section>
        <header>
          <h3>New Movie or TV Series</h3>
        </header>
        <form method="post" action="content_insert.php">
          <label for="id">Content ID</label>
          <input id="id" name="id" type="number" min="1" required>
          <label for="title">Title</label>
          <input id="title" name="title" type="text" required>
          <label for="year">Release year</label>
          <input id="year" name="year" type="number" required>
          <label for="age">Age rating</label>
          <input id="age" name="age" type="text" required>
          <label for="lang">Language</label>
          <input id="lang" name="lang" type="text" required>
          <label for="type">Type</label>
          <select id="type" name="type">
            <option>Movie</option>
            <option>TV Series</option>
          </select>
          <label for="dur">Duration in minutes (movies only)</label>
          <input id="dur" name="dur" type="number" min="1">
          <button type="submit">Add</button>
        </form>
      </section>
<?php
include 'footer.php';
?>
