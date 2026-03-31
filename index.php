<?php

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'article':
        require __DIR__ . '/public/article.php';
        break;

    case 'contact':
        require __DIR__ . '/public/contact.php';
        break;

    case 'categorie':
        require __DIR__ . '/public/categorie.php';
        break;

    case 'home':
    default:
        require __DIR__ . '/public/home.php';
        break;
}
?>