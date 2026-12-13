<?php
require __DIR__ . '/config.php';
header('Location: ' . (student_logged_in() ? 'vote.php' : 'login.php'));
exit;
