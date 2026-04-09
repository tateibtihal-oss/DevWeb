# 📱 Contact Book - Application Web PHP

Une application moderne de gestion de contacts avec authentification utilisateur, développée en PHP/MySQL avec une interface web élégante.

## ✨ Fonctionnalités

### 🔐 Authentification
- Inscription d'utilisateurs avec validation sécurisée
- Connexion avec hash de mot de passe (password_hash)
- Protection des sessions
- Déconnexion sécurisée

### 📇 Gestion des Contacts (CRUD)
- **Créer** : Ajouter de nouveaux contacts
- **Lire** : Afficher la liste des contacts
- **Mettre à jour** : Modifier les informations des contacts
- **Supprimer** : Supprimer des contacts avec confirmation

### 🎨 Interface Utilisateur
- Design moderne et responsive (optimisé pour desktop)
- Icônes Font Awesome
- Animations CSS fluides
- Thème dégradé violet/bleu
- Tableaux stylisés avec effets hover
- Boutons interactifs avec transitions

## 🛠️ Technologies Utilisées

- **Backend** : PHP 7+
- **Base de données** : MySQL
- **Frontend** : HTML5, CSS3, Bootstrap 4.5, Font Awesome 6
- **Sécurité** : Prepared statements, password hashing, session management

## 📁 Structure du Projet

```
Mini-Projet_contact/
├── assets/
│   └── css/
│       └── style.css          # Styles personnalisés
├── config_conn.php            # Configuration base de données
├── index.php                  # Page principale (liste contacts)
├── login.php                  # Page de connexion
├── register.php               # Page d'inscription
├── logout.php                 # Déconnexion
├── add_contact.php            # Ajouter un contact
├── edit_contact.php           # Modifier un contact
├── loginProcess.php           # Traitement connexion (ancien)
└── users.sql                  # Script création tables
```

## 🚀 Installation

### 1. Prérequis
- Serveur web (Apache/Nginx)
- PHP 7.0+
- MySQL 5.7+
- XAMPP/WAMP recommandé pour développement local

### 2. Configuration Base de Données
1. Créer une base de données `contact_book`
2. Importer le fichier `users.sql` dans phpMyAdmin
3. Vérifier la connexion dans `config_conn.php`

### 3. Configuration
- Placer le dossier dans `htdocs` (XAMPP)
- Accéder via : `http://localhost/projets_php/base de donnees/Mini-Projet_contact/`

## 🔒 Sécurité

- **Prepared Statements** : Protection contre injection SQL
- **Password Hashing** : Utilisation de `password_hash()` et `password_verify()`
- **Session Security** : Régénération d'ID de session après connexion
- **Input Validation** : Validation côté serveur et client
- **XSS Protection** : Échappement HTML avec `htmlspecialchars()`
- **CSRF Protection** : Structure préparée pour tokens CSRF

## 🎯 Utilisation

1. **Inscription** : Créer un compte utilisateur
2. **Connexion** : Se connecter avec identifiants
3. **Gestion Contacts** :
   - Voir la liste des contacts
   - Ajouter un nouveau contact
   - Modifier un contact existant
   - Supprimer un contact
4. **Déconnexion** : Se déconnecter sécurisé

## 📱 Fonctionnalités Avancées

- **Responsive Design** : Adapté desktop (optimisé pour écrans larges)
- **Animations** : Transitions fluides et effets hover
- **UX Améliorée** : Confirmations, messages d'erreur, loading states
- **Validation** : Email, longueur mots de passe, champs requis

## 🔧 Développement

### Améliorations Possibles
- [ ] Pagination pour listes longues
- [ ] Recherche/filtrage de contacts
- [ ] Export CSV des contacts
- [ ] Import de contacts
- [ ] Catégorisation des contacts
- [ ] Photos de profil
- [ ] API REST
- [ ] Tests unitaires

### Scripts Disponibles
- `users.sql` : Création des tables users et contacts

## 📞 Support

Application développée pour démontrer les concepts de :
- Authentification PHP sécurisée
- CRUD operations
- Interface utilisateur moderne
- Bonnes pratiques de développement web

---

**🎉 Prêt à gérer vos contacts de manière élégante et sécurisée !**