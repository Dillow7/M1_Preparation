# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU003176|
| **Nom et prénom** |RANDRIA Mirija Tsiresy |
| **Date** |23/12/2026 |
| **Durée réelle** |3h20 |
| **Dépôt public** | https://github.com/Dillow7/M1_Preparation|
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 10:05 23/12/2026 |
| **Système et version de PHP** | PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|11:10 | 1 |Création de la base SQLite, définition des tables equipements et prets avec schema.sql et connexion à la base avec PDO | Configuration de la connexion | Utilisation de inc/db.php pour centraliser la connexion PDO|
|11:35| 2 |Création de liste.php pour afficher les équipements | Difficulté à récupérer et afficher les données dynamiques |Utilisation de SELECT avec PDO, fetchAll() et foreach pour parcourir les équipements |
|12:00 | 3 |Création du formulaire de prêt avec validation des données et enregistrement en base | Erreur SQL indiquant que la colonne date_retour n'existe pas | Remplacement de date_retour par date_retour_prevue dans la requête SQL et utilisation de requêtes préparées |
|14:45 | 4 | Création de detail.php pour afficher les informations d'un équipement et l'historique de ses prêts | Difficulté à afficher la date de retour du dernier prêt"	 | Vérification des résultats SQL et distinction entre date de retour prévue et date de retour effective |
|15:20 | 5 | Factorisation de l'en-tête et du pied de page avec include pour éviter la répétition du HTML | Répétition du code commun entre plusieurs pages | Création de fichiers partagés dans inc/ et inclusion dans les différentes pages|
|08:00 | 6 |Étude des failles SQL Injection et XSS, test des vulnérabilités et mise en place des protections |Compréhension des risques liés aux entrées utilisateur et à l'affichage direct des données | Utilisation de requêtes préparées PDO contre l'injection SQL et de htmlspecialchars() via la fonction e() contre les failles XSS|
|08:50 | 7 |Réalisation du défi choisi et vérification du fonctionnement général de l'application | Vérification de la cohérence des données et du statut des équipements après un prêt	| Tests des fonctionnalités, vérification des données SQLite et correction des erreurs détectées |


### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La premiere exécution de php init.php cree et initialise la base de donnees. La deuxieme execution ne recree pas les données si elles existent deja, grace aux verifications prevues dans le script.

PDO::ERRMODE_EXCEPTION permet de declencher des exceptions en cas d'erreur SQL ou PDO, ce qui facilite la detection et la gestion des erreurs.

Le fichier .sqlite n est pas versionne car il contient des donnees locales et generees. On versionne plutot le script qui permet de recreer la base.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : <?= ... ?> est une syntaxe courte qui permet d afficher directement une valeur. Elle equivaut à <?php echo ... ?>.

(int) permet de convertir une valeur en entier, notamment pour garantir que l identifiant est un nombre et eviter certaines erreurs de type.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Apres l enregistrement, une redirection permet de revenir sur la page du formulaire sans renvoyer les donnees. Lors d'un F5, la page est simplement rechargée et le pret n'est pas enregistre une deuxieme fois.

Sans redirection,  l actualisation pourrait renvoyer le formulaire et provoquer un doublon d enregistrement.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Réponse : Le nombre de lignes identiques dépend des pages avant la factorisation. Il faut comparer les parties communes, comme l'en-tête, le menu et le pied de page.

include affiche un avertissement si le fichier est introuvable, mais le script continue. require provoque une erreur fatale et arrête le script.

Le partage de variables entre fichiers est fragile car il dépend de l ordre d inclusion et des variables disponibles, ce qui peut provoquer des erreurs ou des dependances difficiles à comprendre.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, une requête preparee protege principalement contre les injections SQL, mais elle ne protege pas contre toutes les attaques.

L échappement HTML protege contre les attaques XSS en empechant l execution de code HTML ou JavaScript malveillant. Les deux protections sont complementaires et ne sont pas interchangeables.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | 	Le formulaire refuse l'enregistrement et affiche une erreur | OUI |
| E-mail invalide | 	Le formulaire refuse l'adresse e-mail invalide  | OUI |
| Retour antérieur à la sortie | 	Le formulaire refuse les dates incohérentes |OUI  |
| Prêt valide : prêt enregistré, état de l'équipement modifié |Le prêt est enregistré et l'équipement passe à l'état prêté |OUI |
| Actualisation (F5) après enregistrement |	La page se recharge sans enregistrer un deuxième prêt |OUI |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |Le serveur refuse le prêt car l'équipement est déjà prêté | OUI|

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $sql = "SELECT * FROM equipements WHERE nom LIKE '%" . $recherche . "%'";
- **Recherche normale** (valeur saisie et resultat) : Recherche normale (valeur saisie et resultat) :
Valeur saisie : ordinateur
Résultat : les équipements contenant « ordinateur » dans leur nom sont affiches.
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : SELECT * FROM equipements WHERE nom LIKE '%' OR '1'='1%'
- **Correction appliquée** (copiez la ligne de code) : $stmt = $pdo->prepare("SELECT * FROM equipements WHERE nom LIKE :recherche");
$stmt->execute(['recherche' => '%' . $recherche . '%']);
- **Résultat après correction** : La recherche est sécurisée. Le texte saisi est traite comme une valeur et non comme du code SQL.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <?= $equipement['nom'] ?>
- **Valeur enregistrée** : <script>alert('XSS')</script>
- **Comportement observé dans la page** : Une fenêtre d'alerte JavaScript peut s'afficher lorsque la valeur est insérée dans la page HTML.
- **Explication** : 
Le navigateur interprète la balise <script> comme du code JavaScript car la valeur n'a pas été échappée avant son affichage. 
- **Correction appliquée et résultat** : <?= htmlspecialchars($equipement['nom'], ENT_QUOTES, 'UTF-8') ?>

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1
- **Essai seul avant le prompt** (durée, résultat) : 10
- **Prompt envoyé** : Comment créer et connecter une base SQLite avec PHP et PDO ?
- **Réponse retenue** Utilisation de PDO pour établir une connexion à SQLite et exécuter des requêtes SQL.
- **Réponse rejetée ou modifiée**, avec la raison : Aucune réponse rejetée.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :  Exécution de php init.php et vérification de la création de la base pret.sqlite.
- **Apprentissage** (une phrase, avec vos mots) : PDO permet à PHP de communiquer avec une base SQLite pour lire et enregistrer des données.

### Échange n° 2

- **Partie / niveau** : 2
- **Essai seul avant le prompt** : 16
- **Prompt envoyé** : Comment afficher les équipements récupérés depuis SQLite dans une page PHP ?
- **Réponse retenue** : Utilisation de SELECT, fetchAll() et foreach pour récupérer et afficher les équipements.
- **Réponse rejetée ou modifiée** :Aucune réponse rejetée.
- **Vérification effectuée** : Test de la page liste.php dans le navigateur et vérification de l'affichage des équipements.
- **Apprentissage** : PHP peut parcourir les résultats d'une requête SQL avec foreach pour afficher les données dynamiquement dans le HTML.

### Échange n° 3

- **Partie / niveau** : 4
- **Essai seul avant le prompt** (durée, résultat) : 15
- **Prompt envoyé** : Comment récupérer la date de prêt la plus récente avec SQL ?
- **Réponse retenue** (résumé) : Utilisation de ORDER BY date_sortie DESC LIMIT 1
- **Réponse rejetée ou modifiée**, avec la raison : Aucune réponse rejetée. J'ai retenu la solution proposée pour récupérer le prêt le plus récent.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Test de la requête SQL dans le code PHP avec ORDER BY date_sortie DESC LIMIT 1.
- **Apprentissage** (une phrase, avec vos mots) : DESC permet de classer les dates de la plus récente à la plus ancienne et LIMIT 1 de récupérer une seule ligne

### Échange n° 4

- **Partie / niveau** : 4
- **Essai seul avant le prompt** : 10
- **Prompt envoyé** : Pourquoi la date de retour ne s'affiche-t-elle pas alors qu'une valeur existe ?
- **Réponse retenue** : Vérification de la valeur retournée par PDO et distinction entre NULL et false
- **Réponse rejetée ou modifiée** :La première vérification a été complétée par un var_dump() pour comprendre le résultat retourné par PDO.
- **Vérification effectuée** : Test avec var_dump($dernierPret), puis vérification de $id et consultation des données de la table prets dans SQLite. Le résultat bool(false) a permis d'identifier l'absence de ligne correspondante dans certains cas.
- **Apprentissage** : Une ligne SQL peut exister sans que sa date de retour effective soit renseignée





*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Could not open input file: liste.php` | La commande `php -l liste.php` a été lancée depuis la racine du dépôt (`M1_Preparation`) au lieu du dossier `Seance-02`. Le fichier concerné est `Seance-02/liste.php` ; aucune ligne PHP n'est en cause, car le fichier n'a pas été trouvé. | Relancer la vérification depuis `Seance-02` ou donner le chemin complet du fichier. | Vérifier le dossier courant avec `pwd` avant la commande, ou utiliser des chemins absolus pour les fichiers. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : Aucun
- **Démarche suivie** : Aucun défi supplémentaire réalisé.
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** : Les fonctionnalités principales du TP sont réalisées, mais les défis supplémentaires n'ont pas été testés.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET pour la liste et la recherche (recuperer les donnees ) et POST pour la creation (envoyer les donnees)

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

>  Une requête preparee separe les instructions SQL des valeurs transmises et protege contre l injection SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Elle transforme les caracteres speciaux HTML pour empecher l execution de code injecte dans la page. Elle permet de prevenir les failles XSS dans un contexte d affichage HTML.

**4. Pourquoi rediriger après un POST réussi ?**
 
> Pour eviter qu un actualisation de page ne renvoie le formulaire et enregistre plusieurs fois le même pret.

**5. Différence entre `include` et `require`**

> include genere un avertissement si le fichier est absent et permet au script de continuer. require provoque une erreur fatale si le fichier est absent.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

>   Les requêtes SQL et la logique metier sont directement presentes dans les pages PHP.
    Certains elements HTML sont repetes dans plusieurs pages.
 
---

## 9. Bilan

- **Une notion maintenant claire** : Les requêtes préparées protègent les valeurs envoyées à SQL contre l'injection, tandis que `htmlspecialchars()` protège leur affichage HTML contre les XSS ; ces protections répondent à des risques différents.
- **Une notion encore floue** : Le fonctionnement d'une transaction avec `beginTransaction()`, `commit()` et `rollBack()`, notamment quand plusieurs mises à jour doivent réussir ensemble.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : Le typage entier du paramètre de pagination avec `PDO::PARAM_INT` dans [Seance-02/liste.php](Seance-02/liste.php#L54).
- **Part du travail assistée par l'IA** (estimation en %) : Environ 25 % du travail total (estimation à ajuster selon le temps réellement passé avec l'IA).
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. La correspondance entre l'état d'un équipement et la classe de badge Bootstrap est répétée dans plusieurs pages.
  2. Les requêtes SQL, la logique métier et le HTML sont souvent réunis dans les mêmes fichiers PHP.
  3. Le formulaire de prêt regroupe la validation, l'enregistrement en base et l'affichage des erreurs ; ces responsabilités pourraient être mieux séparées.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒|
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☒ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒|
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒|

---

## 10. Liste de contrôle avant rendu

- [ ☒] `php init.php` recrée la base sans erreur
- [ ☒] Numéro ETU renseigné en tête de journal
- [ ☒] Journal placé dans `journal/seance-02/` du dépôt public
- [ ☒] Captures dans `journal/seance-02/captures/`
- [ ☒] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ☒] Tag `seance-02` créé et poussé
