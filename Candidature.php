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
        <?php if (empty($erreurs) && $_SERVER['REQUEST_METHOD'] === 'POST'): ?>    
                <h1>Candidature reçue !</h1>
                <p><strong>Prénom :</strong> <?php echo $prenom; ?></p>
                <p><strong>Nom :</strong> <?php echo $nom; ?></p>
                <p><strong>Email :</strong> <?php echo $email; ?></p>
                <p><strong>Âge :</strong> <?php echo $age; ?></p>
                <p><strong>Filière :</strong> <?php echo $filiere; ?></p>
                <p><strong>Motivation :</strong><br><?php echo nl2br($motivation); ?></p>
                <p>Votre candidature a bien été enregistrée.</p>
                <a href="candidature.php">Soumettre une nouvelle candidature</a>
        <?php else: ?>  
            <?php if (!empty($erreurs)): ?>
                <ul class="erreurs">
                    <?php foreach ($erreurs as $e): ?>
                        <li><?php echo $e; ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <form action="candidature.php" method = "POST">
                    <div class = "container">
                    <label for="prenom">Prénom:</label>
                    <input type="text" id="prenom" name="prenom" 
                        value="<?php echo $prenom; ?>">
                    <label for="nom">Nom:</label>
                    <input type="text" id="nom" name="nom" 
                        value="<?php echo $nom; ?>" >
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" 
                        value="<?php echo $email; ?>">
                    <label for="age">Age:</label>
                    <input type="number" id="age" name="age" 
                        value="<?php echo $age; ?>">
                    <label for="filière">Filière:</label>
                    <select name ="filiere" id="filiere">
                        <option value="">--Choisir--</option>
                        <option value="Informatique">
                            <?php echo ($filiere === 'Informatique') ? 'selected' : ''; ?>
                            Informatique
                        </option>
                        <option value="Électronique">
                            <?php echo ($filiere === 'Électronique') ? 'selected' : ''; ?>
                            Électronique
                        </option>
                        <option value="Mécanique">
                            <?php echo ($filiere === 'Mécanique') ? 'selected' : ''; ?>
                            Mécanique
                        </option>
                        <option value="Chimie">
                            <?php echo ($filiere === 'Chimie') ? 'selected' : ''; ?>
                            Chimie
                        </option>
                    </select>
                    <label for="motivation">Lettre De Motivation:</label>
                    <textarea  id="motivation" name="motivation" rows="6"><?php echo $motivation; ?></textarea>
                    <label for="reglement">J'ai lu et j'accepte le règlement du club</label>
                        <input type="checkbox" id="reglement" name="reglement" value = "1"
                            <?php echo $reglement ? 'checked' : ''; ?>>
                    <button type="submit">Envoyer ma candidature</button>
                    </div>
            </form>
        <?php endif; ?>
    </body>
</html>
        