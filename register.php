<?php
session_start();
include 'config_conn.php';

if(isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Vérifier si le formulaire est soumis
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validation basique côté serveur
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = 'Merci de remplir tous les champs.';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $error = 'Le nom d\'utilisateur doit faire entre 3 et 50 caractères.';
    } elseif ($password !== $confirm_password) {
        $error = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($password) < 8) {
        $error = 'Le mot de passe doit comporter au moins 8 caractères.';
    } else {
        $stmt = $mysqli->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Nom d\'utilisateur déjà pris.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_stmt = $mysqli->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $insert_stmt->bind_param('ss', $username, $hashed_password);

            if ($insert_stmt->execute()) {
                $success = 'Inscription réussie ! <a href="login.php">Se connecter</a>';
            } else {
                $error = 'Erreur lors de l\'inscription. Veuillez réessayer.';
            }
            $insert_stmt->close();
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="container mt-5">
<h2><i class="fas fa-user-plus"></i> Inscription</h2>
<?php if(isset($error)) echo "<div class='alert alert-danger'><i class='fas fa-exclamation-triangle'></i> " . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</div>"; ?>
<?php if(isset($success)) echo "<div class='alert alert-success'><i class='fas fa-check-circle'></i> " . $success . "</div>"; ?>
<form method="POST">
    <div class="mb-3">
        <label><i class="fas fa-user"></i> Nom d'utilisateur</label>
        <input type="text" name="username" class="form-control" required placeholder="Choisissez un nom d'utilisateur">
    </div>
    <div class="mb-3">
        <label><i class="fas fa-lock"></i> Mot de passe</label>
        <input type="password" name="password" class="form-control" required placeholder="Au moins 8 caractères">
    </div>
    <div class="mb-3">
        <label><i class="fas fa-lock"></i> Confirmer le mot de passe</label>
        <input type="password" name="confirm_password" class="form-control" required placeholder="Répétez le mot de passe">
    </div>
    <button type="submit" name="register" class="btn btn-primary"><i class="fas fa-user-plus"></i> S'inscrire</button>
</form>
<p class="mt-3">Déjà un compte ? <a href="login.php"><i class="fas fa-sign-in-alt"></i> Se connecter</a></p>
</body>
</html>