<?php
/**
 * Emerald Sculptures Gallery - Página Inicial
 */

require_once 'config.php';

// Obter dados para a home
$pdo = getDBConnection();

// Banners ativos
$bannersStmt = $pdo->query("SELECT * FROM banners WHERE status = 'ativo' AND (data_inicio IS NULL OR data_inicio <= CURDATE()) AND (data_fim IS NULL OR data_fim >= CURDATE()) AND posicao = 'home_principal' ORDER BY ordem LIMIT 3");
$banners = $bannersStmt->fetchAll();

// Produtos em destaque
$featuredStmt = $pdo->query("
    SELECT p.*, 
           COALESCE(pi.caminho, '') as imagem_destaque,
           c.nome as categoria_nome,
           c.slug as categoria_slug
    FROM produtos p
    LEFT JOIN imagens_produto pi ON p.id = pi.produto_id AND pi.destaque = 1
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.status = 'disponivel' AND p.destaque_home = 1
    ORDER BY p.created_at DESC
    LIMIT 8
");
$featuredProducts = $featuredStmt->fetchAll();

// Produtos recentes
$recentStmt = $pdo->query("
    SELECT p.*, 
           COALESCE(pi.caminho, '') as imagem_destaque,
           c.nome as categoria_nome
    FROM produtos p
    LEFT JOIN imagens_produto pi ON p.id = pi.produto_id AND pi.destaque = 1
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.status = 'disponivel'
    ORDER BY p.created_at DESC
    LIMIT 6
");
$recentProducts = $recentStmt->fetchAll();

// Categorias
$categories = getCategories(null, true);

// Configurações
$siteName = getSiteConfig('site_nome') ?? 'Emerald Sculptures Gallery';
$siteSlogan = getSiteConfig('site_slogan') ?? 'Arte Exclusiva em Esmeralda';

$pageTitle = $siteName . ' - ' . $siteSlogan;
$pageDescription = 'Galeria exclusiva de esculturas em esmeralda. Peças únicas e edição limitada com certificado de autenticidade.';

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-background"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="hero-title"><?php echo $siteName; ?></h1>
        <p class="hero-subtitle"><?php echo $siteSlogan; ?></p>
        <p class="hero-description">Descubra nossa coleção exclusiva de esculturas em esmeralda, onde arte, raridade e sofisticação se encontram em peças únicas de valor incomparável.</p>
        <div style="margin-top: 2rem;">
            <a href="produtos.php" class="btn btn-gold btn-lg">Explorar Coleção</a>
            <a href="sobre.php" class="btn btn-outline btn-lg" style="margin-left: 1rem;">Nossa História</a>
        </div>
    </div>
</section>

<!-- Categorias em Destaque -->
<?php if (!empty($categories)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Categorias</h2>
            <p class="section-subtitle">Explore nossas coleções curadas com excelência</p>
        </div>
        <div class="products-grid" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
            <?php foreach ($categories as $category): ?>
            <a href="categoria.php?slug=<?php echo htmlspecialchars($category['slug']); ?>" class="product-card" style="text-decoration: none;">
                <div class="product-image" style="background: linear-gradient(135deg, var(--emerald-dark), var(--emerald-primary)); display: flex; align-items: center; justify-content: center;">
                    <?php if ($category['imagem']): ?>
                        <img src="<?php echo UPLOADS_URL . htmlspecialchars($category['imagem']); ?>" alt="<?php echo htmlspecialchars($category['nome']); ?>">
                    <?php else: ?>
                        <span style="font-family: var(--font-primary); font-size: 3rem; color: var(--gold-metallic);"><?php echo strtoupper(substr($category['nome'], 0, 1)); ?></span>
                    <?php endif; ?>
                </div>
                <div class="product-info" style="text-align: center;">
                    <h3 class="product-name" style="color: var(--white-soft);"><?php echo htmlspecialchars($category['nome']); ?></h3>
                    <p class="text-gray" style="font-size: 0.875rem;">Ver coleção</p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Produtos em Destaque -->
<?php if (!empty($featuredProducts)): ?>
<section class="section" style="background: var(--black-light);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Coleção em Destaque</h2>
            <p class="section-subtitle">Peças selecionadas pela sua exclusividade e valor artístico</p>
        </div>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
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
                    <?php else: ?>
                        <span class="product-badge">Edição Limitada</span>
                    <?php endif; ?>
                    
                    <div class="product-actions">
                        <a href="produto.php?id=<?php echo $product['id']; ?>" class="product-action-btn" title="Ver detalhes">👁</a>
                        <button class="product-action-btn" onclick="addToWishlist(<?php echo $product['id']; ?>)" title="Favoritar">♥</button>
                    </div>
                </div>
                <div class="product-info">
                    <p class="product-sku">SKU: <?php echo htmlspecialchars($product['sku']); ?></p>
                    <p class="product-category"><?php echo htmlspecialchars($product['categoria_nome']); ?></p>
                    <h3 class="product-name"><?php echo htmlspecialchars($product['nome']); ?></h3>
                    <p class="product-price"><?php echo formatCurrency($product['preco']); ?></p>
                    <span class="product-status available">Disponível</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top: 3rem;">
            <a href="produtos.php?destaque=1" class="btn btn-outline">Ver Todos os Destaques</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Seção Institucional -->
<section class="section">
    <div class="container container-narrow">
        <div class="section-header">
            <h2 class="section-title">Excelência e Autenticidade</h2>
            <p class="section-subtitle">Cada peça carrega consigo história, raridade e certificação de origem</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 3rem;">
            <div class="text-center">
                <div style="font-size: 3rem; color: var(--gold-metallic); margin-bottom: 1rem;">💎</div>
                <h4 style="margin-bottom: 0.5rem;">Pedras Raras</h4>
                <p class="text-gray">Esmeraldas selecionadas das melhores minas do mundo</p>
            </div>
            <div class="text-center">
                <div style="font-size: 3rem; color: var(--gold-metallic); margin-bottom: 1rem;">🏆</div>
                <h4 style="margin-bottom: 0.5rem;">Certificado de Autenticidade</h4>
                <p class="text-gray">Cada peça acompanha documentação completa</p>
            </div>
            <div class="text-center">
                <div style="font-size: 3rem; color: var(--gold-metallic); margin-bottom: 1rem;">🎨</h4>
                <h4 style="margin-bottom: 0.5rem;">Arte Exclusiva</h4>
                <p class="text-gray">Obras únicas ou de edição rigorosamente limitada</p>
            </div>
            <div class="text-center">
                <div style="font-size: 3rem; color: var(--gold-metallic); margin-bottom: 1rem;">🔒</div>
                <h4 style="margin-bottom: 0.5rem;">Segurança Total</h4>
                <p class="text-gray">Envio segurado e embalagem premium especializada</p>
            </div>
        </div>
    </div>
</section>

<!-- Produtos Recentes -->
<?php if (!empty($recentProducts)): ?>
<section class="section" style="background: var(--black-light);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Novidades</h2>
            <p class="section-subtitle">As últimas aquisições da nossa galeria</p>
        </div>
        <div class="products-grid">
            <?php foreach ($recentProducts as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if ($product['imagem_destaque']): ?>
                        <img src="<?php echo UPLOADS_URL . htmlspecialchars($product['imagem_destaque']); ?>" alt="<?php echo htmlspecialchars($product['nome']); ?>">
                    <?php else: ?>
                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--emerald-dark), var(--emerald-primary)); display: flex; align-items: center; justify-content: center;">
                            <span style="font-family: var(--font-primary); font-size: 4rem; color: var(--gold-metallic); opacity: 0.5;"><?php echo strtoupper(substr($product['nome'], 0, 1)); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($product['estoque'] <= 1): ?>
                        <span class="product-badge unique">Última Peça</span>
                    <?php endif; ?>
                    
                    <div class="product-actions">
                        <a href="produto.php?id=<?php echo $product['id']; ?>" class="product-action-btn" title="Ver detalhes">👁</a>
                        <button class="product-action-btn" onclick="addToWishlist(<?php echo $product['id']; ?>)" title="Favoritar">♥</button>
                    </div>
                </div>
                <div class="product-info">
                    <p class="product-sku">SKU: <?php echo htmlspecialchars($product['sku']); ?></p>
                    <h3 class="product-name"><?php echo htmlspecialchars($product['nome']); ?></h3>
                    <p class="product-price"><?php echo formatCurrency($product['preco']); ?></p>
                    <span class="product-status available">Disponível</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top: 3rem;">
            <a href="produtos.php" class="btn btn-primary">Ver Todas as Obras</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Newsletter / Atendimento -->
<section class="section">
    <div class="container container-narrow">
        <div style="background: var(--gradient-emerald); padding: 4rem 2rem; border-radius: var(--border-radius-lg); text-align: center; border: 1px solid rgba(201, 166, 70, 0.3);">
            <h2 style="color: var(--gold-metallic); margin-bottom: 1rem;">Atendimento Personalizado</h2>
            <p style="color: var(--white-soft); max-width: 600px; margin: 0 auto 2rem;">Nossa equipe de especialistas está pronta para auxiliá-lo na escolha da peça perfeita ou fornecer informações detalhadas sobre qualquer obra.</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="contato.php" class="btn btn-gold">Entrar em Contato</a>
                <a href="https://wa.me/<?php echo getSiteConfig('site_whatsapp'); ?>" class="btn btn-outline" style="border-color: var(--white-soft); color: var(--white-soft);">WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
