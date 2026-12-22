# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003176 |
| **Nom et prénom** | RANDRIA Mirija Tsiresy |
| **Date** | 22/12/2026 |
| **Durée réelle** | 1h 45 |
| **Dépôt public** | https://github.com/Dillow7/M1_Preparation |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 11:19 22/12/2026 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 10:05 | 1 | Creation de la page HTML des seances | Aucune | Structure HTML mise en place |
| 10:20 | 2 | Creation du formulaire de nouvelle séance  | Blocage entre utiliser checkbox ou radio| Utilisation de Checkbox car il peut etre decocher|
| 10:35 | 3 | Creation du tableau des exercices | Répétition des groupes musculaires | Utilisation de rowspan |
| 10:55 | 4 | Creation de la page détail | Organisation des informations | Utilisation d'un tableau HTML |



### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : - meta viewport permet d'adapter l affichage d une page web a la largeur de l ecran,        notamment sur les telephones, afin d obtenir un affichage responsive.
            - thead et tbody permettent de separer l en-tête du tableau de son contenu, facilitant ainsi l organisation, la lisibilite et la mise en forme du tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :- id identifie un element HTML de maniere unique dans la page. Il sert notamment au CSS et   au JavaScript.
            - name definit le nom d un champ envoye lors de la soumission d un formulaire.
            - PHP utilisera name pour recuperer les donnees avec $_POST ou $_GET.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : - Avec Bootstrap, la navigation se replie generalement sous 768 px avec la classe navbar-expand-md.
            - Cette classe definit le seuil a partir duquel la barre de navigation s affiche sous forme étendue plutot que repliee.

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- Partie / niveau : Tableau des exercices
- Essai seul avant le prompt : 10 min, création d'un tableau avec répétition des groupes musculaires.
- Prompt envoyé : « Comment regrouper pectoraux avec les 3 exos sans écrire pectoraux 3 fois ? »
- Réponse retenue : Utilisation de rowspan pour fusionner plusieurs lignes dans une cellule.
- Réponse rejetée ou modifiée : Aucune.
- Vérification effectuée : Affichage du tableau dans le navigateur.
- Apprentissage : L'attribut rowspan permet de fusionner verticalement plusieurs cellules d'un tableau HTML.

### Échange n° 2

- Partie / niveau : Création des données d'une séance
- Essai seul avant le prompt : 0 min, création des exercices dans chaque balise <li>
- Prompt envoyé : « Créer les exos a faire pour tous les jours de la semaine selon les groupes musculaires. »
- Réponse retenue : Proposition d'un programme de musculation réparti par jour et par groupe musculaire, avec plusieurs exercices dans chaque liste.
- Réponse rejetée ou modifiée : Modification de la structure en tableau HTML avec des cases à cocher pour sélectionner les exercices.
- Vérification effectuée : Vérification de l'affichage des exercices dans le navigateur.

### Échange n° 3

- Partie / niveau : Mise en forme CSS et Bootstrap des pages
- Essai seul avant le prompt : 7mn, creation des styles.
- Prompt envoyé : « ajouter les css adequates sur ces pages avec bootstrap ».
- Réponse retenue : Ajout de Bootstrap 5.3.3, d'une mise en page responsive et de styles cohérents sur les pages liste, détail et formulaire.
- Réponse rejetée ou modifiée : Aucune modification manuelle signalée après la proposition.
- Vérification effectuée : Diagnostics de l'éditeur sans erreur sur les trois pages. Les captures responsive restent à réaliser.
- Apprentissage : Les classes Bootstrap permettent de composer rapidement une grille responsive, des cartes, des boutons et des tableaux.


---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Le groupe musculaire se répète dans chaque ligne | Mauvaise organisation du tableau | Utiliser rowspan | 	Bien structurer le tableau avant de coder  |
| Le tableau HTML est mal aligné | Mauvaise utilisation des balises tr et td | Corriger la structure des lignes et cellules | Vérifier la fermeture des balises HTML

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : Mise en forme des trois pages avec Bootstrap. La lettre correspondant à ce défi est à vérifier dans la consigne du TP.
- **Démarche suivie** : Ajout de Bootstrap 5.3.3 via CDN, puis utilisation de classes pour la navigation, la grille, les cartes, les tableaux et les formulaires. Ajout de quelques règles CSS personnalisées.
- **Résultat** (captures dans `journal/seance-01/captures/`) : Une présentation cohérente a été appliquée aux trois pages avec les classes responsive de Bootstrap. Les tests visuels et captures à 360, 768 et 1280 px restent à faire.
- **Limites constatées** : Le CDN nécessite une connexion Internet. Tailwind n'a pas été utilisé dans cette réalisation ; sa comparaison reste donc théorique.

Pour le défi C (Tailwind), cette comparaison est indicative : Tailwind n'a pas été testé dans ce travail.

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste | 92 occurrences de noms de classes | Non mesuré : page non réalisée avec Tailwind |
| Lisibilité du HTML | Classes de composants reconnaissables, avec quelques longues listes de classes | Non évaluée ici ; les classes utilitaires peuvent rendre les attributs `class` longs |
| Rapidité pour obtenir un premier résultat | Rapide grâce aux composants et styles prédéfinis | Non évaluée ici ; rapide une fois les utilitaires maîtrisés |
| Liberté de personnalisation | Personnalisation possible avec CSS et thème Bootstrap | Non évaluée ici ; granularité élevée avec les classes utilitaires |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**
<main> Contenu principal
<br> Se mettre a la ligne
<li>Pour faire la  liste 
<Table> Pour creer un tableau

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**
Le fait de cliquer sur le libelle active le champ et ameliore l accessibilite.

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**
col-md-6 occupe toute la largeur a 500 px. A 900 px, la largeur devient la moitie.

**4\. Différence entre `container` et `container-fluid`**
container a une largeur maximale qui varie selon les breakpoints.container-fluid prend toute la largeur disponible.

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**
Style CSS a la priorite

**6\. Intérêt et coût d'un framework CSS**
Un framework CSS accelere la creation d interfaces coherentes et responsive.
---

## 7\. Bilan

- **Une notion maintenant claire** : La structure complete HTML (rowspan, checkbox,...)
- **Une notion encore floue** : L'utilisation de Bootstrap 
- **Part du travail assistée par l'IA** (estimation en 30%) :  
- **Question à poser en début de séance 2** : Comment relier php a sqlite

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☒ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☒|

---

## 8\. Liste de contrôle avant rendu

- [☒] Pages validées sans erreur  
- [☒] Numéro ETU renseigné en tête de journal  
- [☒] Journal placé dans `journal/seance-01/` du dépôt public  
- [☒] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [☒] Sources placées dans `seance-01/`, commits poussés  
- [☒] Tag `seance-01` créé et poussé