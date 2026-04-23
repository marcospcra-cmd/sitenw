<?php
/**
 * Emerald Sculptures Gallery - Login Administrativo
 */

require_once '../config.php';

// Se já estiver logado, redirecionar para dashboard
if (isAdminLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Preencha todos os campos.';
    } else {
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("SELECT * FROM administradores WHERE email = :email AND status = 'ativo'");
            $stmt->execute([':email' => $email]);
            $admin = $stmt->fetch();
            
            if ($admin && verifyPassword($password, $admin['senha_hash'])) {
                // Login bem-sucedido
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['nome'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_level'] = $admin['nivel'];
                $_SESSION['admin_permissions'] = json_decode($admin['permissoes'], true);
                
                // Atualizar último acesso
                $pdo->prepare("UPDATE administradores SET ultimo_acesso = NOW() WHERE id = :id")
                    ->execute([':id' => $admin['id']]);
                
                // Log da ação
                logAdminAction($admin['id'], 'login_admin', 'administradores', $admin['id']);
                
                redirect('index.php');
            } else {
                $error = 'E-mail ou senha incorretos.';
            }
        } catch (Exception $e) {
            $error = 'Erro ao processar login. Tente novamente.';
            error_log("Admin Login Error: " . $e->getMessage());
        }
    }
}

$pageTitle = 'Login Admin - Emerald Gallery';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--emerald-dark) 0%, var(--black-sophisticated) 100%);
        }
        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 2rem;
        }
        .login-box {
            background: var(--black-light);
            padding: 3rem 2rem;
            border-radius: var(--border-radius-lg);
            border: 1px solid rgba(201, 166, 70, 0.2);
            box-shadow: var(--shadow-lg);
        }
        .login-logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-logo h1 {
            font-family: var(--font-primary);
            color: var(--gold-metallic);
            font-size: 1.75rem;
            letter-spacing: 2px;
        }
        .login-logo p {
            color: var(--gray-elegant);
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }
        .login-title {
            text-align: center;
            color: var(--white-soft);
            margin-bottom: 2rem;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-logo">
                <h1>EMERALD GALLERY</h1>
                <p>Painel Administrativo</p>
            </div>
            
            <h2 class="login-title">Acesso Restrito</h2>
            
            <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="email">E-mail</label>
                    <input type="email" id="email" name="email" class="form-control" required 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                           placeholder="admin@emeraldgallery.com">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Senha</label>
                    <input type="password" id="password" name="password" class="form-control" required 
                           placeholder="••••••••">
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; color: var(--gray-elegant); font-size: 0.875rem;">
                        <input type="checkbox" name="remember" style="accent-color: var(--gold-metallic);">
                        Lembrar-me
                    </label>
                    <a href="recuperar-senha.php" style="color: var(--gold-metallic); font-size: 0.875rem;">Esqueceu a senha?</a>
                </div>
                
                <button type="submit" class="btn btn-gold" style="width: 100%;">
                    Entrar no Painel
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 1.5rem;">
                <a href="../index.php" style="color: var(--gray-elegant); font-size: 0.875rem;">← Voltar ao site</a>
            </div>
        </div>
    </div>
</body>
</html>
