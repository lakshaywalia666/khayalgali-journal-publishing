<?php
if (getenv('PORTFOLIO_DEMO') !== '1') { http_response_code(404); exit; }
session_start();
$_SESSION['logged_in'] = true;
header('Location: dashboard.php');
