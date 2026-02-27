<?php
define('DATA_FILE', 'shifumi_data.json');


function loadData() {
    if (!file_exists(DATA_FILE)) {
        return [];
    }
    $json = file_get_contents(DATA_FILE);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}


function saveData($data) {
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT));
}


function mainMenu() {
    while (true) {
        echo "\n==============================\n";
        echo "       JEU DE SHIFUMI\n";
        echo "==============================\n";
        echo "1. Commencer une nouvelle partie\n";
        echo "2. Consulter l'historique des parties\n";
        echo "3. Consulter les statistiques\n";
        echo "0. Quitter le jeu\n";
        echo "------------------------------\n";
        echo "Votre choix : ";

        $choice = trim(readline());

        switch ($choice) {
            case '1':
                newGame();
                break;
            case '2':
                showHistory();
                break;
            case '3':
                showStats();
                break;
            case '0':
                exit("\nMerci d'avoir joué ! À bientôt.\n");
            default:
                echo "Choix invalide. Veuillez taper 1, 2, 3 ou 0.\n";
        }
    }
}


function newGame() {
    $choices = ['p' => 'Pierre', 'f' => 'Feuille', 'c' => 'Ciseaux'];
    $cpuChoices = array_values($choices);

    while (true) {
        echo "\n--- NOUVELLE PARTIE ---\n";
        echo "Choisissez votre arme :\n";
        echo "[p] Pierre, [f] Feuille, [c] Ciseaux\n";
        echo "[r] Annuler et retourner au menu principal\n";
        echo "Votre choix : ";

        $start_time = time(); 
        $input = strtolower(trim(readline()));

        if ($input === 'r') {
            return;
        }

        if (!array_key_exists($input, $choices)) {
            echo "Erreur : Choix invalide.\n";
            continue;
        }

        $playerChoice = $choices[$input];
        $cpuChoice = $cpuChoices[array_rand($cpuChoices)];
        
        $duration = time() - $start_time; 
        $duration = $duration < 1 ? 1 : $duration; 

        echo "\n=> Vous avez joué : $playerChoice\n";
        echo "=> Le CPU a joué  : $cpuChoice\n";

        
        $result = determineWinner($playerChoice, $cpuChoice);
        echo ">>> Résultat : $result <<<\n";

        
        $data = loadData();
        $data[] = [
            'date' => date('Y-m-d H:i:s'),
            'player' => $playerChoice,
            'cpu' => $cpuChoice,
            'result' => $result,
            'duration' => $duration
        ];
        saveData($data);

        echo "\nQue voulez-vous faire ?\n";
        echo "1. Relancer une nouvelle partie\n";
        echo "2. Retourner au menu principal\n";
        echo "Votre choix : ";
        $next = trim(readline());
        
        if ($next !== '1') {
            return;
        }
    }
}

function determineWinner($player, $cpu) {
    if ($player === $cpu) {
        return 'Égalité';
    }
    
    if (
        ($player === 'Pierre' && $cpu === 'Ciseaux') ||
        ($player === 'Feuille' && $cpu === 'Pierre') ||
        ($player === 'Ciseaux' && $cpu === 'Feuille')
    ) {
        return 'Victoire';
    }
    
    return 'Défaite';
}

function showHistory() {
    $data = loadData();
    if (empty($data)) {
        echo "\nAucun historique disponible pour le moment.\n";
        return;
    }

   
    $data = array_reverse($data); 

    $perPage = 5;
    $totalPages = ceil(count($data) / $perPage);
    $currentPage = 1;

    while (true) {
        echo "\n--- HISTORIQUE DES PARTIES (Page $currentPage/$totalPages) ---\n";
        // En-tête du tableau
        printf("%-20s | %-12s | %-12s | %-10s\n", "Date", "Joueur", "CPU", "Résultat");
        echo str_repeat("-", 63) . "\n";

        $offset = ($currentPage - 1) * $perPage;
        $pageData = array_slice($data, $offset, $perPage);

        foreach ($pageData as $game) {
            printf("%-20s | %-12s | %-12s | %-10s\n", $game['date'], $game['player'], $game['cpu'], $game['result']);
        }

        echo "\nActions : ";
        if ($currentPage < $totalPages) echo "[s] Suivant  ";
        if ($currentPage > 1) echo "[p] Précédent  ";
        echo "[r] Retour au menu\n";
        echo "Votre choix : ";
        
        $action = strtolower(trim(readline()));

        if ($action === 'r') {
            return;
        } elseif ($action === 's' && $currentPage < $totalPages) {
            $currentPage++;
        } elseif ($action === 'p' && $currentPage > 1) {
            $currentPage--;
        } else {
            echo "Erreur : Action impossible ou choix invalide.\n";
        }
    }
}

function showStats() {
    $data = loadData();
    if (empty($data)) {
        echo "\nJouez au moins une partie pour voir des statistiques.\n";
        return;
    }

    $totalGames = count($data);
    $wins = 0;
    $totalDuration = 0;

    $hands = [
        'Pierre' => ['played' => 0, 'wins' => 0],
        'Feuille' => ['played' => 0, 'wins' => 0],
        'Ciseaux' => ['played' => 0, 'wins' => 0]
    ];

   
    foreach ($data as $game) {
        $totalDuration += $game['duration'] ?? 0;
        $hands[$game['player']]['played']++;

        if ($game['result'] === 'Victoire') {
            $wins++;
            $hands[$game['player']]['wins']++;
        }
    }

    $winRate = ($totalGames > 0) ? round(($wins / $totalGames) * 100, 2) : 0;

    echo "\n--- STATISTIQUES ---\n";
    echo "- Nombre de parties jouées : $totalGames\n";
    echo "- Taux de victoire global : $winRate %\n";
    echo "- Temps passé à jouer (BONUS) : $totalDuration secondes\n";
    echo "\n- Détail par main :\n";

    $bestHand = '';
    $bestWinRate = -1;

    foreach ($hands as $hand => $stats) {
        $handWinRate = ($stats['played'] > 0) ? round(($stats['wins'] / $stats['played']) * 100, 2) : 0;
        echo "  * $hand : $handWinRate % de victoire ({$stats['wins']} victoires sur {$stats['played']} jouées)\n";

        // Détermination de la meilleure main
        if ($handWinRate > $bestWinRate && $stats['played'] > 0) {
            $bestWinRate = $handWinRate;
            $bestHand = $hand;
        } elseif ($handWinRate == $bestWinRate && $bestWinRate > 0) {
            $bestHand .= " / " . $hand;
        }
    }

    if ($bestWinRate > 0) {
        echo "\n=> La main la plus gagnante est : $bestHand (avec $bestWinRate % de victoires)\n";
    } else {
        echo "\n=> Vous n'avez remporté aucune victoire pour le moment.\n";
    }

    echo "\nAppuyez sur Entrée pour retourner au menu principal...";
    readline();
}


mainMenu();

?>