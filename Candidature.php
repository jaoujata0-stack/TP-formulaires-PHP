<?php
$prenom    = '';
$nom       = '';
$email     = '';
$age       = '';
$filiere   = '';
$motivation = '';
$erreurs   = [];
$reglement  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $prenom     = $_POST['prenom']     ?? '';
    $nom        = $_POST['nom']        ?? '';
    $email      = $_POST['email']      ?? '';
    $age        = $_POST['age']        ?? '';
    $filiere    = $_POST['filiere']    ?? '';
    $motivation = $_POST['motivation'] ?? '';
    $reglement  = $reglement = isset($_POST['reglement']);
    if (empty($prenom)) {
            $erreurs[] = "Le prénom est obligatoire.";
        }
        if (empty($nom)) {
            $erreurs[] = "Le nom est obligatoire.";
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse email est invalide.";
        }
        if (empty($age)|| $age < 16 || $age > 30) {
            $erreurs[] = "L'âge doit être un nombre entre 16 et 30.";
        }
        if (empty($filiere)) {
            $erreurs[] = "Veuillez choisir une filière.";
        }
        if (strlen($motivation) < 30) {
            $erreurs[] = "La motivation doit contenir au moins 30 caractères.";
        }
        if (!$reglement) {
            $erreurs[] = "Vous devez accepter le règlement.";
        }

    }
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Candidature</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <?php if (!empty($erreurs)): ?>
            <ul class="erreurs">
                <?php foreach ($erreurs as $e): ?>
                    <li><?php echo $e; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form action="candidature.php" method = "Post">
            <div class = "container">
            <label for="prenom">Prénom:</label>
            <input type="text" name="prenom" required>
            <label for="nom">Nom:</label>
            <input type="text" id="nom" name="nom" required>
            <label for="Email">Email:</label>
            <input type="email"  name="Email" required>
            <label for="Age">Age:</label>
            <input type="number"  name="Age" required>
            <label for="Filière">Filière:</label>
            <select name ="Filière">
                <option value="">--Choisir--</option>
                <option value="">Informatique</option>
                <option value="">Électronique</option>
                <option value="">Mécanique</option>
                <option value="">Chimie</option>
            </select>
            <label for="Lettre Motivation">Lettre De Motivation:</label>
            <textarea  name="Motivation"></textarea>
            <label for="reglement">J'ai lu et j'accepte le règlement du club</label>
                <input type="checkbox" id="accord" name="reglement" value = "1">
            <button type="submit">"Envoyer ma candidature"</button>
            </div>
        </form>
    </body>
 </html>
    