<?php
/**
 * API - Contagem do Carrinho
 */

require_once '../config.php';

header('Content-Type: application/json');

echo json_encode([
    'count' => getCartCount()
]);
