\- BODIN Virgile L3 MIAGE virgile.bodin@etu.univ-orleans.fr

\- GOMES CARDOSO Rui Pedro L3 MIAGE rui-pedro.gomes-cardoso@etu.univ-orleans.fr

\- AMGHAR Gassien L3 MIAGE gassien.amghar@etu.univ-orleans.fr

\- FAURE-BIGNOLAS Guerric L3 MIAGE guerric.faure-bignolas@etu.univ-orleans.fr

**COMMANDES A EXECUTER LORS DE LA PREMIERE UTILISATION DE L'APPLICATION FINALE**
- 'symfony composer install'
- 'rm migrations/Version*.php' (ne pas faire si le dossier migration est vide)
- 'symfony console doctrine:database:drop --force'
- 'symfony console m:mig'
- 'symfony console d:m:m'
- 'symfony console doctrine:fixtures:load'

**COMPTES ADMIN/MEDECIN/PATIENT POUR POUVOIR TESTER LES FONCTIONNALITES DE RECHERCHE**

**admin** (role admin) :
- email : admin@gmail.com
- mdp : admin123
- numéro_sécurité_sociale : 100000000000000
- prénom : admin
- nom : admin

**medecin** (role medecin) :
- email : medecin@gmail.com
- mdp : medecin123
- numéro_sécurité_sociale : 100000000000001
- prénom : Docteur
- nom : House

**patient** (role patient) : 
- email : loulergue@gmail.com
- mdp : loulergue123
- numéro_sécurité_sociale : 111111111111111
- prénom : Fréderic
- nom : Loulergue

**EXTENSION**

L'extension que nous souhaitons développer est un **marché noir fictif** de vente de médicament en tout genre qui sera accessible via la navbar du site. Ce marché noir sera pourvu d'un **panier simple** avec possibilité d'achat. Les médicaments acheté pourront être **utilisés dans le formulaire de traitement pour les préscrires**. Les medecins et les administrateurs pourrons **rajouter des articles à vendre** et pourront consulter leurs articles en ventes dans un onglet différent.

**FONCTIONNALITE DE L'EXTENSION**

L'extension permet d'accéder au marché noir après un onglet d'avertissement accompagné d'un compte à rebours.

À la première visite, un script de chargement se lance automatiquement pour une expérience plus immersive.

Chaque article disponible peut être ajouté au panier. Depuis l'onglet **Panier**, vous pouvez :

- Ajouter ou retirer des quantités via les boutons `+` / `-`
- Supprimer des articles
- Finaliser votre achat afin d'utiliser les objets acquis et les affecter à des traitements via le formulaire de traitement. La quantité achetée est bien prise en compte — si vous achetez 2 fois le même article, vous pourrez l'affecter 2 fois.


Vente d'article : 

Il est désormais possible de mettre des articles en vente sur le marché.

Pour ce faire :

1. Rendez-vous dans l'onglet `Mes Articles`
2. Cliquez sur `Ajouter un item`
3. Une fois ajouté, votre article sera visible et achetable par les autres utilisateurs du marché noir


**QUESTION 1 (BODIN VIRGILE)**

- Initialisation du dépôt git, de gitignore et attribute
- Initialisation du projet Symfony via la commande -> `symfony new medico --webapp`
- Démarrage test de l'application via la commande -> `symfony server:start --port=8000 --allow-all-ip`
- Test de l'URL -> http://localhost:8080/ Tout fonctionne

**QUESTION 2 (AMGHAR Gassien)**

- Création du controleur 'AboutController' pour la page About.
- Création du template about.
- Utilisation de la commande : `symfony console make:controller AboutController` pour leurs créations.
- Test de l'URL -> http://localhost:8080/about

**QUESTION 3 (GOMES CARDOSO Rui Pedro)**

- Création du modèle Consultation avec la commande : `symfony console make:entity Consultation`
- Création des migration avec la commande : `symfony console make:migration`
- Utilisation de la commande : `symfony console doctrine:migration:migrate` pour faire les migration doctrine

**QUESTION 4 (FAURE--BIGNOLAS Guerric)**

- Si erreur de migration :
  - 'rm migrations/Version\*.php'
  - 'symfony console doctrine:database:drop --force'
  - 'symfony console m:mig'
  - 'symfony console d:m:m'
- Ajout de phpFaker avec : `symfony composer require fakerphp/faker`
- Ajout pour les fixtures : `symfony composer require doctrine/doctrine-fixtures-bundle --dev`
- Ajout des Fixtures et créations de AppFixtures.php
- Executions des fixtures avec `symfony console doctrine:fixtures:load`

**QUESTION 5 (BODIN Virgile)**

- Récupération des modifications effectuées dans le composer.json (notamment pour récupérer la dépendance faker) via la commande -> symfony composer install
- Execution de la commande -> `symfony console doctrine:migrations:migrate` pour récupérer les migrations
- Execution de la commande -> `symfony console doctrine:fixtures:load` pour récupérer le jeu de donné
- Création du Controller ConsultContoller via la commande `symfony console make:controller ConsultController`
- Modification du template show.html.twig afin d'afficher les consultations
- Test des différents URL -> http://localhost:8080/consults/n ou n est un id de consultation ainsi que le retour au /about

**QUESTION 6 (AMGHAR Gassien)**

- Ajout de la méthode index pour permettre l'affichage de la page index à l'URL `consults/`.
- Ajout du template `index.html.twig` pour gérer l'affichage de la page affichant la liste des consultations.
- Modification du template show.html.twig afin que le bouton de retour nous renvoie bien à l'URL `consults/`.

**QUESTION 7 (GOMES CARDOSO Rui Pedro)**

- Ajout de la méthode 'new' pour gerer la création d'une consultation à l'URL `consults/new` via les méthodes GET et POST.
- Création de la classe de formulaire 'ConsultationType' incluant des contraintes de validation ('Assert\NotBlank' pour l'age et 'Assert\Positive' pour la description).
- Remplissage automatique de la date dans le contrôleur avec ('new \DataTime())
- Création du template 'new.html.twig' et de '\_form.html.twig' pour l'affichage

**QUESTION 8 (FAURE--BIGNOLAS Guerric)**

- Ajout de la méthode du controller `delete` et `confirmDelete` pour supprimer et la page de confirmation de suppression (`/consults/n/delete`)
- Ajout des Templates associées
- Ajout des liens dans l'index et le page de détails des consultations

**QUESTION 9 (BODIN Virgile)**

- Ajout de la méthode `edit` dans le controller afin de modifier la consultation sans modifier la date de création originale
- Ajout du template de modification `edit.html.twig`
- Ajout des liens dans l'index et la page de détail individuelle

**QUESTION 10 (AMGHAR Gassien)**

- Création de l'entité Traitement avec la commande : `symfony console make:entity Traitement`.
- Utilisation de `Assert\Choice` pour valider les valeurs possibles de l'attribut contenant.
- Deux attributs distincts pour gérer la posologie : dosage (int) pour la quantité et instructions_posologie (text) pour la description détaillée.
- Génération de la migration avec la commande : `symfony console make:migration`.
- Application de la migration en base de données avec la commande : `symfony console doctrine:migrations:migrate`.

**QUESTION 11 (GOMES CARDOSO Rui Pedro)**

- Utilisation de la commande `symfony console make:crud Traitement` pour creer le controleur et les page twig
- Modification dans le controleur des routes pour quel corresponde au URL donnée dans le sujet
- Creation d'un bouton de confirmation pour delete un traitement a une consultation

**QUESTION 12 (FAURE--BIGNOLAS Guerric)**

- Ajout des fonctionnalités security avec : 'symfony composer require symfony/security-bundle'
- Modifications du security.yaml pour ajouter les roles
- Creation du User et ajout de ses propriétés ('symfony console make:user')
- Ajout du hashage des password
- Ajout des fixtures :
  - admin -> ( email: "admin@gmail.com" mdp : "admin123" )
  - medecin -> (email: "medecin@gmail.com" mdp : "medecin123")
  - patient -> (email : "patient[1 à 5]@gmail.com" mdp : "patient123" )

**QUESTION 13 (BODIN Virgile)**

- Création du formulaire et du template de login via la commande `symfony console make:security:form-login`
- Création du formulaire et du template d'inscription via la commande `symfony console make:registration-form`
- Edition des fichiers crées par ces commandes symfony pour correspondre au comportement voulu (redirection après login, logout) notamment dans le fichier security.yaml
- Modification du base.html.twig pour ajouter une nav bar simpliste affichant l'utilisateur connecté courant, ainsi qu'offrant la possibilité de se déconnecter
- Ajout des champs en tête de l'entité User afin d'avoir un système d'erreur plus amical qu'une cessation de l'application brute à cause des contraintes d'unicité des tables de BDD
  `#[UniqueEntity(fields: ['email'], message: 'Il existe déjà un compte avec cet email')]`
  `#[UniqueEntity(fields: ['ssn'], message: 'Ce numéro de sécurité sociale est déjà utilisé')]`

**QUESTION 14 (FAURE--BIGNOLAS GUERRIC)**

- Ajout des relations ManyToOne entre consultations et User pour patient et medecin
- (Lorsqu'un patient ou un medecin est supprimée, la consultation et les traitements seront supprimées grace à cascade:['remove'])
- Lorsqu'une consultation est supprimée, les traitements associées sont également supprimées grace à #[ORM\JoinColumn(onDelete:'CASCADE')] et cascade:['remove']
- Ajout dans les templates de la visualisations du patient et medecin lié à la consultation
- Ajout de la fonctionnalité de suppréssion du user de la consultation dans le show pour tester le delete en cascade
- Modif du form + \_toString dans User

**QUESTION 15 (GOMES CARDOSO Rui Pedro)**

- Implémentation de vérifications strictes dans le controleur avec des testes sur les roles avec une variable 'isTOTO' (vérification que l'utilisateur est bien l'auteur de la consultation/traitement) pour sécuriser les routes
- Ajout dans les page twig du moyen de vérifications pour ne plus afficher les button selon les roles `{% if is_granted('ROLE_MEDECIN') or is_granted('ROLE_ADMIN') %}`
- Changement en Francais des page twig de traitement générer par CRUD
- Quelque modification dans les Form pour plus pouvoir chosir le medecin de la consultation quand il la crée + que le traitement soit mis auto au patient de la consultation sans pouvoir chosiri
- Remplacement des exceptions brutes par des messages Flash `addFlash`

**QUESTION 16 (AMGHAR Gassien)**

- Création du contrôleur `Home` via la commande `symfony console make:controller` pour une page d'accueil accessible à l'URL racine (`/`).
- Ajout de `symfony console import:map:require boostrap` afin de récupérer la dépendance bootstrap
- Modification de l'ensemble des templates Twig afin d'améliorer l'esthétique du site.
- Amélioration du template `base.html.twig` qui sert de base à tous les autres templates.
- Modification des redirections pour que le bouton principal de la navbar renvoie vers l'URL racine (`/`).

**QUESTION 17 (BODIN Virgile)**

- Création d'un Paginator dans les repository de Consultation et Traitement en se basant sur la documentation `https://symfony.com/doc/current/the-fast-track/en/10-twig.html#paginating-the-comments`
- Modification des Controller de Consultation et Traitement afin de retourner le paginator aux templates
- Modification des templates pour y incorporer les paginators

**QUESTION 18 (FAURE--BIGNOLAS GUERRIC)**

- Modification du Controller menu pour récupérer l'integralité des user de roles patients, et les patients du medecin connecté
- Ajout dans UserRepository de la fonction findByRole sur base de la fonction donnée par symfony
- Ajout dans le twig du menu home pour l'affichage des patients, et possibilitté de supprimer si admin

**QUESTION 19 (GOMES CARDOSO Rui Pedro)**

- Ajout dans les fichier Repository de méthode pour recuperer des element avec une `createQueryBuilder`
- Mise a jour des controleur pour récupérer ce que l'utilisateur tape
- Ajout dans les page twig des élément pour voir la barre de recherche

**QUESTION 20 (AMGHAR Gassien)**

- Modification du `HomeController` pour pouvoir recuperer tout les utilisateurs.
- Ajout d'un methode pour rechercher parmis tout les utilisateurs dans `UserRepository` via Nom/Prénom/Num Secu/Adresse Mail.
- Modification du twig `index home` pour pouvoir utiliser la recherche d'un utilisateur par un admin.

**QUESTION 21 (BODIN Virgile)**

- Modification de l'entité Traitement -> Ajout de méthodes permettant de calculer la date de fin d'un traitement via la date de la consultation + la durée du traitement
  - Utilisation de la documentation https://www.php.net/manual/en/datetime.modify.php pour modifier un objet de type date
- Modification du Repository Consultation pour ajouter la possibilité de paginer par nom de médecin et par date de consultation
- Modification du controller de Consultation pour renvoyer aux template les nouvelles options
- Modification du controller de Traitement pour envoyer les elements de filtrage par en cours/terminé
- Modification du template consult/index.html.twig pour ajouter les boutons Date / Medecin pour le tri
- Modification du template traitement/index.html.twig pour ajouter les boutons de filtre par traitement en cours/terminé
- Aggrandissement substantiel du lot de fixtures pour que chaque patient ai des consultations, et que chaque consultation ai au moins 10 traitement afin de proposer le test de la pagination directement

**QUESTION 22 (FAURE--BIGNOLAS GUERRIC)**

- Description de l'extension et ajout des commandes pour la première execution

**QUESTION 23 (BODIN Virgile)**

- Création de l'entité ItemMarcheNoir afin de représenter un item du marché noir
- Création de l'entité StockMedecin afin de représenter le stock personnel d'un médecin
- Création du Repository ItemMarcheNoirRepository, ainsi que de quelques méthodes auxilliaire de recherche
- Modification de l'entité Traitement pour lier un traitement à chaque stock personnel des médecins pour affichage du stock personnalisé de chaque médecin lors de la délivrance d'un traitement
- Création du Repository StockMedecinRepository, ainsi que de quelques méthodes de recherche

**QUESTION 23 (BODIN Virgile)**

- Import des images des items du shop dans le dossier public/images/marche-noir
- Modification de l'AppFixtures afin de rajouter la création des items de base du marché noir

**QUESTION 23 (BODIN Virgile)**

- Création des deux fichiers javascript permettant un affichage console + un compte à rebours
- Création du MarcheNoirController afin de gérer la navigation vers le marché noir en vérifiant via une fonction privée si l'user est bien medecin ou admin pour y laisser l'accès
- Création des templates de base du marché noir avec un style css personnalisé
- Découverte d'une fuite du CSS vers le site de base lors de l'EXIT du marché noir causé par l'importmap.php qui récupère turbo. Ajout de la contrainte data-turbo=false -> https://turbo.hotwired.dev/reference/attributes pour forcer le rechargement complet des pages

**QUESTION 23 (BODIN Virgile)**

- Récupération dans le controller du marché noir de tout les items listés sur le marché
- Affichage dans le template des items via une double vérification
  - {% if item.imageName %} -> Pour les items du marché de "base" on va chercher l'image dans les fichiers public/images/marche-noir
  - {% else %} -> L'image est un BLOB stocké directement en BD, on ira donc le récupérer via l'id de l'ItemMarcheNoir pour le restituer

**QUESTION 23 (BODIN Virgile)**

- Ajout dans le controller des methodes permettant d'ajouter un item au panier, de le retirer, de vider le panier et d'afficher la page du panier
- Ajout dans le template du shop de l'affichage du panier + le nombre d'article si > 0
- Ajout du template panier permettant d'afficher le détail du panier avec placement des boutons pour un futur ajout +/- et valider achat

**QUESTION 23 (GOMES CARDOSO Rui Pedro)**

- Ajout du Form pour ajouter un nouvelle item au marché noir avec l'utilisation de 'mapped : false' dans l'ajout du ficher pour pouvoir le gerer dans le controleur l'image en la divisant en 'MimeType' et en 'ImageBlob'
- Ajout dans le controleur de la route '/marche-noir/new' pour ajouter un item + set de l'image grace a la récuperation du UploadFile du form
- Ajout dans le controleur de la methode showImage pour retrouver une image dans le serveur qui sera renvoyer par une response
- Ajout des page twig pour le form de l'ajout de l'item

**QUESTION 23 (FAURE--BIGNOLAS GUERRIC)**

- Ajout du templates "Mes articles" qui repertorie les articles mis en vente par le medecin/admin
- Modification des templates pour afficher uniquement les articles mis en ventes par les autres utilisateurs
- Ajout des fonctions de suppressions et de modifications des articles si on en est le vendeur

**QUESTION 24 (AMGHAR Gassien)**

- Ajout de la méthode `valider()` dans MarcheNoirController afin de valider l'achat et de lié le médicament au `StockMedecin`.
- Ajout des méthodes `incrementer` & `decrementer` pour faire fonctionner les boutons +/- du panier.
- Modification du new dans `TraitementController` pour gerer l'ajout d'un item du marché noir au formulaire de nouveau traitement.
- Modification du form de traiment pour pouvoir séléctionner un item du marché noir.
- Modification des templates afin d'afficher toutes ces modifications.
