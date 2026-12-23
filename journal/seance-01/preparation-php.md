# Préparation de la séance 2 : installation de PHP

|  |  |
| --- | --- |
| **Numéro ETU** | ETU001785 |
| **Système** (Windows, macOS, Linux et version) | Windows (64-bit) |
| **Méthode d'installation** | Archive officielle PHP 8.3.11 (`php-8.3.11-nts-Win32-vs16-x64.zip`) extraite dans `C:\php` |
| **Durée de l'installation** | 30 min |

## Résultats des tests

**Test 1, `php -v` :**

```text
PHP 8.3.11 (cli) (built: Aug 27 2024 21:28:59) (ZTS Visual C++ 2019 x64)
Copyright (c) The PHP Group
Zend Engine v4.3.11, Copyright (c) Zend Technologies
```

**Test 2, extensions :**

```text
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**
```text
﻿PHP 8.3.11 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : 
```text
 oui 
 ```

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
| --- | --- | --- |
| Redémarrage demandé par l'installateur Visual C++ Redistributable | Finalisation de l'enregistrement des bibliothèques système x64 | Redémarrage complet de Windows |
| php -v affichait PHP 8.1.25 et sqlite3 était absent(alors que j'avais déjà cette version php avant) | where.exe php pointait sur C:\xampp2\php\php.exe (présent dans le PATH système) avant C:\php\php.exe (présent dans le PATH utilisateur) | Ajout de C:\php tout en haut du PATH système (au-dessus de C:\xampp2\php), puis réouverture de PowerShell |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :

* **Prompt :**  Pourquoi la version de PHP est toujours 8.1.25 alors que j'ai déjà ajouté le nouveau path dans les variables d'environnement?
* **Réponse retenue :** Ajouter C:\php au-dessus de C:\xampp2\php dans le Path système, puis rouvrir PowerShell.
* **Vérification effectuée :** Exécution de where.exe php, php --ini, php -v et php -m dans un nouveau terminal PowerShell.