<?php
/**
 * Emerald Sculptures Gallery - Configuração Principal
 * Arquivo de configuração central do sistema
 */

// Definir encoding
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

// Reportar erros (desativar em produção)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Fuso horário
date_default_timezone_set('America/Sao_Paulo');

// Definições de caminho
define('ROOT_PATH', dirname(__DIR__));
define('BASE_URL', 'http://localhost/emerald-gallery/');
define('ASSETS_URL', BASE_URL . 'assets/');
define('UPLOADS_PATH', ROOT_PATH . '/uploads/');
define('UPLOADS_URL', BASE_URL . 'uploads/');

// Configurações do Banco de Dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'emerald_gallery');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configurações de Sessão
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.gc_maxlifetime', 3600);

// Token CSRF
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Função de conexão com banco de dados usando PDO
function getDBConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ];
        
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Erro de conexão com banco de dados: " . $e->getMessage());
            throw new Exception("Erro de conexão com o banco de dados.");
        }
    }
    
    return $pdo;
}

// Função para gerar slug
function generateSlug($string) {
    $string = mb_strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

// Função para formatar preço
function formatPrice($value, $currency = 'BRL') {
    return number_format($value, 2, ',', '.');
}

// Função para formatar moeda
function formatCurrency($value, $symbol = 'R$') {
    return $symbol . ' ' . formatPrice($value);
}

// Função para gerar SKU
function generateSKU($prefix = 'EMR-ESC') {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT MAX(CAST(SUBSTRING_INDEX(sku, '-', -1) AS UNSIGNED)) as max_id FROM produtos WHERE sku LIKE '{$prefix}-%'");
    $result = $stmt->fetch();
    $nextId = ($result['max_id'] ?? 0) + 1;
    return $prefix . '-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
}

// Função para gerar ID interno
function generateInternalID() {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT MAX(CAST(id_interno AS UNSIGNED)) as max_id FROM produtos");
    $result = $stmt->fetch();
    $nextId = ($result['max_id'] ?? 0) + 1;
    return str_pad($nextId, 8, '0', STR_PAD_LEFT);
}

// Função para verificar se usuário está logado
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Função para verificar se admin está logado
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Função para redirecionar
function redirect($url) {
    header("Location: " . $url);
    exit;
}

// Função para sanitizar input
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Função para validar email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Função para hash de senha
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

// Função para verificar senha
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Função para gerar token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Função para log administrativo
function logAdminAction($adminId, $action, $table = null, $recordId = null, $oldData = null, $newData = null) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            INSERT INTO logs_admin (administrador_id, acao, tabela_afetada, registro_id, dados_antigos, dados_novos, ip_address, user_agent)
            VALUES (:admin_id, :acao, :tabela, :registro_id, :dados_antigos, :dados_novos, :ip, :user_agent)
        ");
        
        $stmt->execute([
            ':admin_id' => $adminId,
            ':acao' => $action,
            ':tabela' => $table,
            ':registro_id' => $recordId,
            ':dados_antigos' => $oldData ? json_encode($oldData, JSON_UNESCAPED_UNICODE) : null,
            ':dados_novos' => $newData ? json_encode($newData, JSON_UNESCAPED_UNICODE) : null,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    } catch (Exception $e) {
        error_log("Erro ao registrar log administrativo: " . $e->getMessage());
    }
}

// Função para obter configurações do site
function getSiteConfig($key = null) {
    static $configs = null;
    
    if ($configs === null) {
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->query("SELECT chave, valor FROM configuracoes_site");
            $configs = [];
            while ($row = $stmt->fetch()) {
                $configs[$row['chave']] = $row['valor'];
            }
        } catch (Exception $e) {
            $configs = [];
        }
    }
    
    if ($key === null) {
        return $configs;
    }
    
    return $configs[$key] ?? null;
}

// Função para obter categorias
function getCategories($parentId = null, $activeOnly = true) {
    try {
        $pdo = getDBConnection();
        $sql = "SELECT * FROM categorias";
        $params = [];
        
        if ($parentId !== null) {
            $sql .= " WHERE parent_id " . ($parentId === null ? "IS NULL" : "= :parent_id");
            $params[':parent_id'] = $parentId;
        }
        
        if ($activeOnly) {
            $whereClause = $parentId !== null ? " AND status = 'ativo'" : "WHERE status = 'ativo'";
            $sql .= $whereClause;
        }
        
        $sql .= " ORDER BY ordem, nome";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

// Função para contagem de itens no carrinho
function getCartCount() {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        return 0;
    }
    return count($_SESSION['cart']);
}

// Função para adicionar ao carrinho
function addToCart($productId, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = [
            'product_id' => $productId,
            'quantity' => $quantity
        ];
    }
    
    return true;
}

// Função para remover do carrinho
function removeFromCart($productId) {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
        return true;
    }
    return false;
}

// Função para limpar carrinho
function clearCart() {
    $_SESSION['cart'] = [];
}

// Função para obter dados do carrinho com detalhes dos produtos
function getCartDetails() {
    if (empty($_SESSION['cart'])) {
        return [];
    }
    
    try {
        $pdo = getDBConnection();
        $productIds = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($productIds), '?'));
        
        $stmt = $pdo->prepare("
            SELECT p.*, 
                   COALESCE(pi.caminho, '') as imagem_destaque
            FROM produtos p
            LEFT JOIN imagens_produto pi ON p.id = pi.produto_id AND pi.destaque = 1
            WHERE p.id IN ($placeholders) AND p.status = 'disponivel'
        ");
        
        $stmt->execute($productIds);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $cartItems = [];
        foreach ($products as $product) {
            $productId = $product['id'];
            $cartItems[] = [
                'product' => $product,
                'quantity' => $_SESSION['cart'][$productId]['quantity'],
                'subtotal' => $product['preco'] * $_SESSION['cart'][$productId]['quantity']
            ];
        }
        
        return $cartItems;
    } catch (Exception $e) {
        return [];
    }
}

// Função para calcular total do carrinho
function getCartTotal() {
    $items = getCartDetails();
    $total = 0;
    foreach ($items as $item) {
        $total += $item['subtotal'];
    }
    return $total;
}

// Verificar permissão de administrador
function checkAdminPermission($permission) {
    if (!isAdminLoggedIn()) {
        return false;
    }
    
    $adminPermissions = $_SESSION['admin_permissions'] ?? [];
    
    if (isset($adminPermissions['todos']) && $adminPermissions['todos'] === true) {
        return true;
    }
    
    return in_array($permission, $adminPermissions);
}

// Função para upload de arquivo
function uploadFile($file, $directory = 'products', $allowedTypes = ['image/jpeg', 'image/png', 'image/webp']) {
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Erro no upload'];
    }
    
    $uploadDir = UPLOADS_PATH . $directory . '/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($fileInfo, $file['tmp_name']);
    finfo_close($fileInfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Tipo de arquivo não permitido'];
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = uniqid() . '_' . time() . '.' . $extension;
    $filePath = $uploadDir . $fileName;
    
    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        return ['success' => false, 'message' => 'Falha ao salvar arquivo'];
    }
    
    return [
        'success' => true,
        'path' => $directory . '/' . $fileName,
        'url' => UPLOADS_URL . $directory . '/' . $fileName,
        'size' => filesize($filePath),
        'mime_type' => $mimeType
    ];
}

// Função para deletar arquivo
function deleteFile($filePath) {
    $fullPath = ROOT_PATH . '/' . $filePath;
    if (file_exists($fullPath)) {
        return unlink($fullPath);
    }
    return false;
}

// Função para paginação
function paginate($totalItems, $itemsPerPage = 12, $currentPage = 1) {
    $totalPages = ceil($totalItems / $itemsPerPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $itemsPerPage;
    
    return [
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'total_items' => $totalItems,
        'items_per_page' => $itemsPerPage,
        'offset' => $offset,
        'has_previous' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages
    ];
}

// Função para URL amigável
function buildUrl($path, $params = []) {
    $url = BASE_URL . $path;
    
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }
    
    return $url;
}

// Inicializar configurações
getSiteConfig();
