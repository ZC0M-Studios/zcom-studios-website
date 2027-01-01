<?php /* Search box. Works as a plain GET form; js/site.js adds live results.
         Expects: $finderLimit (int), $finderValue (string). */ ?>
<form class="finder" action="/search.php" method="get" role="search" data-finder="<?= (int) $finderLimit ?>">
  <label for="finder-q">Find a tool, theme or tutorial</label>
  <div class="finder-row">
    <input id="finder-q" name="q" type="search" autocomplete="off" placeholder="Try json, glua or hud" value="<?= e($finderValue ?? '') ?>">
    <button class="btn" type="submit">Search</button>
  </div>
  <p class="sr-only" role="status" data-finder-status></p>
</form>
