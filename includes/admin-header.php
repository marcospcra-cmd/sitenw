<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Admin - Emerald Gallery'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { background: var(--black-sophisticated); }
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-sidebar {
            width: 260px;
            background: var(--black-light);
            border-right: 1px solid rgba(201, 166, 70, 0.2);
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-sidebar-header {
            padding: 0 1.5rem 2rem;
            border-bottom: 1px solid rgba(201, 166, 70, 0.2);
            margin-bottom: 1.5rem;
        }
        .admin-logo {
            font-family: var(--font-primary);
            font-size: 1.25rem;
            color: var(--gold-metallic);
        }
        .admin-nav { list-style: none; }
        .admin-nav li { margin-bottom: 0.25rem; }
        .admin-nav a {
            display: block;
            padding: 0.75rem 1.5rem;
            color: var(--gray-elegant);
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .admin-nav a:hover,
        .admin-nav a.active {
            color: var(--white-soft);
            background: rgba(201, 166, 70, 0.1);
            border-left-color: var(--gold-metallic);
        }
        .admin-nav a i { margin-right: 0.5rem; }
        .admin-main {
            flex: 1;
            margin-left: 260px;
            padding: 2rem;
        }
        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(201, 166, 70, 0.1);
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <div class="admin-logo">EMERALD GALLERY<br><small style="font-size: 0.75rem; color: var(--gray-elegant);">Painel Admin</small></div>
            </div>
            <ul class="admin-nav">
                <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">📊 Dashboard</a></li>
                <li><a href="produtos.php">🎨 Obras</a></li>
                <li><a href="produto-novo.php">➕ Nova Obra</a></li>
                <li><a href="categorias.php">📁 Categorias</a></li>
                <li><a href="pedidos.php">📦 Pedidos</a></li>
                <li><a href="clientes.php">👥 Clientes</a></li>
                <li><a href="mensagens.php">💬 Mensagens</a></li>
                <li><a href="cupons.php">🏷️ Cupons</a></li>
                <li><a href="banners.php">🖼️ Banners</a></li>
                <li><a href="configuracoes.php">⚙️ Configurações</a></li>
                <li><a href="logs.php">📋 Logs</a></li>
                <li style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid rgba(201, 166, 70, 0.1);">
                    <a href="../index.php" target="_blank">🌐 Ver Site</a>
                </li>
                <li>
                    <a href="logout.php" style="color: #dc3545;">🚪 Sair</a>
                </li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
