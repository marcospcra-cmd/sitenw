<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <?php if (isset($pageTitle)): ?>
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <?php else: ?>
    <title><?php echo htmlspecialchars(getSiteConfig('site_nome') ?? 'Emerald Sculptures Gallery'); ?></title>
    <?php endif; ?>
    
    <?php if (isset($pageDescription)): ?>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <?php endif; ?>
    
    <meta name="keywords" content="esmeralda, esculturas, arte, luxo, galeria, joalheria, peças únicas, coleção exclusiva">
    <meta name="author" content="<?php echo htmlspecialchars(getSiteConfig('site_nome') ?? 'Emerald Sculptures Gallery'); ?>">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle ?? getSiteConfig('site_nome')); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription ?? getSiteConfig('site_slogan')); ?>">
    <meta property="og:url" content="<?php echo BASE_URL; ?>">
    <meta property="og:site_name" content="<?php echo htmlspecialchars(getSiteConfig('site_nome')); ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo ASSETS_URL; ?>images/favicon.png">
</head>
<body>
    <!-- Header -->
    <header class="header" id="header">
        <div class="header-top">
            <div class="container">
                <div class="header-top-content">
                    <div style="display: flex; gap: 2rem;">
                        <span>📧 <?php echo htmlspecialchars(getSiteConfig('site_email')); ?></span>
                        <span>📱 <?php echo htmlspecialchars(getSiteConfig('site_telefone')); ?></span>
                    </div>
                    <div style="display: flex; gap: 1rem;">
                        <?php if (isLoggedIn()): ?>
                            <a href="conta.php" style="color: var(--gold-metallic);">Minha Conta</a>
                            <span>|</span>
                            <a href="logout.php" style="color: var(--gray-elegant);">Sair</a>
                        <?php else: ?>
                            <a href="login.php" style="color: var(--gold-metallic);">Login</a>
                            <span>|</span>
                            <a href="cadastro.php">Cadastro</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="header-main">
            <div class="container">
                <div class="header-content">
                    <a href="<?php echo BASE_URL; ?>" class="logo">
                        <div class="logo-text">
                            EMERALD
                            <span>SCULPTURES GALLERY</span>
                        </div>
                    </a>
                    
                    <nav class="nav-menu">
                        <a href="<?php echo BASE_URL; ?>" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a>
                        <a href="produtos.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'produtos.php' ? 'active' : ''; ?>">Coleção</a>
                        <a href="sobre.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'sobre.php' ? 'active' : ''; ?>">Sobre</a>
                        <a href="contato.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contato.php' ? 'active' : ''; ?>">Contato</a>
                    </nav>
                    
                    <div class="header-actions">
                        <a href="busca.php" class="header-icon" title="Buscar">🔍</a>
                        <?php if (isLoggedIn()): ?>
                            <a href="favoritos.php" class="header-icon" title="Favoritos">♥</a>
                        <?php endif; ?>
                        <a href="carrinho.php" class="header-icon" title="Carrinho">
                            🛒
                            <?php $cartCount = getCartCount(); ?>
                            <?php if ($cartCount > 0): ?>
                                <span class="cart-count"><?php echo $cartCount; ?></span>
                            <?php endif; ?>
                        </a>
                        <button class="mobile-toggle" onclick="toggleMobileMenu()">☰</button>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Mobile Menu -->
    <div id="mobileMenu" style="display: none; position: fixed; top: 120px; left: 0; right: 0; background: var(--black-light); z-index: 999; padding: 2rem; border-bottom: 1px solid rgba(201, 166, 70, 0.2);">
        <nav style="display: flex; flex-direction: column; gap: 1rem;">
            <a href="<?php echo BASE_URL; ?>" class="nav-link">Home</a>
            <a href="produtos.php" class="nav-link">Coleção</a>
            <a href="categorias.php" class="nav-link">Categorias</a>
            <a href="sobre.php" class="nav-link">Sobre</a>
            <a href="contato.php" class="nav-link">Contato</a>
            <?php if (isLoggedIn()): ?>
                <a href="conta.php" class="nav-link">Minha Conta</a>
                <a href="pedidos.php" class="nav-link">Meus Pedidos</a>
                <a href="logout.php" class="nav-link">Sair</a>
            <?php else: ?>
                <a href="login.php" class="nav-link">Login</a>
                <a href="cadastro.php" class="nav-link">Cadastro</a>
            <?php endif; ?>
        </nav>
    </div>
    
    <!-- Main Content -->
    <main style="margin-top: 120px;">
