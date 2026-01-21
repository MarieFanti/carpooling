# Touche pas au klaxon

Application intranet de covoiturage.   
Le code suit des conventions de nommage en anglais (classes, méthodes, routes, entités) pour rester proche des standards PHP et faciliter la maintenance.

## Prérequis
- PHP 8.4 (Wamp64)
- MySQL 
- Navigateur web
- `composer.phar` présent à la racine du projet 

## Installation
1. Cloner le dépôt puis placer le projet dans `C:\wamp64\www\...`
2. Créer la base de données :
   - Nom : `carpooling` 
3. Importer les scripts SQL  :
   - Script de création : `01_create_database_sql.sql`
   - Script d'alimentation des données : `02_fill_database_sql.sql`
4. Accéder au site :
   - `http://localhost/[nom_du_dossier]/index.php?page=home`

## Utilisation
- Page d’accueil : liste des trajets futurs avec places disponibles.
- Connexion : `index.php?page=login`
- Utilisateur connecté :
  - voir détails d’un trajet
  - créer un trajet
  - modifier/supprimer ses trajets
- Administrateur :
  - dashboard
  - lister utilisateurs
  - gérer agences (CRUD)
  - lister trajets et supprimer

## Comptes de démonstration
- Admin : **admin@entreprise.fr** / **admin1234**
- User : **alexandre.martin@email.fr** / **user1234**

## Structure (MVC)

index.php : front controller / routing
app/Controllers : contrôleurs
app/Models : accès base de données
app/Views : vues (layout + pages)



