<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstname = trim($_POST["firstname"] ?? '');
    $lastname = trim($_POST["lastname"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $role = $_POST["role"] ?? 'user';
    if (empty($firstname) || empty($lastname) || empty($email) || empty($password)) {
   header("Location: inscription.php?erreur=champs");
   exit();
}
if (!in_array($role, ['user', 'critique'], true)) {
   exit("Rôle non autorisé.");
}

    // Vérifier si l'email existe déjà
    $sql = "SELECT * FROM users WHERE email = :email";
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'email' => $email
    ]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur) {
        header("Location: inscription.php?erreur=email");
        exit();
    }
$password = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO users (firstname, lastname, email, password, role)
       VALUES (:firstname, :lastname, :email, :password, :role)";
$requete = $pdo->prepare($sql);
$requete->execute([
   'firstname' => $firstname,
   'lastname' => $lastname,
   'email' => $email,
   'password' => $password,
   'role' => $role
]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>
<body>

    <h1>Inscription</h1>

    <?php
    if (isset($_GET['erreur'])) {

        if ($_GET['erreur'] == 'champs') {
            echo "<p style='color:red;'>Veuillez remplir tous les champs.</p>";
        }

        if ($_GET['erreur'] == 'email') {
            echo "<p style='color:red;'>Cet email existe déjà.</p>";
        }
    }
    ?>

    <form method="POST">

       <label>Prénom :</label>
    <input type="text" name="firstname" required>
    
    <label>Nom :</label>
    <input type="text" name="lastname" required>

        <label>Adresse e-mail :</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Mot de passe :</label>
        <input type="password" name="password" required>

        <br><br>

        <label>Rôle</label>
        <select name="role" required>
            <option value="user">Utilisateur</option>
            <option value="critique">Critique</option>
        </select>    

        <br><br>
        
        <button type="submit">S'inscrire</button>

    </form>

</body>
</html>