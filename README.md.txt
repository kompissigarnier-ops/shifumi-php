✌️✋✊ Jeu de Shifumi (Pierre-Feuille-Ciseaux) en PHP CLI
Un jeu interactif de Pierre-Feuille-Ciseaux jouable directement dans le terminal. Ce projet est écrit en PHP et inclut un système de sauvegarde locale pour conserver l'historique de vos parties et générer des statistiques détaillées.

✨ Fonctionnalités
Jeu contre l'ordinateur : Affrontez une IA qui choisit son coup aléatoirement.

Sauvegarde automatique : Les résultats sont enregistrés dans un fichier local (shifumi_data.json).

Historique paginé : Consultez vos anciennes parties facilement grâce à un système de pages (5 parties par page).

Statistiques détaillées :

Nombre total de parties jouées.

Taux de victoire global.

Temps de jeu cumulé (en secondes).

Statistiques spécifiques par arme (Pierre, Feuille, Ciseaux).

Identification de votre "arme la plus gagnante".

🛠️ Prérequis
Pour exécuter ce jeu, vous devez simplement avoir PHP installé sur votre machine et accessible depuis votre ligne de commande (CLI).

Vérifiez si PHP est installé en tapant : php -v dans votre terminal.

🚀 Installation et Lancement
Cloner ou télécharger le fichier contenant le code (par exemple, nommez-le shifumi.php).

Ouvrez votre terminal et naviguez jusqu'au dossier contenant le fichier.

Lancez le jeu avec la commande suivante :

Bash
php shifumi.php
🎮 Comment jouer ?
Une fois le script lancé, le menu principal s'affiche :

Commencer une nouvelle partie : Tapez 1. Ensuite, choisissez votre arme en tapant p (Pierre), f (Feuille) ou c (Ciseaux).

Consulter l'historique : Tapez 2. Naviguez entre les pages avec s (Suivant) et p (Précédent).

Consulter les statistiques : Tapez 3 pour voir vos performances globales.

Quitter : Tapez 0 pour fermer le jeu.

📁 Fichiers du projet
shifumi.php : Le script principal contenant la logique du jeu.

shifumi_data.json : Fichier généré automatiquement lors de votre première partie. Il stocke vos historiques et statistiques. (Note : Vous pouvez supprimer ce fichier à tout moment pour remettre vos statistiques à zéro).