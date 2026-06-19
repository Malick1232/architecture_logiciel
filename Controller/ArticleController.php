<?php

require_once __DIR__ . '/../Model/ArticleDAO.php';

class ArticleController
{
    private $dao;

    public function __construct()
    {
        $this->dao = new ArticleDAO();
    }

    public function afficherArticles($categorie)
    {
        if ($categorie == 0) {
            return $this->dao->getAllArticles();
        }

        return $this->dao->getArticlesByCategorie($categorie);
    }
}