<?php

session_start();

$error = $_SESSION['error'] ?? [];
$save_data = $_SESSION['save_data'] ?? [];

unset($_SESSION['error']);
unset($_SESSION['save_data']);


$save_data = [];
if (isset($_SESSION['save_data'])) {
    $save_data = $_SESSION['save_data'];
    unset($_SESSION['save_data']);
}

include "./db.php";

$db_output =

    $user = $user ?? ["nom" => "", "prenom" => "", "mail" => "", "codepostal" => ""];

if (isset($_POST["submit"])) {

    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $mail = htmlspecialchars($_POST['mail']);
    $codepostal = htmlspecialchars($_POST['codepostal']);

    $error = [];



    if (!preg_match($regex_name, $nom)) {
        $error['nom'] = "Doit contenir au moins 2 caractères";
    }
    if (!preg_match($regex_name, $prenom)) {
        $error['prenom'] = "Doit contenir au moins 2 caractères";
    }
    if (!preg_match($regex_mail, $mail)) {
        $error['mail'] = "Mettre un mail valide";
    }

    if (!preg_match($regex_postal, $codepostal)) {
        $error['codepostal'] = "Doit contenir 5 chiffres";
    }

    if (count($error) > 0) {
        $_SESSION['error'] = $error;
        $_SESSION['save_data'] = $_POST;
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {

        try {
            $sql = $db->prepare(
                "INSERT INTO user(nom,prenom,mail,codepostal)
    VALUES (:nom, :prenom, :mail, :codepostal)"
            );

            $sql->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'mail' => $mail,
                'codepostal' => $codepostal
            ]);

            echo "Con ajouté avec succès";
        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            exit();
        }
        header("Location: ./");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add user</title>
    <link rel="stylesheet" href="./assets/css/styles.css">

</head>

<body>



    <header>

        <h1>Rajouter vous aux cons &#x1F60B !!!</h1>
        <a class="home" href="./">Acceuil</a>

    </header>


    <main>


        <form action="" method="post">
            <div class="formulary">
                <input type="text" name="nom" value="<?= htmlspecialchars(isset($save_data['nom']) ? $save_data['nom'] : $user["nom"]) ?>" title="Doit contenir au moins 2 caractères" required>
                <?php if (isset($error['nom'])) : ?>
                    <p class="error"><?= $error['nom'] ?></p>
                <?php endif; ?>

                <input type="text" name="prenom" value="<?= htmlspecialchars(isset($save_data['prenom']) ? $save_data['prenom'] : $user["prenom"]) ?>" title="Doit contenir au moins 2 caractères" required>
                <?php if (isset($error['prenom'])) : ?>
                    <p class="error"><?= $error['prenom'] ?></p>
                <?php endif; ?>

                <input type="text" name="mail" value="<?= htmlspecialchars(isset($save_data['mail']) ? $save_data['mail'] : $user["mail"]) ?>" title="Mettre un mail valide" required>
                <?php if (isset($error['mail'])) : ?>
                    <p class="error"><?= $error['mail'] ?></p>
                <?php endif; ?>

                <input type="text" name="codepostal" value="<?= htmlspecialchars(isset($save_data['codepostal']) ? $save_data['codepostal'] : $user["codepostal"]) ?>" title="Doit contenir au 5 chiffres" required>
                <?php if (isset($error['codepostal'])) : ?>
                    <p class="error"><?= $error['codepostal'] ?></p>
                <?php endif; ?>

                <button type="submit" name="submit">Enregistrer</button>

            </div>
        </form>


        <div class="con">
            <img src="./assets/images/con.jpeg" alt="con">
        </div>

    </main>
</body>

</html>