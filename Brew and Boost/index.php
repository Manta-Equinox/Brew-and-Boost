<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- YOUR CUSTOM CSS -->
    <link rel="stylesheet" href="style.css">

    <title>Brew & Boost Coffee</title>
</head>
<body>

<?php include 'navbar.php'; ?>

<?php include 'components/homepage.php'; ?>
<?php include 'components/menupage.php'; ?>
<?php include 'components/promos.php'; ?>
<?php include 'components/about.php'; ?>
<?php include 'components/contact.php'; ?>
<?php include 'components/carts.php'; ?>


<?php include 'footer.php'; ?>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- SMOOTH SCROLL JS -->
<script src="assets/js/main.js"></script>

</body>
</html>
