<?php
/* Tag browsing now lives on search.php. Permanent redirect so any existing
   links (internal history, external backlinks, bookmarks) keep working. */
$tag = trim($_GET['tag'] ?? '');
$dest = '/search.php' . ($tag !== '' ? '?tag=' . urlencode($tag) : '');
header('Location: ' . $dest, true, 301);
exit;
