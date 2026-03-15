<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$db = new SQLite3('a/.eggziedb.db');
$db1 = $db;
$db->exec('CREATE TABLE IF NOT EXISTS ibo(id INTEGER PRIMARY KEY NOT NULL,mac_address VARCHAR(100),username VARCHAR(100),password VARCHAR(100),expire_date VARCHAR(100),url VARCHAR(100),title VARCHAR(100),created_at VARCHAR(100))');
$res = $db->query('SELECT * FROM ibo');

if(isset($_GET['index'])) {
    $index = $_GET['index'];

} else {

    $index = ""; // Default value

}

if(isset($_GET['update'])) {
    $user_id = $_GET['update'];
    $res1 = $db->query("SELECT * FROM ibo WHERE id = '$user_id'");
    while ($row1 = $res1->fetchArray()) {
                                  
        $user_id = $row1['id'];
        $username = $row1['username'];
        $password = $row1['password'];
        $expire_date = $row1['expire_date'];
        $mac_address_old = $row1['mac_address'];
        $dns = $row1['url'];
        $extra = $row1['extra'];
        $title = $row1['title'];
        
    }
} else {
    echo "<script>alert('Selecione o usuario a ser editado!');</script>";
    header('Location: users.php');
}

include 'includes/header.php';

if (isset($_POST['submit'])) {
    
            $usuario =  $_POST['username'];
            $mac_adress = strtoupper($_POST['mac_address']);
            $result = $db1->query("SELECT COUNT(*) as count FROM ibo WHERE mac_address = '$mac_adress' AND mac_address <> '$mac_address_old'");
            $row = $result->fetchArray(SQLITE3_ASSOC);
            $count = $row['count'];
        
            if($count || $usuario == "ADM") {
              echo "<script>alert('Já existe um usuario registrado com esse usuario que você esta tentando, por favor escolha outro!');window.location.href='users.php';</script>";
            } else {
    
    	$we = strtotime($_POST['expire_date']);
    	$ne = date('Y-m-d', $we);
    	$start = date('Y-m-d');
    	$end = date('h:m:s');
    	$full = $start . 'T' . $end . '.000000Z';
    	$mac_adress = strtoupper($_POST['mac_address']);
    	$username = $_POST['username'];
    	$password = $_POST['password'];
    	$dns = $_POST['url'];
    	$title = $_POST['title'];
    	$id = $_POST['id'];
    	$descricao = $_POST['Descricao'];
    	$db1->exec("UPDATE ibo SET mac_address = '$mac_adress', username = '$username', password = '$password', expire_date = '$ne', url = '$dns', title = '$title', extra = '$descricao' WHERE id = '$id'");
    
    	$db1->close();
        echo "<script>window.location.href='users.php';</script>";
        
            }
        
}


?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var macAddressInput = document.getElementById("mac_address");

    macAddressInput.addEventListener("input", function(e) {
        var value = e.target.value;
        value = value.replace(/[^a-fA-F0-9]/g, "").toUpperCase();

        var formattedValue = "";
        for (var i = 0; i < value.length; i++) {
            formattedValue += value[i];
            if ((i + 1) % 2 === 0 && i < value.length - 1) {
                formattedValue += ":";
            }
        }

        e.target.value = formattedValue;
    });
});
</script>
<script>
function extract(event) {
  event.preventDefault(); // Prevent page refresh

  var m3uLink = document.getElementById("m3u_address").value;

  // Extract server URL
  var serverUrl = m3uLink.split("/get.php")[0];
  document.getElementById("server_url").value = serverUrl;

  // Extract username
  var username = getParameterByName("username", m3uLink);
  document.getElementById("username").value = username;

  // Extract password
  var password = getParameterByName("password", m3uLink);
  document.getElementById("password").value = password;
}

function getParameterByName(name, url) {
  name = name.replace(/[\[\]]/g, "\\$&");
  var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
      results = regex.exec(url);
  if (!results) return "";
  if (!results[2]) return "";
  return decodeURIComponent(results[2].replace(/\+/g, " "));
}


</script>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-1 text-white fw-bold"><i class="fas fa-user-edit me-2 text-primary"></i> Atualizar Usuário</h1>
</div>
<div class="glass-card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-user-cog me-2"></i> Editar Dados do Usuário</h6>
    </div>
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $user_id; ?>">
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="mac_address">ENDEREÇO MAC / DISPOSITIVO</label>
                    <input class="form-control text-uppercase font-monospace" id="description" name="mac_address" value="<?php echo htmlspecialchars($mac_address_old); ?>" type="text" required/>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="title">NOME DO SERVIDOR / PLAYLIST</label>
                    <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($title); ?>" id="discription" required/>
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label text-light fw-semibold" for="dns">URL / DNS DO SERVIDOR</label>
                <input type="text" class="form-control" name="url" value="<?php echo htmlspecialchars($dns); ?>" id="discription" required/>
            </div>
            <div class="form-group mb-3">
                <label class="form-label text-light fw-semibold" for="Descricao">NOME COMPLETO DO CLIENTE</label>
                <input type="text" class="form-control" name="Descricao" value="<?php echo htmlspecialchars($extra); ?>" id="Descricao" required/>
            </div>
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="username">USUÁRIO DE LOGIN</label>
                    <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($username); ?>" id="discription" required/>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="password">SENHA DE LOGIN</label>
                    <input type="text" class="form-control" name="password" value="<?php echo htmlspecialchars($password); ?>" id="discription" required/>
                </div>
            </div>
            <div class="form-group mb-4">
                <label class="form-label text-light fw-semibold" for="expire_date">DATA DE EXPIRAÇÃO</label>
                <input type="date" class="form-control" name="expire_date" value="<?php echo $expire_date; ?>" id="datepicker" required/>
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
</div>

include 'includes/footer.php';
?>

</html>