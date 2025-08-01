<?php
session_start();
if (!isset($_SESSION['admin'])) header("Location: ../login.php");

include '../inc/config.php';

$id = $_GET['id'];
$conn->query("DELETE FROM berita WHERE id = $id");

header("Location: dashboard.php");
