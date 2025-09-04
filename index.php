<?php
session_start();
require_once "./db.php";

$sql = $db->prepare("SELECT * FROM user");
$sql->execute();
$names = $sql->fetchAll(PDO::FETCH_ASSOC);


$error = [];
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

$save_data = [];
if (isset($_SESSION['save_data'])) {
    $save_data = $_SESSION['save_data'];
    unset($_SESSION['save_data']);
}


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project user</title>
    <link rel="stylesheet" href="./assets/css/styles.css">
</head>

<body>


    <header>

        <h1>Liste des cons</h1>
        <img src="./assets/images/con.jpeg" alt="con">

        <a class="home" href="./">Acceuil</a>

    </header>

    <main>
        <form action="./modify.php" method="post" class="form">

            <table>

                <tr class="title">
                    <td>nom</td>
                    <td>prenom</td>
                    <td>mail</td>
                    <td>code postal</td>
                </tr>


                <?php foreach ($names as $user) :  ?>
                    <tr>


                        <?php if (isset($_GET['updateUser']) && $_GET['updateUser'] == $user['id']) : ?>
                            <td>
                                <input type="text" name="nom" value="<?= htmlspecialchars(isset($save_data['nom']) ? $save_data['nom'] : $user["nom"]) ?>" title="Doit contenir au moins 2 caractères" required>
                                <?php if (isset($error['nom'])) : ?>
                                    <p class="error"><?= $error['nom'] ?></p>
                                <?php endif; ?>
                            </td>
                            <td>
                                <input type="text" name="prenom" value="<?= htmlspecialchars(isset($save_data['prenom']) ? $save_data['prenom'] : $user["prenom"]) ?>" title="Doit contenir au moins 2 caractères" required>
                                <?php if (isset($error['prenom'])) : ?>
                                    <p class="error"><?= $error['prenom'] ?></p>
                                <?php endif; ?>
                            </td>
                            <td>
                                <input type="email" name="mail" value="<?= htmlspecialchars(isset($save_data['mail']) ? $save_data['mail'] : $user["mail"]) ?>" title="Mettre un mail valide" required>
                                <?php if (isset($error['mail'])) : ?>
                                    <p class="error"><?= $error['mail'] ?></p>
                                <?php endif; ?>
                            </td>
                            <td>
                                <input type="text" name="codepostal" value="<?= htmlspecialchars(isset($save_data['codepostal']) ? $save_data['codepostal'] : $user["codepostal"]) ?>" title="Doit contenir au 5 chiffres" required>
                                <?php if (isset($error['codepostal'])) : ?>
                                    <p class="error"><?= $error['codepostal'] ?></p>
                                <?php endif; ?>
                            </td>
                            <td>
                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                <button class="validate" type="submit" name="modify" value="<?= $user['id'] ?>">Valider</button>
                                <a href="./remove.php?remove=<?= $user['id'] ?>" class="delete">Supprimer</a>
                            </td>
                        <?php else : ?>
                            <td>
                                <?= htmlspecialchars($user["nom"]) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($user["prenom"]) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($user["mail"]) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($user["codepostal"]) ?>
                            </td>
                            <td>
                                <a href="?updateUser=<?= $user['id'] ?>" class="modif">Modifier</a>
                                <a href="./remove.php?remove=<?= $user['id'] ?>" class="delete">Supprimer</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </table>
        </form>


        <a href="./add.php">Ajouter un con</a>

    </main>


</body>

</html>