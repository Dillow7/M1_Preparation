# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003176 |
| **Nom et prénom** | RANDRIA Mirija Tsiresy |
| **Date** | 22/12/2026 |
| **Durée réelle** | 1h 35 |
| **Dépôt public** | https://github.com/Dillow7/M1_Preparation |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 10:05 23/12/2026 |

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
| 08:25 | 1 | Creation de la page HTML | Aucune |  |
| 08:50 | 2 | Creation du formulaire| Aucune | |
| 09:05 | 3 | Creation du tableau des exercices |Aucune| |
| 09:20 | 4 | Creation de la page détail | Aucune | Aucune |
| 09:45 | 4 | Creation de la page détail | Aucune | Aucune |

J ai pas vu le fichier TP donc j ai refait la seance 01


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

- Partie / niveau : Mise en forme CSS et Bootstrap des pages
- Essai seul avant le prompt : 15mn, creation des styles.
- Prompt envoyé : « ajouter les css adequates sur ces pages avec bootstrap ».
- Réponse retenue : Ajout de Bootstrap 5.3.3, d'une mise en page responsive et de styles cohérents sur les pages liste, détail et formulaire.
- Réponse rejetée ou modifiée : Aucune modification manuelle signalée après la proposition.
- Vérification effectuée : Diagnostics de l'éditeur sans erreur sur les trois pages. Les captures responsive restent à réaliser.
- Apprentissage : Les classes Bootstrap permettent de composer rapidement une grille responsive, des cartes, des boutons et des tableaux


---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| La navigation mobile ne se replie pas | Structure de navigation et attributs Bootstrap manquants | Ajouter `navbar-expand-md`, le bouton `navbar-toggler`, la cible `collapse` et le bundle JavaScript Bootstrap | Vérifier que l'identifiant ciblé correspond à celui du menu et que le bundle est chargé |
| Les champs et le tableau n'ont pas l'apparence Bootstrap | Classes de composants absentes des éléments HTML | Ajouter `form-control`, `form-select`, `table`, `table-striped`, `table-hover` et les classes de boutons | Associer les classes Bootstrap appropriées aux éléments concernés |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : Aucun défi de niveau 3 n'a été réalisé. Le travail décrit ci-dessus correspond à la partie 3, niveau 2.
- **Démarche suivie** : Sans objet pour le défi de niveau 3. Pour la partie 3, Bootstrap 5.3.3 est chargé par CDN et ses classes sont utilisées pour la navigation, le tableau et le formulaire. Aucune règle CSS personnalisée n'a été ajoutée.
- **Résultat** (captures dans `journal/seance-01/captures/`) : Sans objet pour un défi de niveau 3. Les pages ont reçu la mise en forme demandée pour la partie 3 ; les tests visuels et captures restent à réaliser.
- **Limites constatées** : Aucun défi de niveau 3 n'a été testé. Le chargement de Bootstrap par CDN nécessite une connexion Internet.

La comparaison suivante ne s'applique que si le défi C est réalisé ; Tailwind n'a pas été utilisé.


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