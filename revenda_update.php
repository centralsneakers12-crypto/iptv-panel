<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$db = new SQLite3('./a/.eggziedb.db');


if(isset($_GET['update'])) {
    $revenda_id = $_GET['update'];
    $res1 = $db->query("SELECT * FROM revenda WHERE id = '$revenda_id'");
    while ($row1 = $res1->fetchArray()) {
                                  
        $revenda_id = $row1['id'];
        $revenda_nome = $row1['nome'];
        $revenda_usuario = $row1['usuario'];
        $revenda_senha = $row1['senha'];
        $revenda_registro = $row1['registro'];
        $revenda_macs = $row1['macs'];
        $revenda_extra = $row1['extra'];
        
    }
} else {
    echo "<script>alert('Selecione o revenda a ser editado!');</script>";
    header('Location: revenda.php');
}

if(isset($_GET['index'])) {
    $index = $_GET['index'];

} else {

    $index = ""; // Default value

}


if (isset($_POST['submit'])) {
	
	$usuario = $_POST['username'];
	$result = $db->query("SELECT COUNT(*) as count FROM revenda WHERE usuario = '$usuario' AND id <> '$revenda_id'");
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
    	$Descricao = $_POST['Descricao'];
    	
    	$result = $db->query("SELECT usuario FROM revenda WHERE id = '$revenda_id'");
        // Iterate over the fetched results
         while ($row = $result->fetchArray()) {
             // Output the value of the column
             $user = $row['usuario'];
             break;
         }
                                    
    	$db->exec("UPDATE revenda SET nome = '$nome', usuario = '$usuario', senha = '$senha', macs = '$macs', extra = '$Descricao' WHERE id = '$revenda_id'");
    	$db->exec("UPDATE ibo SET seller = '$usuario' WHERE seller = '$user'");
    	
    	// renomear arquivos e outros
        rename("a/rtx/Setting_$user.json", "a/rtx/Setting_$usuario.json");
        rename("a/rtx/logo_filenames_$user.json", "a/rtx/logo_filenames_$usuario.json");
        rename("a/rtx/image_filenames_$user.json", "a/rtx/image_filenames_$usuario.json");
              rename("a/note_$user.json", "a/note_$usuario.json");
        rename("api/theme_$user.json", "api/theme_$usuario.json");
        
        $db2 = new SQLite3("api/.adb.db");
        $db2->exec("UPDATE ads SET owner = '$usuario' WHERE owner = '$user'");
        $db3 = new SQLite3("api/intro.db");
        $db3->exec("UPDATE intro SET owner = '$usuario' WHERE owner = '$user'");
    
    	
    	$db->close();
    	header('Location: revenda.php');
    }
}

include 'includes/header.php';

?>


<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-1 text-white fw-bold"><i class="fas fa-edit me-2 text-primary"></i> Atualizar Revenda</h1>
</div>

<div class="glass-card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-id-card me-2"></i> Editar Dados da Revenda</h6>
    </div>
    <div class="card-body">
        <form method="post">
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="nome">NOME COMPLETO</label>
                    <input class="form-control" id="nome" name="nome" placeholder="Digite o Nome da Revenda" type="text" value="<?php echo htmlspecialchars($revenda_nome); ?>" required/>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="macs">LIMITE DE MACs</label>
                    <input type="number" min="1" max="50000" class="form-control font-monospace text-info" name="macs" placeholder="Ex: 100" id="macs" value="<?php echo htmlspecialchars($revenda_macs); ?>" required/>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="username">USUÁRIO DE ACESSO</label>
                    <input type="text" class="form-control" name="username" placeholder="Digite o usuário de login" id="username" value="<?php echo htmlspecialchars($revenda_usuario); ?>" required/>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="password">SENHA DE ACESSO</label>
                    <input type="text" class="form-control" name="password" placeholder="Digite a senha" id="password" value="<?php echo htmlspecialchars($revenda_senha); ?>" required/>
                </div>
            </div>

            <div class="form-group mb-4">
                <label class="form-label text-light fw-semibold" for="Descricao">OBSERVAÇÕES (OPCIONAL)</label>
                <input class="form-control" id="Descricao" name="Descricao" placeholder="Informações adicionais da revenda" type="text" value="<?php echo htmlspecialchars($revenda_extra); ?>"/>
            </div>
            
            <div class="d-grid mt-4">
                <button class="btn btn-primary btn-lg shadow-sm" name="submit" type="submit">
                    <i class="fas fa-save me-2"></i> SALVAR ALTERAÇÕES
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
