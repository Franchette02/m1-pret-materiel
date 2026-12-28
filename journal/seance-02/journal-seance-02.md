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
| 13:55| 5 | Création de inc/header.php et inc/footer.php; factorisation de liste.php, formulaire.php et detail.php avec include,| | |
| | 6 | | | |
| | 7 | | | |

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

> Réponse :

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

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Impossible d'enregistrer le prêt pour le moment| Incohérence entre date_retour dans $sqlInsert et :date_retour_prevue /|Remplacer :date_retour par date_retour_prevue dans INSERT | Vérifier les noms de colonnes dans schema.sql avant d'écrire les requêtes préparées|

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
