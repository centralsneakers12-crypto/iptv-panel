<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$db = new SQLite3('./a/.eggziedb.db');
$db->exec('CREATE TABLE IF NOT EXISTS ibo(id INTEGER PRIMARY KEY NOT NULL,mac_address VARCHAR(100),username VARCHAR(100),password VARCHAR(100),expire_date VARCHAR(100),url VARCHAR(100),title VARCHAR(100),created_at VARCHAR(100))');
$res = $db->query('SELECT * FROM ibo');

if(isset($_GET['index'])) {
    $index = $_GET['index'];

} else {

    $index = ""; // Default value

}

include 'includes/header.php';

if (isset($_POST['submit'])) {
    
    $usuario =  $_POST['username'];
    $mac_address = strtoupper($_POST['mac_address']);
    $result = $db->query("SELECT COUNT(*) as count FROM ibo WHERE mac_address = '$mac_address'");
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $count = $row['count'];

    if($count || $usuario == "ADM") {
      echo "<script>alert('Já existe um usuario registrado com esse MAC que você esta tentando, por favor escolha outro!');window.location.href='users.php';</script>";
    } else {
    
    	$we = strtotime($_POST['expire_date']);
    	$ne = date('Y-m-d', $we);
    	$start = date('Y-m-d');
    	$end = date('h:m:s');
    	$full = $start . 'T' . $end . '.000000Z';
    	$db->exec('INSERT INTO ibo(mac_address, username, password, expire_date, url, title, created_at, seller, extra) VALUES(\'' . strtoupper($_POST['mac_address']) . '\', \'' . $_POST['username'] . '\', \'' . $_POST['password'] . '\', \'' . $ne . '\', \'' . $_POST['dns'] . '\', \'' . $_POST['title'] . '\',\'' . $full . '\', \'' . $admin_name. '\', \'' . $_POST['Descricao']. '\')');
    	$db->close();
      echo "<script>window.location.href='users.php';</script>";
    }
}

$playlistNames = [
    'Ultimate Entertainment',
    'Global TV Hub',
    'Prime Streaming Zone',
    'All-in-One IPTV Lounge',
    'HD Channel Showcase',
    'Sports Mania',
    'Movie Magic',
    'News Network Central',
    'Kids Fun Zone',
    'Lifestyle Paradise',
    'Documentary Delight',
    'Music Melodies',
    'Comedy Central',
    'Reality TV Extravaganza',
    'Traveler\'s Guide',
    'Sci-Fi Spectacle',
    'Health and Fitness Channel',
    'Gaming Galaxy',
    'Fashion Forward',
    'Business Buzz',
    'Foodie Haven',
    'Educational Excellence',
    'Thriller Theater',
    'History Channel Vault',
    'Cartoons Unlimited',
    'Tech Titans',
    'Wildlife Adventure',
    'Artistic Expressions',
    'Supernatural Secrets',
    'Retro Rewind',
    'Romance Reels',
    'Spiritual Serenity',
    'DIY Network',
    'Car Enthusiast\'s Paradise',
    'Action Packed',
    'True Crime Stories',
    'International Flavor',
    'Nature\'s Wonders',
    'Home Makeover Madness',
    'Anime Haven',
    'Pop Culture Playground',
    'Hidden Gems',
    'Blockbuster Bonanza',
    'Motivational Mojo',
    'Vintage Vibes',
    'Outdoor Expeditions',
    'Social Media Stars',
    'Celebrity Showcase',
    'Science and Technology Marvels',
    'Fitness Freaks'
];

$randomPlaylistName = $playlistNames[array_rand($playlistNames)];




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
    <h1 class="h3 mb-1 text-white fw-bold"><i class="fas fa-user-plus me-2 text-primary"></i> CRIAR E ATIVAR USUÁRIOS</h1>
</div>
    <div class="glass-card mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-download me-2"></i> EXTRAIR LISTA M3U</h6>
        </div>
        <div class="card-body">
            <form>
                <div class="form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="m3u_address">
                        <strong>COLE O LINK M3U AQUI:</strong>
                    </label>
                    <div class="input-group">
                        <input class="form-control" id="m3u_address" name="m3u_address" placeholder="COLE AQUI SUA LISTA M3U" type="text" required/>
                        <button class="btn btn-success" id="extract_button" onclick="extract(event)" >
                            <i class="fas fa-expand me-2"></i>EXTRAIR
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="glass-card mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-user-edit me-2"></i> DADOS DO NOVO USUÁRIO</h6>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="mac_address">ENDEREÇO MAC (ex: 00:1A:79:...)</label>
                    <input class="form-control text-uppercase font-monospace" id="mac_address" name="mac_address" placeholder="Digite o endereço MAC" type="text" value="<?php echo strtoupper($index); ?>" required/>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="title">NOME DO SERVIDOR / PLAYLIST</label>
                    <input type="text" class="form-control" name="title" placeholder="Digite o nome do Servidor" id="discription" value="<?php echo htmlspecialchars($randomPlaylistName); ?>" required/>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="dns">URL / DNS DO SERVIDOR</label>
                    <input type="text" class="form-control" name="dns" placeholder="Ex: http://meuservidor.com:80" id="server_url" required/>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label text-light fw-semibold" for="Descricao">NOME COMPLETO DO CLIENTE</label>
                    <input type="text" class="form-control" name="Descricao" placeholder="Digite o nome completo" id="Descricao" required/>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label text-light fw-semibold" for="username">USUÁRIO DE LOGIN</label>
                        <input type="text" class="form-control" name="username" placeholder="Digite o usuário" id="username" required/>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label text-light fw-semibold" for="password">SENHA DE LOGIN</label>
                        <input type="text" class="form-control" name="password" placeholder="Digite a senha" id="password" required/>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label text-light fw-semibold" for="expire_date">DATA DE EXPIRAÇÃO</label>
                    <input type="date" class="form-control" name="expire_date" id="expire_date" required/>
                </div>
                <div class="d-grid mt-4">
                    <button class="btn btn-success btn-lg shadow-sm" name="submit" type="submit">
                        <i class="fas fa-check-circle me-2"></i> SALVAR USUÁRIO
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<br><br><br>

<script>
$('#confirm-delete').on('show.bs.modal', function(e) {
    $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
});
</script>


</body>
<?php 
include 'includes/footer.php';
?>
</html>
