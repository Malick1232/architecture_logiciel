<?php

class Database
{
    public static function connect()
    {
        try {

            return new PDO(
                "mysql:host=localhost;dbname=m1glsi_site;charset=utf8",
                "root",
                ""
            );

        } catch(PDOException $e) {

            die("Erreur : " . $e->getMessage());
        }
    }
}