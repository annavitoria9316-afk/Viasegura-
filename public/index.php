<?php

require __DIR__ . '/../app/Config/config.php';
require __DIR__ . '/../app/Config/Database.php';

use App\Config\Database;

// Teste temporário da conexão: será substituído pelo roteador
try {
    $temas = Database::connect()->query('SELECT COUNT(*) FROM temas')->fetchColumn();
    echo "Conexão OK: {$temas} temas cadastrados.";
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Erro na conexão: ' . htmlspecialchars($e->getMessage());
}
