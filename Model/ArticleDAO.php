<?php

require_once __DIR__ . '/../config/database.php';

class ArticleDAO
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function getAllArticles()
    {
        $sql = "
            SELECT a.*, c.libelle
            FROM article a
            JOIN categorie c ON a.categorie = c.id
            ORDER BY a.id DESC
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getArticlesByCategorie($id)
    {
        $sql = "
            SELECT a.*, c.libelle
            FROM article a
            JOIN categorie c ON a.categorie = c.id
            WHERE c.id = ?
            ORDER BY a.id DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}