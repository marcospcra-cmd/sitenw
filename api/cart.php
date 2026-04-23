<?php
/**
 * API de Carrinho - Operações AJAX
 */

require_once '../config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => '', 'data' => null];

try {
    $method = $_SERVER['REQUEST_METHOD'];
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($method === 'POST') {
        // Adicionar ao carrinho
        if (isset($input['product_id'])) {
            $productId = (int) $input['product_id'];
            $quantity = isset($input['quantity']) ? (int) $input['quantity'] : 1;
            
            // Verificar produto
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id AND status = 'disponivel' AND estoque > 0");
            $stmt->execute([':id' => $productId]);
            $product = $stmt->fetch();
            
            if (!$product) {
                $response['message'] = 'Produto não encontrado ou indisponível';
                echo json_encode($response);
                exit;
            }
            
            if ($quantity > $product['estoque']) {
                $response['message'] = 'Quantidade indisponível em estoque';
                echo json_encode($response);
                exit;
            }
            
            // Adicionar ao carrinho na sessão
            addToCart($productId, $quantity);
            
            $response['success'] = true;
            $response['message'] = 'Produto adicionado ao carrinho';
            $response['data'] = [
                'cart_count' => getCartCount(),
                'cart_total' => getCartTotal()
            ];
        } else {
            $response['message'] = 'Dados inválidos';
        }
    } elseif ($method === 'DELETE' || (isset($_GET['action']) && $_GET['action'] === 'remove')) {
        // Remover do carrinho
        if (isset($input['product_id']) || isset($_GET['product_id'])) {
            $productId = (int) ($input['product_id'] ?? $_GET['product_id']);
            removeFromCart($productId);
            
            $response['success'] = true;
            $response['message'] = 'Produto removido do carrinho';
            $response['data'] = [
                'cart_count' => getCartCount(),
                'cart_total' => getCartTotal()
            ];
        }
    } elseif ($method === 'PUT' || (isset($_GET['action']) && $_GET['action'] === 'update')) {
        // Atualizar quantidade
        if (isset($input['product_id']) && isset($input['quantity'])) {
            $productId = (int) $input['product_id'];
            $quantity = (int) $input['quantity'];
            
            if ($quantity <= 0) {
                removeFromCart($productId);
            } else {
                if (isset($_SESSION['cart'][$productId])) {
                    $_SESSION['cart'][$productId]['quantity'] = $quantity;
                }
            }
            
            $response['success'] = true;
            $response['message'] = 'Carrinho atualizado';
            $response['data'] = [
                'cart_count' => getCartCount(),
                'cart_total' => getCartTotal()
            ];
        }
    }
    
} catch (Exception $e) {
    $response['message'] = 'Erro: ' . $e->getMessage();
    error_log("API Cart Error: " . $e->getMessage());
}

echo json_encode($response);
