# Gestion scolaire

Application Laravel 12 pour gérer les élèves, enseignants, classes, matières et notes. L’authentification est fournie par Laravel Breeze et la base locale utilise SQLite.

## Installation

Prérequis : PHP 8.2+, Composer, Node.js et npm.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Si `.env` existe déjà, ne le remplace pas : vérifie seulement que `APP_KEY` est défini et que `DB_CONNECTION=sqlite`.

Ouvre ensuite `http://127.0.0.1:8000`, crée un compte, puis connecte-toi. Les écrans élèves, enseignants, classes, matières et notes sont accessibles après connexion.

Pour le développement front-end, lance `npm run dev` dans un second terminal. Pour exécuter les tests : `php artisan test`.

## Site public

La page d’accueil présente le logiciel et ses fonctionnalités, avec des liens vers la connexion et l’inscription. Les liens de navigation font défiler les sections À propos, Fonctionnalités, Services, Blog, FAQ et Contact; les données de l’application restent derrière l’authentification.

Le formulaire de contact envoie un courriel à l’adresse configurée dans les paramètres de l’établissement. Le blog public permet de rechercher et filtrer les articles publiés; les administrateurs peuvent rédiger, planifier, modifier et supprimer les articles.

## Présences

Le menu **Présences** permet de faire l’appel d’une classe pour une date donnée, de marquer les élèves présents, absents, en retard ou partis avant l’heure, et d’ajouter une justification ou une remarque. L’historique est filtrable par date et par classe.

Le menu **Admissions** permet d’enregistrer les candidatures, de les accepter ou de les refuser, puis de créer automatiquement l’élève inscrit avec son matricule et les coordonnées de son parent ou tuteur.

Le menu **Parents et tuteurs** permet de gérer les coordonnées des responsables et de relier un même parent à plusieurs élèves.

Le menu **Années scolaires** permet de gérer les dates, le statut d’ouverture ou de clôture et de sélectionner une seule année en cours.

Le menu **Programmes scolaires** permet de structurer les séquences d’apprentissage par classe, matière et année, avec objectifs, contenu, durée, méthodes d’évaluation et statut de publication.

Le menu **Frais et paiements** permet de définir des frais par classe et année scolaire, d’enregistrer des paiements partiels sans dépasser le solde dû, et d’imprimer un reçu numéroté.

Le menu **Dépenses et comptabilité** permet de consigner les dépenses par catégorie, date, fournisseur et référence; le tableau des frais affiche aussi le total des dépenses enregistrées.

Le menu **Emplois du temps** permet d’affecter un cours à une classe, une matière, un enseignant, un jour et une salle. Les chevauchements de classe, d’enseignant ou de salle sont refusés.

Le menu **Examens** permet de planifier les épreuves, d’y rattacher les notes, puis de publier les résultats après la saisie d’au moins une note.

Le menu **Bibliothèque** gère le catalogue, les exemplaires disponibles, les prêts et les retours, avec indication des prêts en retard.

Les menus **Personnel**, **Équipements** et **Communications** permettent respectivement de gérer les membres du personnel, l’inventaire du matériel et les annonces ciblées par public. Les annonces publiées peuvent être envoyées par courriel aux adresses enregistrées pour leur audience; un journal évite les renvois en double. Un serveur SMTP doit être configuré pour une livraison réelle.

Le **Transport scolaire** suit les circuits, leurs capacités et les élèves affectés. La **Cantine** gère les menus, les portions disponibles, les commandes et leur état de paiement.

La **Paie du personnel** suit les fiches par mois, les retenues, les montants nets et la confirmation du règlement. Les **Congés du personnel** enregistrent les demandes et leurs décisions, en refusant les périodes qui se chevauchent. La section Transport inclut aussi un calendrier de maintenance des véhicules et le suivi des coûts.

Le tableau **Rapports et statistiques** affiche les effectifs par classe, les présences et un résumé financier filtrable par dates.

Les **Paramètres** permettent de configurer l’identité de l’établissement, ses coordonnées, la devise et le barème maximal.

Le menu **Bulletins** calcule les moyennes pondérées par coefficient, classe les élèves d’une classe et permet l’impression ou l’enregistrement en PDF depuis le navigateur, avec filtre de période.

La section **Utilisateurs et permissions**, réservée aux administrateurs, permet de créer, modifier et supprimer les comptes et d’attribuer un rôle (administrateur, enseignant, comptable, bibliothécaire ou personnel scolaire). Les accès aux modules sont contrôlés côté serveur selon le rôle. Les comptes existants lors de la migration deviennent administrateurs; les inscriptions publiques reçoivent le rôle enseignant.

Les rapports permettent l’export CSV des élèves, des présences, des paiements et des dépenses. Les permissions filtrent les modules visibles dans le menu et contrôlent également leur accès côté serveur.

Certaines fonctions restent à développer, notamment les portails personnalisés parent/élève/enseignant, l’envoi SMS et les sauvegardes automatisées.

## Dépannage du serveur local

Si `php artisan serve` ne peut pas écouter sur les ports 8000 à 8010, essaie un autre port disponible :

```powershell
php artisan serve --host=127.0.0.1 --port=8080
```

Ouvre alors `http://127.0.0.1:8080`. Si ce port est occupé, remplace `8080` par un autre port libre.
