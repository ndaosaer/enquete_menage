# Système de Gestion des Enquêtes Ménages

## 1. Présentation du projet

Ce projet est une application web développée dans le cadre du module de Développement Web.  
Il permet la gestion et l’analyse des données issues d’enquêtes réalisées auprès des ménages au Sénégal.

L’application offre un système complet de :
- Gestion des ménages
- Gestion des membres
- Analyse statistique
- Visualisation graphique des données

L’objectif est de simuler une plateforme utilisée par une institution publique ou une organisation pour collecter et analyser des données socio-économiques.

---

## 2. Objectifs pédagogiques

Ce projet vise à :

- Mettre en œuvre une architecture web complète en PHP/MySQL
- Concevoir une base de données relationnelle cohérente
- Implémenter des opérations CRUD
- Appliquer une séparation claire entre HTML, CSS, JS et PHP
- Intégrer des visualisations statistiques dynamiques
- Concevoir une interface utilisateur moderne et responsive

---

## 3. Fonctionnalités principales

### 3.1 Gestion des ménages
- Ajout d’un ménage
- Consultation de la liste des ménages
- Consultation détaillée des membres
- Données socio-économiques enregistrées

### 3.2 Gestion des membres
- Ajout des membres d’un ménage
- Informations individuelles (âge, sexe, niveau d’étude, lien avec le chef)

### 3.3 Tableau de bord statistique
- Nombre total de ménages
- Revenu moyen
- Nombre moyen de membres
- Répartition par région
- Accès à l’électricité
- Types de logement
- Graphiques dynamiques avec Chart.js

### 3.4 Validation et logique métier
- Validation côté client avec JavaScript
- Restrictions sur l’âge
- Contrôle du revenu
- Vérification des dates
- Filtrage dynamique des régions et communes du Sénégal

---

## 4. Technologies utilisées

### Backend
- PHP
- MySQL

### Frontend
- HTML5
- CSS3
- JavaScript

### Visualisation
- Chart.js

### Environnement de développement
- XAMPP (Apache + MySQL)
- phpMyAdmin

---

## 5. Architecture du projet

```
enquete_menage/
│
├── connexion.php
├── header.php
├── footer.php
├── index.php
├── liste_menages.php
├── ajouter_menage.php
├── membres_menage.php
├── ajouter_membre.php
├── statistiques.php
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── img/
│   └── logo.png
│
└── README.md
```

---

## 6. Base de données

Nom de la base : `enquete_menage`

### Table menage
- id_menage (PK)
- code_menage
- nom_chef
- sexe_chef
- age_chef
- region
- commune
- nb_membres
- revenu_mensuel
- type_logement
- source_eau
- electricite
- date_enquete

### Table membre_menage
- id_membre (PK)
- id_menage (FK)
- prenom
- sexe
- age
- scolarise
- niveau_etude
- lien_chef

---

## 7. Installation locale

1. Installer XAMPP
2. Copier le dossier `enquete_menage` dans :
   ```
   C:\xampp\htdocs\
   ```
3. Lancer Apache et MySQL
4. Créer la base de données via phpMyAdmin
5. Importer le script SQL
6. Ouvrir dans le navigateur :
   ```
   http://localhost/enquete_menage/
   ```

---

## 8. Améliorations possibles

- Authentification administrateur
- Export PDF et Excel
- Filtres avancés
- Sécurisation contre injection SQL
- API REST
- Hébergement en ligne

---

## 9. Conclusion

Ce projet démontre l’intégration cohérente des technologies web côté serveur et côté client.  
Il illustre la capacité à concevoir une application complète, structurée et orientée analyse statistique.
