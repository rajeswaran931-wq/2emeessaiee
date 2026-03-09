<?php
session_start();
require_once 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Protection contre les injections SQL pour MAMP
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mdp = mysqli_real_escape_string($conn, $_POST['password']);

    // On cherche l'utilisateur dans la base de donées  
    $sql = "SELECT * FROM client WHERE email = '$email' AND mot_de_passe = '$mdp'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['email'] = $user['email']; // On stocke l'email en session pour l'identifier  
        $_SESSION['connecte'] = true;
        header("Location: panier.php");
        exit();
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Glow Dress / Connexion</title>
    <link rel="stylesheet" href="style.css">

</head>
<body class="auth-body">

    <header class="auth-header">
        <div class="logo">Glow Dress</div>
    </header>

    <div class="auth-container">
        <h2>Connexion</h2>

        <?php if ($error != ""): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Identifiant (Email)</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-submit">Se connecter</button>
        </form>

        <div class="toggle-text">
            Pas encore membre ? <a href="inscription.php" class="toggle-link">S'inscrire</a>
        </div>
    </div>
</body>
</html>

