<?php
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CRUD PHP</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

</head>

<body class="bg-gray-100 min-h-screen">

    <div class="container mx-auto px-4 py-8 max-w-6xl">

        <?php include 'includes/header.php'; ?>

        <?php include 'includes/form.php'; ?>

        <?php include 'includes/table.php'; ?>

    </div>

    <?php include 'includes/modal.php'; ?>

    <script src="assets/js/script.js"></script>

</body>

</html>