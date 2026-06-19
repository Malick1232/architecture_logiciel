<?php

require_once 'Controller/ArticleController.php';

$categorie = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

$controller = new ArticleController();

$articles = $controller->afficherArticles($categorie);

require_once 'View/index.php';