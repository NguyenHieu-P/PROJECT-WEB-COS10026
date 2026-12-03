<?php
/*
 * header.inc
 * ----------------------------------------------------------
 * This file contains the common beginning section of every page,
 * from <!DOCTYPE html> to the opening <body> tag.
 *
 * Any page that uses this file should declare two variables
 * before including it:
 *
 * $pageTitle : The title displayed on the browser tab.
 * $bodyClass : The CSS class added to the <body> tag.
 *
 * If a page does not declare these variables,
 * default values will be used to prevent errors.
 */

if (!isset($pageTitle)) {
    $pageTitle = "Lumina Learn";
}
if (!isset($bodyClass)) {
    $bodyClass = "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3933ad">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Lumina Learn">
    <?php // echo: print a variable PHP to HTML ?>
    <meta property="og:title" content="<?php echo $pageTitle; ?>">
    <meta property="og:description" content="Join Lumina Learn and help make digital education accessible to everyone.">
    <title><?php echo $pageTitle; ?></title>
    <link rel="icon" href="images/favicon.ico" sizes="any">
    <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
    <link rel="preload" as="image" href="images/hero-classroom.webp">

    <!--LINK TO style.css-->
    <link rel="stylesheet" href="styles.css">
</head>

<body class="<?php echo $bodyClass; ?>">
