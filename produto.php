<?php
/**
 * Emerald Sculptures Gallery - Página de Detalhes do Produto
 */

require_once 'config.php';

$productId = (int) ($_GET['id'] ?? 0);

if (!$productId) {
    redirect('produtos.php');
}

$pdo = getDBConnection();

// Obter dados do produto
$stmt = $pdo->prepare("
    SELECT p.*, 
           c.nome as categoria_nome,
           c.slug as categoria_slug
    FROM produtos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.id = :id
");
$stmt->execute([':id' => $productId]);
$product = $stmt->fetch();

if (!$product) {
    redirect('produtos.php');
}

// Atualizar visualizações
$pdo->prepare("UPDATE produtos SET visualizacoes = visualizacoes + 1 WHERE id = :id")
    ->execute([':id' => $productId]);

// Obter imagens
$imgStmt = $pdo->prepare("SELECT * FROM imagens_produto WHERE produto_id = :produto_id ORDER BY destaque DESC, ordem");
$imgStmt->execute([':produto_id' => $productId]);
$images = $imgStmt->fetchAll();

// Obter certificado
$certStmt = $pdo->prepare("SELECT * FROM certificados WHERE produto_id = :produto_id");
$certStmt->execute([':produto_id' => $productId]);
$certificate = $certStmt->fetch();

// Produtos relacionados
$relStmt = $pdo->prepare("
    SELECT p.*, COALESCE(pi.caminho, '') as imagem_destaque
    FROM produtos p
    LEFT JOIN imagens_produto pi ON p.id = pi.produto_id AND pi.destaque = 1
    WHERE p.categoria_id = :categoria_id AND p.id != :id AND p.status = 'disponivel'
    ORDER BY RAND()
    LIMIT 4
");
$relStmt->execute([':categoria_id' => $product['categoria_id'], ':id' => $productId]);
$relatedProducts = $relStmt->fetchAll();

$pageTitle = $product['nome'] . ' - Escultura em Esmeralda';
$pageDescription = substr(strip_tags($product['descricao_artistica']), 0, 160);

include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <nav style="margin-bottom: 2rem; color: var(--gray-elegant);">
            <a href="<?php echo BASE_URL; ?>" style="color: var(--gold-metallic);">Home</a> / 
            <a href="produtos.php" style="color: var(--gold-metallic);">Coleção</a> / 
            <?php if ($product['categoria_slug']): ?>
            <a href="categoria.php?slug=<?php echo htmlspecialchars($product['categoria_slug']); ?>" style="color: var(--gold-metallic);"><?php echo htmlspecialchars($product['categoria_nome']); ?></a> /
            <?php endif; ?>
            <span><?php echo htmlspecialchars($product['nome']); ?></span>
        </nav>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 3rem;">
            <!-- Galeria de Imagens -->
            <div>
                <div style="background: var(--black-light); border-radius: var(--border-radius-md); overflow: hidden; border: 1px solid rgba(201, 166, 70, 0.1);">
                    <?php if (!empty($images)): ?>
                    <div id="mainImage" style="aspect-ratio: 1; overflow: hidden;">
                        <img src="<?php echo UPLOADS_URL . htmlspecialchars($images[0]['caminho']); ?>" alt="<?php echo htmlspecialchars($product['nome']); ?>" style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in;" onclick="openLightbox(0)">
                    </div>
                    <?php if (count($images) > 1): ?>
                    <div style="display: flex; gap: 0.5rem; padding: 1rem; overflow-x: auto;">
                        <?php foreach ($images as $index => $image): ?>
                        <button onclick="changeMainImage(<?php echo $index; ?>)" style="flex-shrink: 0; width: 80px; height: 80px; border: 2px solid <?php echo $index === 0 ? 'var(--gold-metallic)' : 'transparent'; ?>; border-radius: var(--border-radius-sm); overflow: hidden;">
                            <img src="<?php echo UPLOADS_URL . htmlspecialchars($image['caminho']); ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <?php else: ?>
                    <div style="aspect-ratio: 1; background: linear-gradient(135deg, var(--emerald-dark), var(--emerald-primary)); display: flex; align-items: center; justify-content: center;">
                        <span style="font-family: var(--font-primary); font-size: 6rem; color: var(--gold-metallic); opacity: 0.5;"><?php echo strtoupper(substr($product['nome'], 0, 1)); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Informações do Produto -->
            <div>
                <p class="product-sku" style="font-size: 0.9rem;">SKU: <?php echo htmlspecialchars($product['sku']); ?> | ID Interno: <?php echo htmlspecialchars($product['id_interno']); ?></p>
                
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($product['nome']); ?></h1>
                
                <?php if ($product['categoria_nome']): ?>
                <p class="product-category" style="font-size: 1rem;"><?php echo htmlspecialchars($product['categoria_nome']); ?></p>
                <?php endif; ?>
                
                <div style="margin: 1.5rem 0;">
                    <p style="font-size: 2.5rem; color: var(--gold-metallic); font-family: var(--font-primary);">
                        <?php echo formatCurrency($product['preco']); ?>
                    </p>
                    <?php if ($product['preco_promocional']): ?>
                    <p style="font-size: 1.25rem; color: var(--gray-elegant); text-decoration: line-through;">
                        De: <?php echo formatCurrency($product['preco']); ?>
                    </p>
                    <?php endif; ?>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                    <?php if ($product['tipo_peca'] === 'unica'): ?>
                    <span class="product-badge unique" style="font-size: 0.875rem; padding: 0.5rem 1rem;">Peça Única</span>
                    <?php else: ?>
                    <span class="product-badge" style="font-size: 0.875rem; padding: 0.5rem 1rem;">Edição <?php echo $product['edicao_numero']; ?>/<?php echo $product['edicao_total']; ?></span>
                    <?php endif; ?>
                    
                    <span class="product-status <?php echo $product['status']; ?>" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                        <?php echo ucfirst($product['status']); ?>
                    </span>
                    
                    <?php if ($product['raridade']): ?>
                    <span style="padding: 0.5rem 1rem; background: rgba(201, 166, 70, 0.1); color: var(--gold-metallic); border-radius: var(--border-radius-sm); font-size: 0.875rem; text-transform: uppercase;">
                        <?php echo str_replace('_', ' ', ucfirst($product['raridade'])); ?>
                    </span>
                    <?php endif; ?>
                </div>
                
                <?php if ($product['estoque'] > 0 && $product['status'] === 'disponivel'): ?>
                <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                    <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-gold btn-lg" style="flex: 1;">
                        Adicionar ao Carrinho
                    </button>
                    <button onclick="addToWishlist(<?php echo $product['id']; ?>)" class="btn btn-outline btn-lg" title="Favoritar">♥</button>
                </div>
                <?php elseif ($product['status'] === 'reservado'): ?>
                <div class="alert alert-warning">Esta peça está reservada. Entre em contato para mais informações.</div>
                <?php else: ?>
                <div class="alert" style="background: rgba(139, 139, 139, 0.2); border: 1px solid var(--gray-elegant); color: var(--gray-elegant);">
                    Peça indisponível no momento.
                </div>
                <?php endif; ?>
                
                <!-- Descrição -->
                <div style="margin: 2rem 0;">
                    <h3 style="color: var(--gold-metallic); margin-bottom: 1rem;">Descrição Artística</h3>
                    <p style="color: var(--white-soft); line-height: 1.8;"><?php echo nl2br(htmlspecialchars($product['descricao_artistica'])); ?></p>
                </div>
                
                <?php if ($product['historia_peca']): ?>
                <div style="margin: 2rem 0;">
                    <h3 style="color: var(--gold-metallic); margin-bottom: 1rem;">História da Peça</h3>
                    <p style="color: var(--white-soft); line-height: 1.8;"><?php echo nl2br(htmlspecialchars($product['historia_peca'])); ?></p>
                </div>
                <?php endif; ?>
                
                <!-- Especificações -->
                <div style="background: var(--black-light); padding: 1.5rem; border-radius: var(--border-radius-md); border: 1px solid rgba(201, 166, 70, 0.1);">
                    <h3 style="color: var(--gold-metallic); margin-bottom: 1rem;">Especificações</h3>
                    <table style="width: 100%; border-collapse: collapse;">
                        <?php if ($product['dimensoes_altura']): ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <td style="padding: 0.75rem 0; color: var(--gray-elegant);">Dimensões</td>
                            <td style="padding: 0.75rem 0; text-align: right;"><?php echo $product['dimensoes_altura']; ?> x <?php echo $product['dimensoes_largura']; ?> x <?php echo $product['dimensoes_profundidade']; ?> cm</td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($product['peso']): ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <td style="padding: 0.75rem 0; color: var(--gray-elegant);">Peso</td>
                            <td style="padding: 0.75rem 0; text-align: right;"><?php echo $product['peso']; ?> kg</td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($product['material']): ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <td style="padding: 0.75rem 0; color: var(--gray-elegant);">Material</td>
                            <td style="padding: 0.75rem 0; text-align: right;"><?php echo htmlspecialchars($product['material']); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($product['tipo_esmeralda']): ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <td style="padding: 0.75rem 0; color: var(--gray-elegant);">Tipo de Esmeralda</td>
                            <td style="padding: 0.75rem 0; text-align: right;"><?php echo htmlspecialchars($product['tipo_esmeralda']); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($product['origem_pedra']): ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <td style="padding: 0.75rem 0; color: var(--gray-elegant);">Origem</td>
                            <td style="padding: 0.75rem 0; text-align: right;"><?php echo htmlspecialchars($product['origem_pedra']); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($product['tecnica_escultura']): ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <td style="padding: 0.75rem 0; color: var(--gray-elegant);">Técnica</td>
                            <td style="padding: 0.75rem 0; text-align: right;"><?php echo htmlspecialchars($product['tecnica_escultura']); ?></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
                
                <!-- Certificado -->
                <?php if ($certificate): ?>
                <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(4, 106, 56, 0.1); border: 1px solid var(--emerald-primary); border-radius: var(--border-radius-md);">
                    <h4 style="color: var(--emerald-light); margin-bottom: 0.5rem;">🏆 Certificado de Autenticidade Incluso</h4>
                    <p style="color: var(--gray-elegant); font-size: 0.9rem;">Número: <?php echo htmlspecialchars($certificate['numero_certificado']); ?></p>
                </div>
                <?php endif; ?>
                
                <!-- Contato -->
                <div style="margin-top: 2rem; text-align: center;">
                    <p style="color: var(--gray-elegant); margin-bottom: 1rem;">Dúvidas sobre esta obra?</p>
                    <a href="contato.php?produto=<?php echo $product['id']; ?>" class="btn btn-outline">Solicitar Informações</a>
                </div>
            </div>
        </div>
        
        <!-- Produtos Relacionados -->
        <?php if (!empty($relatedProducts)): ?>
        <div style="margin-top: 4rem;">
            <h2 style="text-align: center; margin-bottom: 2rem;">Obras Relacionadas</h2>
            <div class="products-grid">
                <?php foreach ($relatedProducts as $relProduct): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if ($relProduct['imagem_destaque']): ?>
                        <img src="<?php echo UPLOADS_URL . htmlspecialchars($relProduct['imagem_destaque']); ?>" alt="<?php echo htmlspecialchars($relProduct['nome']); ?>">
                        <?php else: ?>
                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--emerald-dark), var(--emerald-primary)); display: flex; align-items: center; justify-content: center;">
                            <span style="font-family: var(--font-primary); font-size: 4rem; color: var(--gold-metallic); opacity: 0.5;"><?php echo strtoupper(substr($relProduct['nome'], 0, 1)); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="product-actions">
                            <a href="produto.php?id=<?php echo $relProduct['id']; ?>" class="product-action-btn">👁</a>
                            <button class="product-action-btn" onclick="addToWishlist(<?php echo $relProduct['id']; ?>)">♥</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <p class="product-sku">SKU: <?php echo htmlspecialchars($relProduct['sku']); ?></p>
                        <h3 class="product-name"><a href="produto.php?id=<?php echo $relProduct['id']; ?>" style="color: inherit;"><?php echo htmlspecialchars($relProduct['nome']); ?></a></h3>
                        <p class="product-price"><?php echo formatCurrency($relProduct['preco']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
function changeMainImage(index) {
    const images = <?php echo json_encode($images); ?>;
    const mainImg = document.querySelector('#mainImage img');
    if (images[index] && mainImg) {
        mainImg.src = '<?php echo UPLOADS_URL; ?>' + images[index].caminho;
        mainImg.onclick = function() { openLightbox(index); };
    }
}

function openLightbox(index) {
    // Implementação simplificada de lightbox
    const images = <?php echo json_encode($images); ?>;
    if (images[index]) {
        window.open('<?php echo UPLOADS_URL; ?>' + images[index].caminho, '_blank');
    }
}
</script>

<?php include 'includes/footer.php'; ?>
