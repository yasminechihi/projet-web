<?php
// --- Connexion à la base de données EasyPHP (MySQL) --- //
// Paramètres de connexion
$host = "127.0.0.1";    // Serveur local
$dbname = "projetweb"; // Nom de ta base de données
$username = "root";     // Utilisateur par défaut sur EasyPHP
$password = "";         // Mot de passe vide par défaut

try {
    // Création de la connexion PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Mode d'erreur pour afficher les erreurs SQL
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si la connexion échoue, afficher l'erreur
    die("Erreur de connexion : " . $e->getMessage());
}

// --- Traitement du formulaire --- //
if (isset($_POST['email'])) {
    // Récupérer l'email envoyé par le formulaire
    $email = $_POST['email'];

    // --- Envoi d'un email automatique au nouvel abonné --- //
    $to = $email; // Destinataire
    $subject = "Bienvenue sur notre newsletter !";
    $message = "Bonjour,\n\nMerci beaucoup de vous être abonné à notre newsletter.\n\nÀ très bientôt !";
    $headers = "From: yasminechihi25@gmail.com\r\n";
    $headers .= "Reply-To: tonadresse@votresite.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8";

    // Envoi de l'email avec la fonction mail()
    mail($to, $subject, $message, $headers);

    // --- Enregistrement de l'email dans la base de données --- //
    $stmt = $pdo->prepare("INSERT INTO abonnement (email) VALUES (:email)");
    $stmt->bindParam(':email', $email);

    if ($stmt->execute()) {
        // Succès : email enregistré
        echo "Merci pour votre abonnement ! Un email de confirmation a été envoyé à $email.";
    } else {
        // Échec : erreur d'enregistrement
        echo "Erreur : votre email n'a pas pu être enregistré.";
    }
} else {
    // Aucun email reçu
    echo "Erreur : aucun email reçu.";
}
?>
