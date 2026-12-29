# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU001785|
| **Nom et prénom** | MALALATINA Franchette |
| **Date** | 28/12/2026|
| **Durée réelle** | |
| **Dépôt public** |https://github.com/Franchette02/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows, php version 8.3 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☒ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 14:05| 1 | Complété schema.sql,inc/db.php, init.php , exécuté php init.php deux fois |Ne pas savoir quelles constantes PDO mettre dans les trous de inc/db.php | Je fais la recherche et je fais PDO::ERRMODE_EXCEPTION (erreurs explicites) et PDO::FETCH_ASSOC (tableaux associatifs)|
| 14:55| 2 |Transformé liste.php pour lire les équipements depuis SQLite avec PDO | Affichage propre lorsque la liste est vide | Ajout d'une condition empty() dans tbody
|18:05 | 3 |Réalisation des exigences du cahier des charges sur formulaire.php et tests | Échec de l'insertion à cause de date_retour (:date_retour dans $sqlInsert au lieu de date_retour_prevue)| Modification de :date_retour en :date_retour_prevue|
| | 4 |Implémentation de detail.php | | |
| | 5 | Création de inc/header.php et inc/footer.php; factorisation de liste.php, formulaire.php et detail.php avec include,| | |
| | 6 | Ajout d'un champ GET q dans liste.php (test SQLi concaténé vs préparé) et test XSS sur emprunteur dans detail.php| pourquoi %' OR '1'='1 affichait toute la liste au lieu de 0 ligne| Vérification de la requête LIKE '%%' OR '1'='1%' (OR vrai sur LIKE '%%'), puis correction avec prepare / execute et remise de e() |
| | 7 | Implémentation du Défi A : ajout du bouton « Enregistrer le retour » en POST dans detail.php et création de retour.php| | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**
```text
> Réponse : La première exécution crée le fichier data/pret.sqlite, les tables et les 4 équipements de départ ; la seconde exécution affiche le même message sans erreur et remet tout à zéro sans doublon grâce à DROP TABLE IF EXISTS dans schema.sql.
ERRMODE_EXCEPTION affiche les erreurs SQL au lieu de les cacher. 
Le fichier .sqlite n'est pas versionné car c'est une base locale générée à partir de schema.sql et init.php
```

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**
```text
> Réponse : <?= ... ?> est simplement un raccourci syntaxique pour <?php echo ... ?>

`(int)` devant `$eq['id']` parce que (int) transforme la valeur en nombre entier pour éviter du texte ou d'autres caractères dans l'URL
```

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : À l'actualisation (F5) après l'enregistrement, le navigateur recharge simplement liste.php sans renvoyer le formulaire ni créer de doublon dans prets.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**
```text
> Réponse : Avant la factorisation, 28 lignes d'en-tête/navigation et 9 lignes de pied de page étaient répétées sur chaque page.
"include" émet un warning et laisse le script continuer si le fichier est absent, alors que "require" lève une erreur fatale  et stop l'exécution.
Partager des variables comme $title et $pageActive sans contrat explicite est fragile
```

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, une requête préparée ne suffit pas à elle seule à protéger l'application : elle empêche l'injection SQL en séparant la requête de ses paramètres, mais ne bloque pas le XSS lors de l'affichage HTML. L'échappement HTML et la requête préparée ne sont pas interchangeables : ils protègent deux couches différentes (la base de données pour les requêtes préparées, le rendu navigateur pour htmlspecialchars / e())

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide |Message d'alerte: Le nom de l'emprunteur est obligatoire.L'adresse e-mail n'est pas valide.Les deux dates sont obligatoires. | oui|
| E-mail invalide | Alerte navigateur sur le type d'e-mail(par exemple: rakoto@)| oui|
| Retour antérieur à la sortie | Message d'alerte: "La date de retour prévue ne peut pas être antérieure à la date de sortie" |oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié |Redirection vers liste.php, RP-003 passé à Prêté (badge jaune) | oui|
| Actualisation (F5) après enregistrement | le navigateur recharge simplement liste.php (requête GET) sans renvoyer le formulaire ni créer de doublon dans prets|oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Message d'alerte: "L'équipement sélectionné n'est pas disponible"| oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";
- **Recherche normale** (valeur saisie et résultat) : 
```text
Valeur saisie: "Ras" 
Resultat: Raspberry Pi 4 est uniquement l'équipement correspondant
```

- **Recherche `' OR '1'='1`** : 
```text 
requête obtenue : SELECT * FROM equipements WHERE designation LIKE '%%' OR '1'='1%' ORDER BY reference
résultat affiché : affichage de tous les équipements 
explication : la concaténation ferme la chaîne LIKE et ajoute un OR évalué comme vrai sur LIKE '%%', modifiant la logique de la clause WHERE
```
- **Correction appliquée** (copiez la ligne de code) : $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference'); $stmt->execute([':q' => '%' . $q . '%']);
- **Résultat après correction** : %' OR '1'='1 est cherché comme un simple texte, sans modifier la requête SQL ni afficher toute la liste.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <strong><?= $pret['emprunteur'] ?></strong>
- **Valeur enregistrée** : <script>alert('XSS')</script>
- **Comportement observé dans la page** : exécution du script côté navigateur (alert XSS) lors de l'ouverture de detail.php
- **Explication** : sans échappement HTML, la chaîne saisie est insérée brute dans le DOM et interprétée comme du code JavaScript
- **Correction appliquée et résultat** : <strong><?= e($pret['emprunteur']) ?></strong> ; ; après rechargement, la boîte alert n'apparaît plus et la chaîne s'affiche

---

## 5. Journal IA

### Échange n° 1

- **Partie / niveau** : Partie 3 Formulaire d'emprunt
- **Essai seul avant le prompt** : implémentation du formulaire et tests, puis blocage sur l'échec d'insertion lors de l'enregistrement d'un prêt
- **Prompt envoyé** : pourquoi l'insertion échoue dans $sqlInsert sur formulaire.php
- **Réponse retenue** : remplacer :date_retour par :date_retour_prevue pour correspondre au nom de colonne date_retour_prevue
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : faire des tests du formulaire
- **Apprentissage** : une faute de frappe sur un paramètre nommé de requête préparée suffit à faire échouer l'insertion même si les champs du formulaire sont valides

### Échange n° 2

- **Partie / niveau** : Partie 7 · Défi A 
- **Essai seul avant le prompt** (durée, résultat) : lecture de detail.php pour repérer l'historique des prêts et la logique de mise à jour
- **Prompt envoyé** : Quelle démarche suivre pour enregistrer un retour de prêt en POST avec transaction PDO et redirection ?
- **Réponse retenue** (résumé) : ajouter id dans $stmtPrets, formulaire POST sur les prêts en cours, création de retour.php avec contrôle 405, transaction PDO (beginTransaction / commit / rollBack) et redirection PRG. 
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : clic sur « Enregistrer le retour » dans le navigateur puis accès direct en GET sur retour.php pour vérifier le statut 405
- **Apprentissage** (une phrase, avec vos mots) : Une transaction PDO fait que la clôture du prêt et le retour de l'équipement en « Disponible » réussissent ensemble ou s'annulent tous les deux en cas d'erreur.



---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Impossible d'enregistrer le prêt pour le moment| Incohérence entre date_retour dans $sqlInsert et :date_retour_prevue /|Remplacer :date_retour par date_retour_prevue dans INSERT | Vérifier les noms de colonnes dans schema.sql avant d'écrire les requêtes préparées|

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A. Retour de prêt
- **Démarche suivie** :
```text 
Ajout de id dans $stmtPrets (detail.php) et d'un bouton POST « Enregistrer le retour » (pret_id, equipement_id) sur les prêts en cours.

Création de retour.php : accepte uniquement POST (405 sinon), valide les IDs, met à jour prets et equipements dans une transaction PDO (beginTransaction / commit / rollBack), puis redirige vers detail.php?id=....
```
- **Résultat** (captures dans `journal/seance-02/captures/`) : après clic sur « Enregistrer le retour », la page detail.php se recharge avec la date de retour du jour (rendu le ...) et l'état repasse à Disponible. Un accès direct en GET sur retour.php renvoie bien 405 Méthode non autorisée
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET passe les données dans l'URL (il sert par exemple à charger un équipement sur detail.php?id=...dans l'application)
POST envoie les données dans le corps de la requête (par exemple: pour enregistrer le retour via retour.php)

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Parce qu'elle sépare la requête SQL des données saisies, ce qui empêche l'injection SQL

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Il convertit les caractères spéciaux en entités HTML pour éviter la faille XSS

**4. Pourquoi rediriger après un POST réussi ?**

> Pour éviter d'enregistrer deux fois en faisant l'actualisation par F5

**5. Différence entre `include` et `require`**

> include émet un avertissement et continue, alors que require déclenche une erreur fatale et arrête le script

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Répétition de la logique et de l'affichage entre les pages.
Dépendance implicite aux variables préparées avant include ($title, $pageActive, classes de badge), ce qui rend les oublis faciles.

---

## 9. Bilan

- **Une notion maintenant claire** : la différence entre protection SQL (requêtes préparées) et protection HTML
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.Le match des couleurs de badges est copié dans detail.php et liste.php
  2.Les transactions PDO (beginTransaction / commit / rollBack) sont répétées dans formulaire.php et retour.php
  3.liste.php affiche $badge sans e() (contrairement à detail.php), et les pages comptent sur des variables posées avant include
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
