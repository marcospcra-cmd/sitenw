<?php
/**
 * Emerald Sculptures Gallery - Painel Administrativo (Dashboard)
 */

require_once '../config.php';

// Verificar se admin está logado
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

$pdo = getDBConnection();
$adminId = $_SESSION['admin_id'];

// Estatísticas
$statsStmt = $pdo->query("
    SELECT 
        (SELECT COUNT(*) FROM produtos) as total_produtos,
        (SELECT COUNT(*) FROM produtos WHERE status = 'disponivel') as produtos_disponiveis,
        (SELECT COUNT(*) FROM produtos WHERE status = 'vendido') as produtos_vendidos,
        (SELECT COUNT(*) FROM pedidos) as total_pedidos,
        (SELECT COUNT(*) FROM pedidos WHERE status = 'pendente') as pedidos_pendentes,
        (SELECT SUM(total) FROM pedidos WHERE pagamento_status = 'aprovado') as receita_total,
        (SELECT COUNT(*) FROM usuarios) as total_clientes
");
$stats = $statsStmt->fetch();

// Pedidos recentes
$pedidosStmt = $pdo->query("
    SELECT p.*, u.nome as cliente_nome, u.email as cliente_email
    FROM pedidos p
    JOIN usuarios u ON p.usuario_id = u.id
    ORDER BY p.created_at DESC
    LIMIT 10
");
$pedidosRecentes = $pedidosStmt->fetchAll();

$pageTitle = 'Dashboard - Painel Administrativo';

include 'includes/admin-header.php';
?>

<div class="admin-content">
    <div class="admin-header">
        <h1>Dashboard</h1>
        <p>Bem-vindo ao painel administrativo, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>
    </div>
    
    <!-- Cards de Estatísticas -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div style="background: var(--emerald-primary); padding: 1.5rem; border-radius: var(--border-radius-md); color: white;">
            <div style="font-size: 2rem; font-weight: bold;"><?php echo $stats['total_produtos']; ?></div>
            <div style="opacity: 0.9;">Total de Obras</div>
        </div>
        <div style="background: var(--gold-metallic); padding: 1.5rem; border-radius: var(--border-radius-md); color: var(--black-sophisticated);">
            <div style="font-size: 2rem; font-weight: bold;"><?php echo $stats['produtos_disponiveis']; ?></div>
            <div style="opacity: 0.9;">Disponíveis</div>
        </div>
        <div style="background: #1e3a5f; padding: 1.5rem; border-radius: var(--border-radius-md); color: white;">
            <div style="font-size: 2rem; font-weight: bold;"><?php echo $stats['total_pedidos']; ?></div>
            <div style="opacity: 0.9;">Pedidos</div>
        </div>
        <div style="background: #2d5016; padding: 1.5rem; border-radius: var(--border-radius-md); color: white;">
            <div style="font-size: 2rem; font-weight: bold;"><?php echo formatCurrency($stats['receita_total'] ?? 0); ?></div>
            <div style="opacity: 0.9;">Receita Total</div>
        </div>
        <div style="background: #5c3d2e; padding: 1.5rem; border-radius: var(--border-radius-md); color: white;">
            <div style="font-size: 2rem; font-weight: bold;"><?php echo $stats['total_clientes']; ?></div>
            <div style="opacity: 0.9;">Clientes</div>
        </div>
        <div style="background: #8b3d3d; padding: 1.5rem; border-radius: var(--border-radius-md); color: white;">
            <div style="font-size: 2rem; font-weight: bold;"><?php echo $stats['pedidos_pendentes']; ?></div>
            <div style="opacity: 0.9;">Pendentes</div>
        </div>
    </div>
    
    <!-- Ações Rápidas -->
    <div style="margin-bottom: 2rem;">
        <h2 style="margin-bottom: 1rem;">Ações Rápidas</h2>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="produto-novo.php" class="btn btn-gold">➕ Nova Obra</a>
            <a href="categorias.php" class="btn btn-outline">📁 Categorias</a>
            <a href="pedidos.php" class="btn btn-outline">📦 Pedidos</a>
            <a href="clientes.php" class="btn btn-outline">👥 Clientes</a>
            <a href="mensagens.php" class="btn btn-outline">💬 Mensagens</a>
            <a href="relatorios.php" class="btn btn-outline">📊 Relatórios</a>
        </div>
    </div>
    
    <!-- Pedidos Recentes -->
    <div style="background: var(--black-light); padding: 1.5rem; border-radius: var(--border-radius-md); border: 1px solid rgba(201, 166, 70, 0.1);">
        <h2 style="margin-bottom: 1rem;">Pedidos Recentes</h2>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--gold-metallic);">
                    <th style="padding: 1rem; text-align: left;">Pedido</th>
                    <th style="padding: 1rem; text-align: left;">Cliente</th>
                    <th style="padding: 1rem; text-align: left;">Valor</th>
                    <th style="padding: 1rem; text-align: left;">Status</th>
                    <th style="padding: 1rem; text-align: left;">Data</th>
                    <th style="padding: 1rem; text-align: left;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedidosRecentes as $pedido): ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <td style="padding: 1rem;"><?php echo htmlspecialchars($pedido['codigo_pedido']); ?></td>
                    <td style="padding: 1rem;">
                        <?php echo htmlspecialchars($pedido['cliente_nome']); ?><br>
                        <small style="color: var(--gray-elegant);"><?php echo htmlspecialchars($pedido['cliente_email']); ?></small>
                    </td>
                    <td style="padding: 1rem;"><?php echo formatCurrency($pedido['total']); ?></td>
                    <td style="padding: 1rem;">
                        <span style="padding: 0.25rem 0.75rem; background: <?php 
                            echo $pedido['status'] === 'entregue' ? 'var(--emerald-primary)' : 
                                ($pedido['status'] === 'pendente' ? '#8b3d3d' : 'var(--gold-metallic)'); 
                        ?>; border-radius: var(--border-radius-sm); font-size: 0.875rem;">
                            <?php echo ucfirst(str_replace('_', ' ', $pedido['status'])); ?>
                        </span>
                    </td>
                    <td style="padding: 1rem;"><?php echo date('d/m/Y H:i', strtotime($pedido['created_at'])); ?></td>
                    <td style="padding: 1rem;">
                        <a href="pedido-detalhes.php?id=<?php echo $pedido['id']; ?>" class="btn btn-sm btn-outline">Ver</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="margin-top: 1rem; text-align: right;">
            <a href="pedidos.php" class="btn btn-sm btn-outline">Ver Todos os Pedidos →</a>
        </div>
    </div>
</div>

<style>
.admin-content {
    padding: 2rem;
    max-width: 1400px;
    margin: 0 auto;
}
.admin-header {
    margin-bottom: 2rem;
}
.admin-header h1 {
    color: var(--gold-metallic);
    margin-bottom: 0.5rem;
}
</style>

<?php include 'includes/admin-footer.php'; ?>
