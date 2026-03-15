<?php
function getIPAddress() {
    $ip = 'undefined';
    if (isset($_SERVER)) {
        $ip = $_SERVER['REMOTE_ADDR'];
        if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else if (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
    } else {
        $ip = getenv('REMOTE_ADDR');
        if (getenv('HTTP_X_FORWARDED_FOR')) {
            $ip = getenv('HTTP_X_FORWARDED_FOR');
        } else if (getenv('HTTP_CLIENT_IP')) {
            $ip = getenv('HTTP_CLIENT_IP');
        }
    }
    $ip = htmlspecialchars($ip, ENT_QUOTES, 'UTF-8');
    return $ip;
}

session_start();

// Carregar informações do arquivo JSON
$info = json_decode(file_get_contents('./includes/eggzie.json'), true);
$aa = isset($info['info']['aa']) ? $info['info']['aa'] : '2';

// Criar ou abrir banco de dados SQLite
$db = new SQLite3('./a/.eggziepanels.db');
$db->exec('CREATE TABLE IF NOT EXISTS USERS(id INT PRIMARY KEY, NAME TEXT, USERNAME TEXT, PASSWORD TEXT, LOGO TEXT)');

// Verificar se não há usuários e inserir um usuário padrão
$userCountQuery = $db->query('SELECT COUNT(*) as count FROM USERS');
$userCount = $userCountQuery->fetchArray()['count'];
if ($userCount == 0) {
    $db->exec("INSERT INTO USERS(id, NAME, USERNAME, PASSWORD, LOGO) VALUES('1', 'Your Name', 'admin', 'admin', 'img/logo.png')");
}

// Obter dados do usuário padrão
$userQuery = $db->query("SELECT * FROM USERS WHERE id='1'");
$user = $userQuery->fetchArray();
$userName = isset($user['NAME']) ? $user['NAME'] : 'Admin';
$userLogo = isset($user['LOGO']) ? $user['LOGO'] : 'img/logo.png';

$errorMessage = "";

function LoginReseller($usernamee, $password) {
    global $errorMessage;
    $db = new SQLite3('./a/.eggziedb.db');
    $query = "SELECT * FROM sub_revenda WHERE usuario='" . $db->escapeString($usernamee) . "'";
    $result = $db->query($query);
    
    $revendaId = null;
    $passwordFromDB = null;
    $usuario = null;

    while ($row = $result->fetchArray()) {
        $revendaId = $row['id'];
        $name = $row['nome'];
        $usuario = $row['usuario'];
        $passwordFromDB = $row['senha'];
    }

    if (empty($revendaId)) {
        $errorMessage = 'Usuário não encontrado.';
    } else if ($passwordFromDB == $password) {
        $_SESSION['eggzie_iboPlayer3'] = true;
        $_SESSION['reseller_name'] = $usuario;
        $_SESSION['aviso_reseller'] = false;
        $_SESSION['id'] = $revendaId;
        header('Location: sub_revenda/index.php');
        exit();
    } else {
        $errorMessage = 'Senha incorreta!';
    }
    $db->close();
}

function LoginSeller($usernamee, $password) {
    global $errorMessage;
    $db = new SQLite3('./a/.eggziedb.db');
    $query = "SELECT * FROM revenda WHERE usuario='" . $db->escapeString($usernamee) . "'";
    $result = $db->query($query);
    
    $revendaId = null;
    $passwordFromDB = null;
    $usuario = null;

    while ($row = $result->fetchArray()) {
        $revendaId = $row['id'];
        $name = $row['nome'];
        $usuario = $row['usuario'];
        $passwordFromDB = $row['senha'];
    }

    if (empty($revendaId)) {
         LoginReseller($usernamee, $password);
    } else if ($passwordFromDB == $password) {
        $_SESSION['eggzie_iboPlayer2'] = true;
        $_SESSION['seller_name'] = $usuario;
        $_SESSION['aviso_seller'] = false;
        $_SESSION['id'] = $revendaId;
        header('Location: revenda/index.php');
        exit();
    } else {
         LoginReseller($usernamee, $password);
    }
    $db->close();
}

// Verificar login
if (isset($_POST['login'])) {
    $usernamee = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM USERS WHERE USERNAME='" . $db->escapeString($usernamee) . "'";
    $result = $db->query($query);
    
    $userId = null;
    $passwordFromDB = null;
    $username = null;

    while ($row = $result->fetchArray()) {
        $userId = $row['id'];
        $name = $row['NAME'];
        $username = $row['USERNAME'];
        $passwordFromDB = $row['PASSWORD'];
        $logo = $row['LOGO'];
    }

    if (empty($userId)) {
        LoginSeller($usernamee, $password);
    } else if ($passwordFromDB == $password) {
        $_SESSION['eggzie_iboPlayer'] = true;
        $_SESSION['N'] = $userId;
        $_SESSION['admin_name'] = $username;
        $_SESSION['id'] = $userId;
        header('Location: users.php');
        exit();
    } else {
        LoginSeller($usernamee, $password);
        if(empty($errorMessage)) { $errorMessage = "Senha Incorreta!"; }
    }
}

// Gravar log de acesso
$date = date('d-m-Y H:i:s');
$ipAddress = getIPAddress();
$logDb = new SQLite3('./a/.logs.db');
$logDb->exec('CREATE TABLE IF NOT EXISTS logs(id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, date TEXT, ipaddress TEXT)');
$logDb->exec("INSERT INTO logs(date, ipaddress) VALUES('" . $date . "', '" . $ipAddress . "')");

// Criar ou abrir outro banco de dados SQLite
$dataDb = new SQLite3('./a/.eggziedb.db');
$dataDb->exec('CREATE TABLE IF NOT EXISTS ibo(id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, mac_address VARCHAR(100), username VARCHAR(100), password VARCHAR(100), expire_date VARCHAR(100), url VARCHAR(100), title VARCHAR(100), created_at VARCHAR(100))');
$dataDb->exec('CREATE TABLE IF NOT EXISTS theme(id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(100), url VARCHAR(100))');

$db->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IBO MASTER - Login</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-glow: rgba(78, 115, 223, 0.4);
            --bg-dark: #0f172a;
            --glass-bg: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
        }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            min-height: 100vh;
            color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 420px;
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.6), 0 0 40px var(--primary-glow);
        }

        .brand-logo {
            width: 140px;
            margin-bottom: 2rem;
            filter: drop-shadow(0 0 15px rgba(255,255,255,0.2));
            transition: transform 0.3s ease;
        }
        
        .brand-logo:hover {
            transform: scale(1.05);
        }

        .form-control {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff;
            padding: 0.8rem 1.2rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
            color: #fff;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .btn-primary {
            background: linear-gradient(to right, #6366f1, #8b5cf6);
            border: none;
            border-radius: 12px;
            padding: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #4f46e5, #7c3aed);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(124, 58, 237, 0.7);
        }

        .btn-outline-light {
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            padding: 0.8rem;
            transition: all 0.3s ease;
        }

        .btn-outline-light:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .dev-credit {
            font-size: 0.85rem;
            color: #94a3b8;
        }
        
        .dev-credit a {
            color: #c4b5fd;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .dev-credit a:hover {
            color: #fff;
        }
    </style>
</head>
<body>
    
    <div class="login-card text-center">
        <img src="<?php echo htmlspecialchars($userLogo); ?>" alt="Logo" class="brand-logo">
        
        <h3 class="fw-bold mb-1">IBO MASTER</h3>
        <p class="text-secondary mb-4">Bem-vindo, <?php echo htmlspecialchars($userName); ?></p>
        
        <?php if(!empty($errorMessage)): ?>
            <div class="alert alert-danger rounded-3 border-0 bg-danger text-white bg-opacity-75" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $errorMessage; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="position-relative mb-3">
                <input type="text" class="form-control" name="username" placeholder="Nome de usuário" required autofocus>
                <i class="fas fa-user input-icon"></i>
            </div>
            
            <div class="position-relative mb-4">
                <input type="password" class="form-control" name="password" placeholder="Senha" required>
                <i class="fas fa-lock input-icon"></i>
            </div>
            
            <button type="submit" name="login" class="btn btn-primary w-100 mb-3">
                <i class="fas fa-sign-in-alt me-2"></i> ACESSAR
            </button>
        </form>

        <a href="meu/super_ibo.apk" class="btn btn-outline-light w-100">
            <i class="fas fa-download me-2"></i> Baixar App
        </a>

        <div class="mt-5 dev-credit">
            Sistema desenvolvido por <br>
            <a href="https://midiadigitalvs.com.br/" target="_blank">MIDIA DIGITAL VS</a>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>