<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $objet = htmlspecialchars($_POST['objet']);
    $message = htmlspecialchars($_POST['message']);

    $to = "acadijon@gmail.com";
    $subject = $objet;
    $body = "Nom : $nom\nPrénom : $prenom\nEmail : $email\n\nMessage :\n$message";
    $headers = "From: $email";

    if(mail($to, $subject, $body, $headers)){
        echo "<p>Votre message a été envoyé avec succès !</p>";
    } else {
        echo "<p>Erreur lors de l'envoi du message. Veuillez réessayer.</p>";
    }
}
?>
