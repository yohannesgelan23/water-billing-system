<?php
session_start();
session_unset();
session_destroy();
header('Location: meter_reader_login.php');
exit;
