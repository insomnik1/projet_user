<?php
session_start();

include "./db.php";



if (isset($_POST["modify"])) {

    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $mail = $_POST['mail'];
    $codepostal = $_POST['codepostal'];
    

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
        header("Location: ./?updateUser=" . $id);
        exit();
    } else {

        try {
            /*
            $nom_safe = htmlspecialchars(($nom));
            $prenom_safe = htmlspecialchars(($prenom));
            $mail_safe = htmlspecialchars(($mail));
            $codepostal_safe = htmlspecialchars(($codepostal));
*/
            $sql = $db->prepare("UPDATE user SET nom = ? , prenom = ? , mail = ? , codepostal = ? WHERE id = ?");

     //       $sql->execute([$nom_safe, $prenom_safe, $mail_safe, $codepostal_safe, $id]);
            $sql->execute([$nom, $prenom, $mail, $codepostal, $id]);


/*         if ($maj_ok){
                echo "maj ok";
            }else {
                echo "maj ko";
                echo "raison: ";
                print_r(($sql->errorInfo()));
            }
*/

             header("Location: ./");
             exit();
        } catch (PDOException $e) {
            die ("erreur de maj : " . $e->getMessage());
        }
    }
}else {
    header("location:  ./");
    exit();
}
//$currentUser = $db->query("SELECT * FROM user");
//$names = $currentUser->fetchAll();
