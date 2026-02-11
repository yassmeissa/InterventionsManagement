# 📊 Structure du Projet - Détails

## ✅ Dossiers et Fichiers Créés

### 🔧 Configuration (`/config`)
```
config/
├── database.php        # Connexion PDO à MySQL
└── constants.php       # Constantes globales (APP_NAME, ROLES, etc.)
```

### 📦 Application (`/app`)
```
app/
├── controllers/
│   ├── AuthController.php           # Gestion connexion/inscription
│   └── InterventionController.php   # Gestion des interventions
├── models/
│   ├── User.php                     # Modèle utilisateur
│   └── Intervention.php             # Modèle intervention
└── views/
    ├── login.php                    # Template connexion
    ├── register.php                 # Template inscription
    └── interventions_list.php       # Template liste interventions
```

### 📚 Includes (`/includes`)
```
includes/
├── header.php          # En-tête HTML (doctype, head, body)
├── footer.php          # Pied de page et fermeture HTML
└── functions.php       # Fonctions utilitaires globales
```

### 🎨 Assets (`/assets`)
```
assets/
├── css/
│   └── main.css        # Styles globaux
├── js/
│   └── main.js         # Scripts globaux
└── images/             # Dossier pour images/icônes
```

### 📄 Fichiers Racine
```
index.php                 # Point d'entrée (redirige selon authentification)
connexion.php            # Page de connexion
inscription.php          # Page d'inscription
admin.php                # Tableau de bord admin
standardiste.php         # Interface standardiste
client.php              # Interface client
intervenant.php         # Interface intervenant
projet_php.sql          # Dump base de données
package.json            # Dépendances Node.js (TailwindCSS)
```

### 🔐 Configuration Serveur
```
.htaccess               # Configuration Apache (sécurité, cache)
.env.example            # Modèle variables d'environnement
.gitignore             # Fichiers ignorés par Git
```

### 📖 Documentation
```
README.md              # Documentation principale du projet
STRUCTURE.md           # Ce fichier
```

---

## 🚀 Comment Utiliser

### 1. **Ajouter un nouveau Contrôleur**
Créer un fichier dans `/app/controllers/MaClasse.php` :
```php
<?php
class MaClasse {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
}
?>
```

### 2. **Ajouter un nouveau Modèle**
Créer un fichier dans `/app/models/MonModele.php` :
```php
<?php
class MonModele {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
}
?>
```

### 3. **Créer une nouvelle Vue**
Créer un fichier dans `/app/views/ma_vue.php` avec du HTML/CSS.

### 4. **Ajouter une Fonction Utilitaire**
Ajouter la fonction dans `/includes/functions.php`.

---

## 🔗 Points d'Accès Principaux

| URL | Rôle | Description |
|-----|------|-------------|
| `/` | Tous | Redirection auto selon authentification |
| `/connexion.php` | Public | Formulaire de connexion |
| `/inscription.php` | Public | Formulaire d'inscription |
| `/admin.php` | Admin | Tableau de bord administrateur |
| `/standardiste.php` | Standardiste | Interface standardiste |
| `/client.php` | Client | Interface client |
| `/intervenant.php` | Intervenant | Interface intervenant |

---

## 📝 Fonctions Utilitaires Disponibles

### Authentication
- `is_logged_in()` - Vérifie si connecté
- `get_user_id()` - Récupère l'ID utilisateur
- `get_user_role()` - Récupère le rôle

### Sécurité
- `escape($data)` - Échappe XSS
- `set_flash($key, $msg)` - Définit message flash
- `flash_message($key)` - Récupère message flash

### Navigation
- `redirect($url)` - Redirige utilisateur

---

## 🛠️ Technologies Utilisées

- **Backend** : PHP 8.4+
- **Base de Données** : MySQL/MariaDB
- **Frontend** : HTML5, CSS3, JavaScript
- **CSS Framework** : TailwindCSS (optionnel)
- **Architecture** : MVC (Models, Views, Controllers)

---

**Dernière mise à jour**: 11 février 2026
