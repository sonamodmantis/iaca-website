<?php /** A page created in the admin panel. */ ?>
<?= page_header(null, $page['title'], $page['intro'] ?: null) ?>
<?= prose_open() ?>
<?= format_text($page['body']) ?>
<?= prose_close() ?>
