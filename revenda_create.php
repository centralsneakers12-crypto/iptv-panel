<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$db = new SQLite3('./a/.eggziedb.db');
$db->exec('CREATE TABLE IF NOT EXISTS `revenda` (
    `id` INTEGER PRIMARY KEY,
    `nome` TEXT NOT NULL,
    `usuario` TEXT NOT NULL,
    `senha` TEXT NOT NULL,
    `registro` TIMESTAMP NOT NULL,
    `macs` INTEGER NOT NULL
);');

$res = $db->query('SELECT * FROM revenda');

include 'includes/header.php';

if(isset($_GET['index'])) {
    $index = $_GET['index'];

} else {

    $index = ""; // Default value

}


if (isset($_POST['submit'])) {
	
	$usuario = $_POST['username'];
	$result = $db->query("SELECT COUNT(*) as count FROM revenda WHERE usuario = '$usuario'");
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $count = $row['count'];
    
    $result = $db->query("SELECT COUNT(*) as count FROM sub_revenda WHERE usuario = '$usuario'");
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $count2 = $row['count'];
    
    $count = $count + $count2;
      
    if($count || $usuario == "ADM") {
      echo "<script>alert('Já existe um sub revenda/revenda com esse usuario, por favor escolha outro!');window.location.href='revenda.php';</script>";
    } else {
        
    	$registro = date('Y/m/d');
    	$nome = $_POST['nome'];
    	$senha = $_POST['password'];
    	$macs = $_POST['macs'];
    	$descricao = $_POST['Descricao'];
    	
        $query = "SELECT MAX(max_value) AS maior_valor FROM (
                SELECT MAX(id_ref) AS max_value FROM revenda
                UNION
                SELECT MAX(id_ref) AS max_value FROM sub_revenda
              ) as combined";
        $result = $db->query($query);
        $row = $result->fetchArray(SQLITE3_ASSOC);
        $ref_id = $row['maior_valor'];
        $ref_id++;
        echo "O maior valor da coluna é: " . $row['maior_valor'];
    	
    	$db->exec("INSERT INTO revenda (nome, usuario, senha, registro, macs, extra, id_ref) VALUES('$nome', '$usuario', '$senha', '$registro', '$macs', '$descricao', '$ref_id')");
    	$db->close();
    	
    	// criar arquivos default:

    $caminho_arquivo = "a/rtx/";
    $resultado = file_put_contents($caminho_arquivo . "Setting_$usuario.json", file_get_contents($caminho_arquivo . "Setting.json"));
	$resultado = file_put_contents($caminho_arquivo . "logo_filenames_$usuario.json", file_get_contents($caminho_arquivo . "logo_filenames.json"));
	$resultado = file_put_contents($caminho_arquivo . "image_filenames_$usuario.json", file_get_contents($caminho_arquivo . "image_filenames.json"));
	$resultado = file_put_contents("a/note_$usuario.json", file_get_contents("a/note.json"));
	$resultado = file_put_contents("a/qrcode_$usuario.json", file_get_contents("a/qrcode.json"));
	$caminho_arquivo = "api/theme_$usuario.json";
	$resultado = file_put_contents($caminho_arquivo, file_get_contents("api/theme.json"));

	// inserir ADS default

	$adb->exec("INSERT INTO ads (title, url, owner) VALUES('Exemplo', 'https://iboj.online/ibo/banner/aquaman2.png', '$usuario')");

	// inserir canal default
	
	$db = new SQLite3('./api/intro.db'); // Replace with your database configuration
	$db->exec("INSERT INTO intro (url, owner) VALUES ('Nenhuma URL definida', '$usuario')");

        echo "<script>window.location.href='revenda.php'</script>";

    }
}


?>


<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-1 text-white fw-bold"><i class="fas fa-user-plus me-2 text-primary"></i> Criar Nova Revenda</h1>
</div>

<div class="glass-card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-id-card me-2"></i> Detalhes da Nova Revenda</h6>
    </div>
    <div class="card-body">
        <form method="post">
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="nome">NOME COMPLETO</label>
                    <input class="form-control" id="nome" name="nome" placeholder="Digite o Nome da Revenda" type="text" required/>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="macs">LIMITE DE MACs</label>
                    <input type="number" min="1" max="50000" class="form-control font-monospace text-info" name="macs" placeholder="Ex: 100" id="macs" required/>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="username">USUÁRIO DE ACESSO</label>
                    <input type="text" class="form-control" name="username" placeholder="Digite o usuário de login" id="username" required/>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="password">SENHA DE ACESSO</label>
                    <input type="text" class="form-control" name="password" placeholder="Digite a senha" id="password" required/>
                </div>
            </div>

            <div class="form-group mb-4">
                <label class="form-label text-light fw-semibold" for="Descricao">OBSERVAÇÕES (OPCIONAL)</label>
                <input class="form-control" id="Descricao" name="Descricao" placeholder="Informações adicionais da revenda" type="text"/>
            </div>
            
            <div class="d-grid mt-4">
                <button class="btn btn-success btn-lg shadow-sm" name="submit" type="submit">
                    <i class="fas fa-check-circle me-2"></i> CRIAR REVENDA
                </button>
            </div>
        </form>
    </div>
</div>

<br><br><br>

<?php 
include 'includes/footer.php';
?>
</html>
