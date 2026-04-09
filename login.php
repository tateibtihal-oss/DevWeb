<?php
session_start();
include 'config_conn.php';

if(isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Vérifier si le formulaire est soumis
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = 'Merci de renseigner tous les champs.';
    } else {
        $stmt = $mysqli->prepare('SELECT id, username, password FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Mot de passe incorrect';
            }
        } else {
            $error = 'Utilisateur non trouvé';
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="container mt-5">
<h2><i class="fas fa-sign-in-alt"></i> Connexion</h2>
<?php if(isset($error)) echo "<div class='alert alert-danger'><i class='fas fa-exclamation-triangle'></i> " . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</div>"; ?>
<form method="POST">
    <div class="mb-3">
        <label><i class="fas fa-user"></i> Nom d'utilisateur</label>
        <input type="text" name="username" class="form-control" required placeholder="Entrez votre nom d'utilisateur">
    </div>
    <div class="mb-3">
        <label><i class="fas fa-lock"></i> Mot de passe</label>
        <input type="password" name="password" class="form-control" required placeholder="Entrez votre mot de passe">
    </div>
    <button type="submit" name="login" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Se connecter</button>
</form>
<p class="mt-3">Pas de compte ? <a href="register.php"><i class="fas fa-user-plus"></i> S'inscrire</a></p>
</body>
</html>