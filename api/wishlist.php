<?php
/**
 * API de Favoritos / Wishlist
 */

require_once '../config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => '', 'data' => null];

try {
    if (!isLoggedIn()) {
        $response['message'] = 'É necessário estar logado para usar favoritos';
        echo json_encode($response);
        exit;
    }
    
    $method = $_SERVER['REQUEST_METHOD'];
    $input = json_decode(file_get_contents('php://input'), true);
    $pdo = getDBConnection();
    $userId = $_SESSION['user_id'];
    
    if ($method === 'POST') {
        // Adicionar aos favoritos
        if (isset($input['product_id'])) {
            $productId = (int) $input['product_id'];
            
            // Verificar se produto existe
            $stmt = $pdo->prepare("SELECT id FROM produtos WHERE id = :id");
            $stmt->execute([':id' => $productId]);
            
            if (!$stmt->fetch()) {
                $response['message'] = 'Produto não encontrado';
                echo json_encode($response);
                exit;
            }
            
            // Verificar se já está nos favoritos
            $checkStmt = $pdo->prepare("SELECT id FROM favoritos WHERE usuario_id = :user_id AND produto_id = :product_id");
            $checkStmt->execute([
                ':user_id' => $userId,
                ':product_id' => $productId
            ]);
            
            if ($checkStmt->fetch()) {
                // Remover se já existir (toggle)
                $deleteStmt = $pdo->prepare("DELETE FROM favoritos WHERE usuario_id = :user_id AND produto_id = :product_id");
                $deleteStmt->execute([
                    ':user_id' => $userId,
                    ':product_id' => $productId
                ]);
                $response['success'] = true;
                $response['message'] = 'Removido dos favoritos';
                $response['data'] = ['favorited' => false];
            } else {
                // Adicionar
                $insertStmt = $pdo->prepare("INSERT INTO favoritos (usuario_id, produto_id) VALUES (:user_id, :product_id)");
                $insertStmt->execute([
                    ':user_id' => $userId,
                    ':product_id' => $productId
                ]);
                $response['success'] = true;
                $response['message'] = 'Adicionado aos favoritos';
                $response['data'] = ['favorited' => true];
            }
        } else {
            $response['message'] = 'Dados inválidos';
        }
    } elseif ($method === 'GET') {
        // Listar favoritos
        $stmt = $pdo->prepare("
            SELECT f.*, p.nome, p.sku, p.preco, p.slug,
                   COALESCE(pi.caminho, '') as imagem_destaque
            FROM favoritos f
            JOIN produtos p ON f.produto_id = p.id
            LEFT JOIN imagens_produto pi ON p.id = pi.produto_id AND pi.destaque = 1
            WHERE f.usuario_id = :user_id
            ORDER BY f.created_at DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        
        $response['success'] = true;
        $response['data'] = [
            'favorites' => $stmt->fetchAll(),
            'count' => $stmt->rowCount()
        ];
    } elseif ($method === 'DELETE') {
        // Remover dos favoritos
        if (isset($input['product_id']) || isset($_GET['product_id'])) {
            $productId = (int) ($input['product_id'] ?? $_GET['product_id']);
            
            $stmt = $pdo->prepare("DELETE FROM favoritos WHERE usuario_id = :user_id AND produto_id = :product_id");
            $stmt->execute([
                ':user_id' => $userId,
                ':product_id' => $productId
            ]);
            
            $response['success'] = true;
            $response['message'] = 'Removido dos favoritos';
        }
    }
    
} catch (Exception $e) {
    $response['message'] = 'Erro: ' . $e->getMessage();
    error_log("API Wishlist Error: " . $e->getMessage());
}

echo json_encode($response);
