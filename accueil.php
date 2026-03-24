<?php
// Activation de l'affichage des erreurs pour le débogage local
ini_set('display_errors', 1);
error_reporting(E_ALL);

$message = "";

// 1. Gestion de la soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Connexion à la base de données
    // Remplacez '' par votre mot de passe MySQL si vous en avez un
    $conn = new mysqli("localhost", "root", "password", "security_db");

    // Vérification de la connexion
    if ($conn->connect_error) {
        die("Échec de la connexion : " . $conn->connect_error);
    }

    /**
     * LA FAILLE D'INJECTION SQL :
     * Les variables $user et $pass sont insérées directement dans la chaîne SQL 
     * sans nettoyage (escaping) ni requêtes préparées.
     */
	$sql = "SELECT * FROM users WHERE username = '" . $user . "' AND password = '" . $pass . "'";
    
    
    // Exécution de la requête
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $message = "<div style='padding:10px; background:#d4edda; color:#155724; border:1px solid #c3e6cb;'>
                        <strong>Succès :</strong> Connecté en tant que " . htmlspecialchars($user) . "
                    </div>";
    } else {
        $message = "<div style='padding:10px; background:#f8d7da; color:#721c24; border:1px solid #f5c6cb;'>
                        <strong>Erreur :</strong> Accès non autorisé.
                    </div>";
    }
    
    // Affichage de la requête générée pour bien comprendre l'injection
    echo "";
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Laboratoire de Sécurité - Injection SQL</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; line-height: 1.6; }
        .login-box { border: 1px solid #ccc; padding: 20px; width: 300px; border-radius: 8px; }
        input { display: block; width: 90%; margin-bottom: 15px; padding: 8px; }
        button { padding: 10px 15px; cursor: pointer; background: #007bff; color: white; border: none; border-radius: 4px; }
        .debug-info { margin-top: 20px; font-size: 0.8em; color: #666; font-style: italic; }
    </style>
</head>
<body>

    <h2>Test d'authentification</h2>
    
    <div class="login-box">
        <form method="post" action="accueil.php">
            <label>Nom d'utilisateur :</label>
            <input type="text" name="username" required>
            
            <label>Mot de passe :</label>
            <input type="password" name="password">
            
            <button type="submit">Se connecter</button>
        </form>
    </div>

    <div style="margin-top: 20px;">
        <?php echo $message; ?>
    </div>

    <div class="debug-info">
        <p>Indices pour la simulation :</p>
        <ul>
            <li>Utilisateur valide : <code>admin</code> / <code>password123</code></li>
            <li>Injection pour bypasser : <code>admin' -- </code></li>
            <li>Injection universelle : <code>' OR 1=1 -- </code></li>
        </ul>
    </div>

</body>
</html>
