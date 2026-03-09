<?php
// 1. On inclut la configuration de la base de données
require_once 'config.php';

$message_erreur = "";

// 2. Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // On sécurise les données pour éviter les erreurs SQL avec mysqli_real_escape_string
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
    $adresse = mysqli_real_escape_string($conn, $_POST['adresse']);
    $tel = mysqli_real_escape_string($conn, $_POST['num_tel']);
    $mdp = mysqli_real_escape_string($conn, $_POST['password']);

    // 3. Requête SQL d'insertion
    $sql = "INSERT INTO client (email, Nom, Prénom, adresse, num_tel, mot_de_passe) 
            VALUES ('$email', '$nom', '$prenom', '$adresse', '$tel', '$mdp')";

    if ($conn->query($sql) === TRUE) {
        // Redirection vers la connexion si ça fonctionne
        header("Location: connection.php");
        exit();
    } else {
        $message_erreur = "Erreur lors de l'inscription : " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Dress | Inscription</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Styles pour les titres statiques noirs au-dessus des cases */
        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        .form-label {
            font-weight: bold;
            color: #000; /* Texte noir */
            margin-bottom: 5px;
            font-size: 13px;
            text-transform: uppercase;
        }

        .form-group input {
            padding: 10px;
            border: 1px solid #000;
            border-radius: 4px;
            font-size: 14px;
            width: 100%;
            box-sizing: border-box; /* Pour que la case ne dépasse pas du cadre */
        }

        .error-box {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #c62828;
            font-weight: bold;
        }
    </style>
</head>
<body class="auth-body">

    <header class="auth-header">
        <div class="logo">Glow Dress</div>
    </header>

    <div class="auth-container">
        <h2>Créer un compte</h2>

        <?php if ($message_erreur != ""): ?>
            <div class="error-box"><?php echo $message_erreur; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" required>
            </div>

            <div class="form-group">
                <label class="form-label">Prénom</label>
                <input type="text" name="prenom" required>
            </div>

            <div class="form-group">
                <label class="form-label">Adresse</label>
                <input type="text" name="adresse" required>
            </div>

            <div class="form-group">
                <label class="form-label">Téléphone</label>
                <input type="text" name="num_tel" required>
            </div>

            <div class="form-group">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-submit">S'inscrire</button>
        </form>

        <div class="toggle-text">
           Déjà membre ? <a href="connection.php" class="toggle-link">Se connecter</a>
        </div>
    </div>

</body>
</html>