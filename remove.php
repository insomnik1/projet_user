<?php

include "./db.php";


if (isset($_GET["remove"])) {
    $remove = htmlspecialchars($_GET["remove"]);
    $sql = $db->prepare("DELETE from user WHERE id = :idCon");
    $sql->bindParam('idCon', $remove);
    $sql->execute();
}


header("Location: ./");
