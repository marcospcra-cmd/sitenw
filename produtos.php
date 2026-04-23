<?php
/**
 * Emerald Sculptures Gallery - Página de Produtos (Vitrine)
 */

require_once 'config.php';

$pdo = getDBConnection();

// Filtros
$categoryFilter = $_GET['categoria'] ?? null;
$slugFilter = $_GET['slug'] ?? null;
$searchTerm = $_GET['q'] ?? null;
$minPrice = $_GET['preco_min'] ?? null;
$maxPrice = $_GET['preco_max'] ?? null;
$statusFilter = $_GET['status'] ?? null;
$rarityFilter = $_GET['raridade'] ?? null;
$sortBy = $_GET['ordenar'] ?? 'recentes';
$page = max(1, (int) ($_GET['pagina'] ?? 1));
$itemsPerPage = 12;

// Construir query
$whereConditions = ["p.status = 'disponivel'"];
$params = [];

if ($categoryFilter) {
    $whereConditions[] = "p.categoria_id = :categoria_id";
    $params[':categoria_id'] = (int) $categoryFilter;
}

if ($slugFilter) {
    // Obter ID da categoria pelo slug
    $catStmt = $pdo->prepare("SELECT id FROM categorias WHERE slug = :slug");
    $catStmt->execute([':slug' => $slugFilter]);
    $cat = $catStmt->fetch();
    if ($cat) {
        $whereConditions[] = "p.categoria_id = :categoria_id";
        $params[':categoria_id'] = $cat['id'];
    }
}

if ($searchTerm) {
    $whereConditions[] = "(p.nome LIKE :termo OR p.sku LIKE :termo OR p.descricao_artistica LIKE :termo)";
    $params[':termo'] = '%' . $searchTerm . '%';
}

if ($minPrice) {
    $whereConditions[] = "p.preco >= :preco_min";
    $params[':preco_min'] = (float) $minPrice;
}

if ($maxPrice) {
    $whereConditions[] = "p.preco <= :preco_max";
    $params[':preco_max'] = (float) $maxPrice;
}

if ($statusFilter) {
    $whereConditions[] = "p.status = :status";
    $params[':status'] = $statusFilter;
}

if ($rarityFilter) {
    $whereConditions[] = "p.raridade = :raridade";
    $params[':raridade'] = $rarityFilter;
}

if (isset($_GET['destaque']) && $_GET['destaque'] == 1) {
    $whereConditions[] = "p.destaque_home = 1";
}

$whereClause = implode(' AND ', $whereConditions);

// Ordenação
$orderOptions = [
    'recentes' => 'p.created_at DESC',
    'antigos' => 'p.created_at ASC',
    'preco_asc' => 'p.preco ASC',
    'preco_desc' => 'p.preco DESC',
    'nome' => 'p.nome ASC',
    'raridade' => 'FIELD(p.raridade, "excepcional", "muito_rara", "rara", "comum")'
];
$orderBy = $orderOptions[$sortBy] ?? $orderOptions['recentes'];

// Query principal
$countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM produtos p WHERE $whereClause");
$countStmt->execute($params);
$totalItems = $countStmt->fetch()['total'];

$pagination = paginate($totalItems, $itemsPerPage, $page);
$params[':limit'] = $itemsPerPage;
$params[':offset'] = $pagination['offset'];

$stmt = $pdo->prepare("
    SELECT p.*, 
           COALESCE(pi.caminho, '') as imagem_destaque,
           c.nome as categoria_nome,
           c.slug as categoria_slug
    FROM produtos p
    LEFT JOIN imagens_produto pi ON p.id = pi.produto_id AND pi.destaque = 1
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE $whereClause
    ORDER BY $orderBy
    LIMIT :limit OFFSET :offset
");

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->execute();
$products = $stmt->fetchAll();

// Categorias para filtro
$categories = getCategories(null, true);

// Configurar título e descrição
$pageTitle = 'Coleção de Esculturas em Esmeralda';
if ($searchTerm) {
    $pageTitle = 'Busca: ' . htmlspecialchars($searchTerm);
} elseif ($categoryFilter || $slugFilter) {
    $catName = '';
    foreach ($categories as $cat) {
        if ($cat['id'] == $categoryFilter || $cat['slug'] == $slugFilter) {
            $catName = $cat['nome'];
            break;
        }
    }
    if ($catName) {
        $pageTitle = $catName . ' - Esculturas em Esmeralda';
    }
}

$pageDescription = 'Explore nossa coleção exclusiva de esculturas em esmeralda. Peças únicas e edição limitada com certificado de autenticidade.';

include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h1 class="section-title"><?php echo $pageTitle; ?></h1>
            <p class="section-subtitle"><?php echo $totalItems; ?> obras disponíveis</p>
        </div>
        
        <!-- Filtros e Ordenação -->
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem; padding: 1.5rem; background: var(--black-light); border-radius: var(--border-radius-md); border: 1px solid rgba(201, 166, 70, 0.1);">
            <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
                <select name="ordenar" class="form-control" style="width: auto;" onchange="this.form.submit()">
                    <option value="recentes" <?php echo $sortBy === 'recentes' ? 'selected' : ''; ?>>Mais Recentes</option>
                    <option value="preco_asc" <?php echo $sortBy === 'preco_asc' ? 'selected' : ''; ?>>Menor Preço</option>
                    <option value="preco_desc" <?php echo $sortBy === 'preco_desc' ? 'selected' : ''; ?>>Maior Preço</option>
                    <option value="nome" <?php echo $sortBy === 'nome' ? 'selected' : ''; ?>>Nome (A-Z)</option>
                    <option value="raridade" <?php echo $sortBy === 'raridade' ? 'selected' : ''; ?>>Raridade</option>
                </select>
                
                <select name="raridade" class="form-control" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Todas Raridades</option>
                    <option value="excepcional" <?php echo $rarityFilter === 'excepcional' ? 'selected' : ''; ?>>Excepcional</option>
                    <option value="muito_rara" <?php echo $rarityFilter === 'muito_rara' ? 'selected' : ''; ?>>Muito Rara</option>
                    <option value="rara" <?php echo $rarityFilter === 'rara' ? 'selected' : ''; ?>>Rara</option>
                </select>
                
                <?php if ($searchTerm): ?>
                <input type="hidden" name="q" value="<?php echo htmlspecialchars($searchTerm); ?>">
                <?php endif; ?>
            </form>
            
            <a href="produtos.php" class="btn btn-sm btn-outline">Limpar Filtros</a>
        </div>
        
        <!-- Grade de Produtos -->
        <?php if (!empty($products)): ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if ($product['imagem_destaque']): ?>
                        <img src="<?php echo UPLOADS_URL . htmlspecialchars($product['imagem_destaque']); ?>" alt="<?php echo htmlspecialchars($product['nome']); ?>">
                    <?php else: ?>
                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--emerald-dark), var(--emerald-primary)); display: flex; align-items: center; justify-content: center;">
                            <span style="font-family: var(--font-primary); font-size: 4rem; color: var(--gold-metallic); opacity: 0.5;"><?php echo strtoupper(substr($product['nome'], 0, 1)); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($product['tipo_peca'] === 'unica'): ?>
                        <span class="product-badge unique">Peça Única</span>
                    <?php elseif ($product['estoque'] <= 3): ?>
                        <span class="product-badge">Últimas Unidades</span>
                    <?php endif; ?>
                    
                    <div class="product-actions">
                        <a href="produto.php?id=<?php echo $product['id']; ?>" class="product-action-btn" title="Ver detalhes">👁</a>
                        <button class="product-action-btn" onclick="addToWishlist(<?php echo $product['id']; ?>)" title="Favoritar">♥</button>
                        <?php if ($product['estoque'] > 0): ?>
                        <button class="product-action-btn" onclick="addToCart(<?php echo $product['id']; ?>)" title="Adicionar ao carrinho">🛒</button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="product-info">
                    <p class="product-sku">SKU: <?php echo htmlspecialchars($product['sku']); ?></p>
                    <?php if ($product['categoria_nome']): ?>
                    <p class="product-category"><?php echo htmlspecialchars($product['categoria_nome']); ?></p>
                    <?php endif; ?>
                    <h3 class="product-name">
                        <a href="produto.php?id=<?php echo $product['id']; ?>" style="color: inherit;"><?php echo htmlspecialchars($product['nome']); ?></a>
                    </h3>
                    <p class="product-price"><?php echo formatCurrency($product['preco']); ?></p>
                    <span class="product-status available">Disponível</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Paginação -->
        <?php if ($pagination['total_pages'] > 1): ?>
        <div style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 3rem; flex-wrap: wrap;">
            <?php if ($pagination['has_previous']): ?>
            <a href="?pagina=<?php echo $page - 1; ?><?php echo $categoryFilter ? '&categoria=' . $categoryFilter : ''; ?><?php echo $sortBy !== 'recentes' ? '&ordenar=' . $sortBy : ''; ?>" class="btn btn-sm btn-outline">Anterior</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                <?php if ($i == $page): ?>
                <span class="btn btn-sm btn-gold"><?php echo $i; ?></span>
                <?php elseif ($i == 1 || $i == $pagination['total_pages'] || abs($i - $page) <= 2): ?>
                <a href="?pagina=<?php echo $i; ?><?php echo $categoryFilter ? '&categoria=' . $categoryFilter : ''; ?><?php echo $sortBy !== 'recentes' ? '&ordenar=' . $sortBy : ''; ?>" class="btn btn-sm btn-outline"><?php echo $i; ?></a>
                <?php elseif (abs($i - $page) == 3): ?>
                <span style="padding: 0.5rem 1rem; color: var(--gray-elegant);">...</span>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($pagination['has_next']): ?>
            <a href="?pagina=<?php echo $page + 1; ?><?php echo $categoryFilter ? '&categoria=' . $categoryFilter : ''; ?><?php echo $sortBy !== 'recentes' ? '&ordenar=' . $sortBy : ''; ?>" class="btn btn-sm btn-outline">Próxima</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
        <div class="text-center" style="padding: 4rem 2rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🔍</div>
            <h3 style="margin-bottom: 1rem;">Nenhuma obra encontrada</h3>
            <p class="text-gray" style="margin-bottom: 2rem;">Tente ajustar os filtros ou buscar por outros termos.</p>
            <a href="produtos.php" class="btn btn-primary">Ver Todas as Obras</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
