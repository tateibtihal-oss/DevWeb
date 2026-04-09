<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit();
}
include 'config_conn.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$contact_id = intval($_GET['id']);

$stmt = $mysqli->prepare('SELECT full_name, email, phone, address, photo FROM contacts WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $contact_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$contact = $result->fetch_assoc();
$stmt->close();

if (!$contact) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $photoPath = $contact['photo'];

    if (!empty($_FILES['photo']['name'])) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Erreur lors du téléchargement de la photo.';
        } elseif (!in_array($_FILES['photo']['type'], $allowedTypes)) {
            $error = 'Type de fichier non supporté (jpg, png, gif seulement).';
        } elseif ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
            $error = 'La photo doit faire moins de 2 Mo.';
        } else {
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $extension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $uniqueName = uniqid('contact_', true) . '.' . $extension;
            $targetFile = $uploadDir . $uniqueName;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
                $photoPath = $targetFile;
            } else {
                $error = 'Impossible de sauvegarder la photo.';
            }
        }
    }

    if (empty($full_name) || empty($email)) {
        $error = 'Les champs Nom et Email sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide.';
    } elseif (!isset($error)) {
        $stmt = $mysqli->prepare('UPDATE contacts SET full_name = ?, email = ?, phone = ?, address = ?, photo = ? WHERE id = ? AND user_id = ?');
        $stmt->bind_param('sssssii', $full_name, $email, $phone, $address, $photoPath, $contact_id, $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();
        header('Location: index.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier un contact</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="container mt-5">
    <h2><i class="fas fa-user-edit"></i> Modifier le contact</h2>
    <?php if(isset($error)): ?><div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
    <form method="POST" class="form-container" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group col-md-6">
                <label><i class="fas fa-user"></i> Nom complet</label>
                <input type="text" name="full_name" class="form-control" required value="<?php echo htmlspecialchars($contact['full_name'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Entrez le nom complet">
            </div>
            <div class="form-group col-md-6">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($contact['email'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="exemple@email.com">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label><i class="fas fa-phone"></i> Téléphone</label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($contact['phone'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="+33 6 12 34 56 78">
            </div>
            <div class="form-group col-md-6">
                <label><i class="fas fa-map-marker-alt"></i> Adresse</label>
                <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($contact['address'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="123 Rue de la Paix, Ville">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label><i class="fas fa-camera"></i> Photo du contact</label>
                <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/gif">
            </div>
            <div class="form-group col-md-6">
                <?php if (!empty($contact['photo']) && file_exists($contact['photo'])): ?>
                    <div class="current-photo">
                        <label>Photo actuelle :</label>
                        <div><img src="<?php echo htmlspecialchars($contact['photo'], ENT_QUOTES, 'UTF-8'); ?>" alt="Photo actuelle" class="contact-avatar"></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
                <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Annuler</a>
            </div>
        </div>
    </form>
</body>
</html>
<script>
// Validation côté client basique
document.querySelector('form').addEventListener('submit', function(e) {
    const email = document.querySelector('input[name="email"]').value;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (!emailRegex.test(email)) {
        alert('Veuillez entrer une adresse email valide.');
        e.preventDefault();
        return false;
    }
    
    // Animation de chargement
    const btn = document.querySelector('button[type="submit"]');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enregistrement...';
    btn.disabled = true;
});
</script>