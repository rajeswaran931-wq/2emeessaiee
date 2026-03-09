<?php
session_start();
require_once 'config.php';

// 1. VÉRIFICATION DE LA CONNEXION
if (!isset($_SESSION['email'])) {
    header("Location: connection.php");
    exit();
}

$email_client = $_SESSION['email'];

// 2. GESTION DE LA SUPPRESSION
if (isset($_GET['delete'])) {
    $code_art = mysqli_real_escape_string($conn, $_GET['delete']);
    // Suppression basée sur la clé primaire composée (email + code_barre)
    $sql_delete = "DELETE FROM panier WHERE email = '$email_client' AND code_barre = '$code_art'";
    $conn->query($sql_delete);
    header("Location: panier.php");
    exit();
}

// 3. GESTION DE L'AJOUT EN BASE DE DONNÉES
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['articles'])) {
    $selection = $_POST['articles'];
    foreach ($selection as $code_barre) {
        $code_barre = mysqli_real_escape_string($conn, $code_barre);
        
        // Récupération du prix de la robe pour remplir les colonnes prix_unitaire et prix_hors_taxe
        $res_robe = $conn->query("SELECT prix FROM robe WHERE code_barre = '$code_barre'");
        if ($robe_data = $res_robe->fetch_assoc()) {
            $prix = $robe_data['prix'];

            // Insertion dans ta table panier
            // Si l'article existe déjà pour ce client, on augmente juste la quantité
            $sql_save = "INSERT INTO panier (email, code_barre, quantite, date, prix_unitaire, prix_hors_taxe) 
                         VALUES ('$email_client', '$code_barre', 1, NOW(), '$prix', '$prix')
                         ON DUPLICATE KEY UPDATE quantite = quantite + 1";
            
            $conn->query($sql_save);
        }
    }
    header("Location: panier.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Dress | Votre Panier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="logo">Glow Dress</div>
        <div class="auth-buttons">
            <span class="user-badge" style="color: #af9877; font-weight: bold; margin-right: 15px;">
                <?php echo htmlspecialchars($email_client); ?>
            </span>
            <a href="index.php" class="btn">Retour</a>
        </div>
    </header>

    <main class="main-container">
        
        <section class="shop-section">
            <h2 class="section-title">Notre Collection</h2>
            <form method="POST">
                <?php
                $sql = "SELECT * FROM robe";
                $resultat = $conn->query($sql);
                if ($resultat->num_rows > 0) {
                    while($robe = $resultat->fetch_assoc()) {
                ?>
                    <div class="article-item">
                        <input type="checkbox" name="articles[]" value="<?php echo $robe['code_barre']; ?>" id="r<?php echo $robe['code_barre']; ?>">
                        <div class="article-info">
                            <label for="r<?php echo $robe['code_barre']; ?>" class="article-name">
                                <?php echo htmlspecialchars($robe['nom_R']); ?> 
                                <span class="taille-info">(Taille <?php echo $robe['taille']; ?>)</span>
                            </label>
                            <span class="article-price"><?php echo $robe['prix']; ?> €</span>
                            <small class="ref-text">Réf: <?php echo $robe['code_barre']; ?></small>
                        </div>
                    </div>
                <?php 
                    }
                } else {
                    echo "<p>Aucune robe disponible.</p>";
                }
                ?>
                <button type="submit" class="btn-add">Ajouter la sélection au panier</button>
            </form>
        </section>

        <section class="cart-section">
            <h2 class="section-title">Votre Panier</h2>
            <ul class="cart-list">
                <?php
                // Jointure entre panier et robe pour afficher le nom et le prix
                $sql_panier = "SELECT p.code_barre, p.quantite, r.nom_R, r.prix 
                               FROM panier p 
                               JOIN robe r ON p.code_barre = r.code_barre 
                               WHERE p.email = '$email_client'
                               ORDER BY p.date DESC";
                
                $res_panier = $conn->query($sql_panier);

                if ($res_panier && $res_panier->num_rows > 0) {
                    $total_general = 0;
                    while($item = $res_panier->fetch_assoc()) {
                        $sous_total = $item['prix'] * $item['quantite'];
                        $total_general += $sous_total;
                ?>
                    <li class="cart-item-display" style="padding: 10px 0; border-bottom: 1px solid #eee; list-style: none;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong><?php echo htmlspecialchars($item['nom_R']); ?></strong><br>
                                <small>Quantité : <?php echo $item['quantite']; ?> | Prix : <?php echo $item['prix']; ?>€</small>
                            </div>
                            <div style="text-align: right;">
                                <span><?php echo $sous_total; ?> €</span>
                                <a href="?delete=<?php echo $item['code_barre']; ?>" class="delete-link" style="color: red; margin-left: 10px; text-decoration: none;">[x]</a>
                            </div>
                        </div>
                    </li>
                <?php 
                    }
                    echo "<div style='margin-top: 20px; font-weight: bold; text-align: right; font-size: 1.2rem; border-top: 2px solid #5e4b3f; padding-top: 10px;'>Total : $total_general €</div>";
                } else {
                    echo "<li>Votre panier est vide.</li>";
                }
                ?>
            </ul>
        </section>
    </main>

</body>
</html>