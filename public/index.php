<?php

    require_once('../includes/init.php');

    // passing things to header.php
    $page = 'search'; 
    $doc_title = 'PHP Calorie Counter: Search';

    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : null;

    require_once('../controllers/ProductController.php');
    $prod = new ProductController;

    switch ($action) {
        case 'getproducts':
            $search = $_REQUEST['search'];
            $prod->fetch_products($search);
            exit();  // else echoing JSON inside fetch_products errs
            break;
        default:
            break;
    }
?>


<!-- IMPORT SITE HEADER -->
<?php require_once('../views/header.php'); ?>



<!-- IMPORT MAIN PAGE CONTENT -->
<?php require_once('../views/search_block.php'); ?>




<!-- IMPORT SITE FOOTER -->
<?php require_once('../views/footer.php'); ?>