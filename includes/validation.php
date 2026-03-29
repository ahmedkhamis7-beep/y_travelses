
<?php
// في بداية كل صفحة PHP
require_once 'connect.php';
// require_once 'includes/constants.php';
?>

<?php
// بدء الجلسة في كل صفحة
if(!isset($_SESSION)) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'نظام الحجوزات'; ?></title>
    <link rel="stylesheet" href="css.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>