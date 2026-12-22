# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU001785|
| **Nom et prénom** | MALALATINA Franchette |
| **Date** | 22 Décembre 2026|
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Franchette02/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** ||

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ |☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 |Complété le squelette HTML de liste.html | Erreur 503 Service Unavailable sur validator.w3.org| Vérification locale dans Visual Studio Code : contrôler qu'il n'y a aucun soulignement rouge, que toutes les balises HTML et sémantiques sont bien fermées, et que l'affichage reste propre dans le navigateur.|
| | 2 |Création de formulaire.html (structure commune, champs, attributs) et test de la validation et des label. | | |
| | 3 | Intégré Bootstrap 5.3 dans liste.html et formulaire.html| | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse :
    Meta viewport permet au site de s'adapter automatiquement à la taille de l'écran.
    on sépare les titres du tableau avec thead et les lignes de données avec tbody pour que le site soit plus clair, plus facile à styler 

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :
    id identifie un champ unique dans la page ; name nomme la donnée envoyée au serveur, donc c'est name que PHP lira.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : À partir de 992 px , grâce à la classe navbar-expand-lg

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 5 / Niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 15min, tentative de faire fonctionner le bouton « Voir » vers detail.html, mais la page affichait toujours le detail du Video Projecteur
- **Prompt envoyé** : Comment faire pour que, si on clique sur un produit, le détail de ce produit s'affiche ?
- **Réponse retenue** (résumé) : Dictionnaire equipements (VP-001 à VP-004), lecture du paramètre ?ref= via URLSearchParams avec repli sécurisé sur VP-001, mise à jour du titre, du badge, du lien formulaire.html?ref=... et reconstruction de l'historique via replaceChildren()
- **Réponse rejetée ou modifiée** : j'ai simplement adapté les données (VP-001 à VP-004) pour correspondre exactement à la liste de mon projet.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : Clic sur « Voir » dans liste.html pour VP-001, VP-002, VP-003 et VP-004, et chaque detail s'affiche
- **Apprentissage** (une phrase, avec vos mots) : Utiliser le code dans l'URL permet d'afficher le bon produit

### Échange n° 2

- **Partie / niveau** : Partie 6 / Niveau 3
- **Essai seul avant le prompt** : 20 min, tentative de changer la couleur via les variables CSS dans css/style.css, mais tous les éléments Bootstrap  ne suivaient pas
- **Prompt envoyé** : Redéfinir la couleur primaire de Bootstrap dans style.css (bleu #222E76, vert #76B729) via les variables CSS.
- **Réponse retenue** : Placer css/style.css après le CDN Bootstrap 5.3, surcharger --bs-primary (#222E76) et --bs-success (#76B729), puis ajouter des règles ciblées pour les états (:hover, :active) et les badges.
- **Réponse rejetée ou modifiée** : Rejet de la méthode Sass / recompilation de Bootstrap
- **Vérification effectuée** : Test dans le navigateur sur index.html, liste.html, detail.html et formulaire.html pour contrôler les couleurs
- **Apprentissage** : Changer les variables CSS aide à poser les couleurs, mais il faut aussi corriger les états qui restent par défaut.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B (CharteITU — bleu #222E76 et vert #76B729)
- **Démarche suivie** : Chargement de css/style.css après Bootstrap 5.3 pour remplacer les couleurs par défaut par celles de l'ITU (#222E76 et #76B729)
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :



---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> le balise header est l'en-tête de la page,
  le balise nav contient les liens de navigation,
  le balise main est le contenu principal,
  le balise footer est le pied de page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Parce que cela permet de cliquer sur le texte pour activer le champ et d'indiquer aux lecteurs d'écran à quel champ correspond ce texte

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> Sur un écran de 500 px, col-md-6 produit une colonne en pleine largeur
  Sur un écran de 900 px, elle occupe la moitié de la ligne

**4. Différence entre `container` et `container-fluid`**

> container est centré avec une largeur limitée
  container-fluid prend toute la largeur

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> L'intérêt d'un framework CSS est de gagner du temps avec des composants prêts à l'emploi et un design responsive

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
