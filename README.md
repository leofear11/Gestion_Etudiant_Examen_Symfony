# Gestion des Étudiants — Symfony

Application web développée avec **Symfony** permettant la gestion des étudiants (ajout, modification, suppression, consultation des fiches étudiants, etc.).

## 👤 Auteur

- **Nom** : ANDRIANALY Mitia
- **Classe** : L1A
- **Matricule** : 297

## 🚀 Fonctionnalités

- Ajouter un étudiant
- Modifier les informations d'un étudiant
- Supprimer un étudiant
- Afficher la liste des étudiants
- Rechercher un étudiant

*(À compléter/ajuster selon les fonctionnalités réelles de ton projet)*

## 🛠️ Technologies utilisées

- **Symfony** (Framework PHP)
- **PHP**
- **Doctrine ORM**
- **Twig** (moteur de templates)
- **MySQL / MariaDB** (base de données)
- **Bootstrap** *(si utilisé pour le style, sinon à retirer)*

## 📦 Installation

1. Cloner le dépôt :
   ```bash
   git clone <url-du-repo>
   cd gestion-etudiant
   ```

2. Installer les dépendances :
   ```bash
   composer install
   ```

3. Configurer la base de données dans le fichier `.env` :
   ```
   DATABASE_URL="mysql://leo:Gojo@0202@127.0.0.1:3306/gestion_etudiant"
   ```

4. Créer la base de données et exécuter les migrations :
   ```bash
   symfony console doctrine:database:create
   symfony console doctrine:migrations:migrate
   ```

5. Lancer le serveur Symfony :
   ```bash
   symfony server:start
   ```

6. Accéder à l'application via :
   ```
   http://127.0.0.1:8000
   ```

## 📁 Structure du projet

```
gestion-etudiant/
├── config/
├── migrations/
├── public/
├── src/
│   ├── Controller/
│   ├── Entity/
│   ├── Repository/
│   └── Form/
├── templates/
└── README.md
```
