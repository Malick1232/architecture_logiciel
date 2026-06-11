<?php

require_once("config.php");

$categorie = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

if ($categorie == 0) {

    $sql = "
        SELECT a.*, c.libelle
        FROM article a
        JOIN categorie c ON a.categorie = c.id
        ORDER BY a.id DESC
    ";

    $stmt = $pdo->query($sql);

} else {

    $sql = "
        SELECT a.*, c.libelle
        FROM article a
        JOIN categorie c ON a.categorie = c.id
        WHERE c.id = ?
        ORDER BY a.id DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$categorie]);
}

$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Actualités Polytechniciennes</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: Arial, Helvetica, sans-serif;
    background:#eef5ff;
}

header{
    background:#0056b3;
    color:white;
    text-align:center;
    padding:25px;
}

header h1{
    font-size:40px;
    letter-spacing:2px;
}

.menu{
    background:#007bff;
    text-align:center;
    padding:15px;
}

.menu a{
    display:inline-block;
    text-decoration:none;
    background:white;
    color:#0056b3;
    padding:10px 18px;
    margin:5px;
    border-radius:6px;
    font-weight:bold;
    transition:0.3s;
}

.menu a:hover{
    background:#0056b3;
    color:white;
}

.active{
    background:#003d80 !important;
    color:white !important;
}

.container{
    width:90%;
    max-width:1200px;
    margin:auto;
    padding:20px;
}

.titre-page{
    text-align:center;
    color:#003d80;
    margin:20px 0;
    font-size:32px;
}

.article{
    background:white;
    border-left:8px solid #007bff;
    border-radius:12px;
    padding:20px;
    margin-bottom:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.article h2{
    color:#003d80;
    margin-bottom:10px;
}

.categorie{
    display:inline-block;
    background:#007bff;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    margin-bottom:15px;
    font-size:14px;
}

.contenu{
    text-align:justify;
    line-height:1.7;
    color:#333;
}

.aucun{
    text-align:center;
    background:white;
    padding:30px;
    border-radius:10px;
    font-size:20px;
}

footer{
    background:#0056b3;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:30px;
}

</style>

</head>

<body>

<header>
    <h1>ACTUALITÉS POLYTECHNICIENNES</h1>
</header>

<div class="menu">

    <a href="index.php" class="<?= ($categorie==0)?'active':'' ?>">Accueil</a>

    <a href="index.php?cat=1" class="<?= ($categorie==1)?'active':'' ?>">Sport</a>

    <a href="index.php?cat=2" class="<?= ($categorie==2)?'active':'' ?>">Santé</a>

    <a href="index.php?cat=3" class="<?= ($categorie==3)?'active':'' ?>">Education</a>

    <a href="index.php?cat=4" class="<?= ($categorie==4)?'active':'' ?>">Politique</a>

</div>

<div class="container">

    <h2 class="titre-page">Les dernières actualités</h2>

    <?php if(count($articles) > 0){ ?>

        <?php foreach($articles as $article){ ?>

            <div class="article">

                <h2>
                    <?= htmlspecialchars($article['titre']) ?>
                </h2>

                <span class="categorie">
                    <?= htmlspecialchars($article['libelle']) ?>
                </span>

                <p class="contenu">
                    <?= htmlspecialchars($article['contenu']) ?>
                </p>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="aucun">
            Aucun article trouvé dans cette catégorie.
        </div>

    <?php } ?>

</div>

<footer>
    ©  - Actualités Polytechniciennes
</footer>

</body>
</html>