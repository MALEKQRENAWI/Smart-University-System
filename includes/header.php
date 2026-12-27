<?php
require_once __DIR__ . "/functions.php";
$pageTitle = $pageTitle ?? "Smart University";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Smart University student and academic management portal.">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
