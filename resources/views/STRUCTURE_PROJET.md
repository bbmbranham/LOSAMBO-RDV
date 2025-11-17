# Plateforme de Prise de Rendez-vous - Documentation des Interfaces

## Vue d'ensemble

Ce projet contient les interfaces utilisateur (frontend) pour une plateforme de prise de rendez-vous entre croyants et pasteurs. Le projet est basé sur le template **Kaiadmin Lite** avec Bootstrap 5.

## Structure du Projet

```
/home/ubuntu/
├── login.html                 # Page de connexion principale
├── admin/                     # Interfaces administrateur
│   ├── dashboard.html         # Tableau de bord admin
│   ├── manage-believers.html  # Gestion des croyants
│   ├── manage-pastors.html    # Gestion des pasteurs
│   ├── manage-admins.html     # Gestion des administrateurs
│   └── manage-roles.html      # Gestion des rôles
├── pastor/                    # Interfaces pasteur
│   ├── dashboard.html         # Tableau de bord pasteur
│   ├── create-appointment.html # Créer un rendez-vous
│   ├── manage-appointments.html # Gérer les rendez-vous
│   ├── appointment-requests.html # Gérer les demandes
│   └── reschedule-requests.html # Gérer les reprogrammations
├── believer/                  # Interfaces croyant
│   ├── dashboard.html         # Tableau de bord croyant
│   ├── view-programs.html     # Voir les programmes disponibles
│   ├── my-appointments.html   # Mes rendez-vous
│   └── appointment-history.html # Historique des rendez-vous
└── assets/                    # Ressources (CSS, JS, images)
    ├── css/                   # Fichiers CSS
    ├── js/                    # Fichiers JavaScript
    ├── img/                   # Images
    └── fonts/                 # Polices d'écriture
```

## Fonctionnalités par Type d'Utilisateur

### 1. Administrateur (`/admin/`)

L'administrateur a accès à un ensemble complet de fonctionnalités de gestion :

- **Dashboard** : Vue d'ensemble des statistiques du système
- **Gestion des Croyants** : 
  - Liste des croyants avec recherche et filtrage
  - Ajouter un nouveau croyant
  - Éditer les informations (Prénom, Nom, Téléphone, Mot de passe)
  - Supprimer un croyant
  
- **Gestion des Pasteurs** :
  - Liste des pasteurs avec détails
  - Ajouter un nouveau pasteur
  - Éditer les informations (Prénom, Nom, Téléphone, Mot de passe)
  - Supprimer un pasteur
  
- **Gestion des Administrateurs** :
  - Gérer les comptes administrateurs
  - Ajouter/Éditer/Supprimer des administrateurs
  
- **Gestion des Rôles** :
  - Définir les rôles et permissions
  - Assigner les rôles aux utilisateurs

### 2. Pasteur (`/pastor/`)

Le pasteur peut gérer ses rendez-vous et les demandes des croyants :

- **Dashboard** : Vue d'ensemble des rendez-vous et statistiques
- **Créer un Rendez-vous** :
  - Sélectionner la date et les heures (début/fin)
  - Définir le type de rendez-vous (Conseil, Prière, Étude Biblique, etc.)
  - Ajouter une description
  - Définir le nombre maximum de participants
  - Spécifier le lieu
  - Option de rendre le rendez-vous récurrent
  
- **Gérer les Rendez-vous** :
  - Liste de tous les rendez-vous programmés
  - Afficher le statut (Confirmé, Disponible, En cours)
  - Éditer un rendez-vous
  - Supprimer un rendez-vous
  
- **Demandes de Rendez-vous** :
  - Voir les demandes en attente des croyants
  - Accepter une demande
  - Demander une reprogrammation
  
- **Demandes de Reprogrammation** :
  - Voir les demandes de reprogrammation des croyants
  - Accepter la reprogrammation
  - Refuser la reprogrammation

### 3. Croyant (`/believer/`)

Le croyant peut consulter les programmes et gérer ses rendez-vous :

- **Dashboard** : 
  - Statistiques rapides (rendez-vous confirmés, en attente, etc.)
  - Accès rapide aux fonctionnalités principales
  - Rendez-vous à venir
  - Pasteurs disponibles
  
- **Voir les Programmes** :
  - Affichage des rendez-vous disponibles par pasteur
  - Informations sur chaque pasteur (spécialité)
  - Bouton pour demander un rendez-vous
  - Affichage des créneaux disponibles
  
- **Mes Rendez-vous** :
  - Liste de tous les rendez-vous (confirmés et en attente)
  - Affichage du statut de chaque rendez-vous
  - Option pour reprogrammer un rendez-vous
  - Option pour annuler un rendez-vous
  
- **Historique** :
  - Tous les rendez-vous passés et futurs
  - Statut de chaque rendez-vous (Accepté, En attente, Reprogrammé, Annulé)
  - Statistiques des rendez-vous
  - Détails complets de chaque rendez-vous

## Page de Connexion

La page de connexion (`login.html`) permet aux utilisateurs de :

1. Sélectionner leur type d'utilisateur (Administrateur, Pasteur, Croyant)
2. Entrer leurs identifiants (Email ou Téléphone)
3. Entrer leur mot de passe
4. Se connecter et être redirigé vers le tableau de bord approprié

### Redirection après connexion :
- **Administrateur** → `/admin/dashboard.html`
- **Pasteur** → `/pastor/dashboard.html`
- **Croyant** → `/believer/dashboard.html`

## Design et Responsivité

- **Framework** : Bootstrap 5
- **Template** : Kaiadmin Lite
- **Responsive** : Toutes les interfaces sont entièrement responsives et adaptées aux appareils mobiles
- **Polices** : Public Sans (Google Fonts)
- **Icônes** : Font Awesome 5

## Composants Utilisés

- **Cartes (Cards)** : Pour afficher les informations de manière structurée
- **Tableaux (Tables)** : Avec DataTables pour le tri et la pagination
- **Formulaires** : Pour la saisie de données
- **Badges** : Pour afficher les statuts
- **Boutons** : Avec différentes couleurs selon l'action
- **Modales** : Pour les confirmations et détails
- **Listes** : Pour afficher les éléments de manière lisible

## Intégration Backend

Ces interfaces sont prêtes à être intégrées avec un backend. Les points d'intégration incluent :

1. **Authentification** : Remplacer la redirection statique par une véritable authentification
2. **Appels API** : Utiliser JavaScript pour faire des appels AJAX/Fetch vers le backend
3. **Gestion d'état** : Implémenter le stockage des données utilisateur (localStorage, sessionStorage)
4. **Validation** : Ajouter une validation côté serveur pour tous les formulaires
5. **Notifications** : Implémenter des notifications en temps réel pour les demandes de rendez-vous

## Fichiers CSS et JavaScript

- **CSS** : `/assets/css/kaiadmin.min.css` (style principal)
- **Bootstrap** : `/assets/css/bootstrap.min.css`
- **Plugins** : `/assets/css/plugins.min.css`
- **JavaScript** : `/assets/js/kaiadmin.min.js` (scripts principaux)
- **jQuery** : `/assets/js/core/jquery-3.7.1.min.js`
- **DataTables** : `/assets/js/plugin/datatables/datatables.min.js`

## Instructions de Déploiement

1. Copier tous les fichiers du projet vers le serveur web
2. Assurez-vous que la structure des répertoires est préservée
3. Configurer le backend pour servir les fichiers HTML statiques
4. Remplacer les redirections statiques par des appels API réelles
5. Implémenter la gestion des sessions et des authentifications

## Notes Importantes

- Les données affichées dans les interfaces sont des exemples de démonstration
- Les boutons d'action (Accepter, Refuser, etc.) affichent actuellement des alertes
- Les formulaires ne soumettent pas de données au backend (à implémenter)
- Les tables utilisent DataTables pour une meilleure expérience utilisateur
- Toutes les interfaces utilisent le même système de navigation (sidebar)

## Support et Maintenance

Pour modifier ou ajouter des fonctionnalités :

1. Maintenez la cohérence du design avec le template Kaiadmin
2. Respectez la structure HTML et les classes Bootstrap
3. Testez la responsivité sur différentes résolutions
4. Mettez à jour la documentation lors de changements majeurs
