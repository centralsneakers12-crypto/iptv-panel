<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$results_per_page = 100;

if (isset($_GET['view'])) {
    $page = $_GET['view'];
} else {
    $page = 1;
}

$start_from = ($page - 1) * $results_per_page;
$db1 = new SQLite3('a/.eggziedb.db');

// Search functionality
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$searchQuery = '';
if (!empty($searchTerm)) {
    $searchQuery = "WHERE nome LIKE '%" . $db1->escapeString($searchTerm) . "%' OR usuario LIKE '%" . $db1->escapeString($searchTerm) . "%'";
}

$result = $db1->query("SELECT COUNT(id) AS total FROM sub_revenda $searchQuery");
$rownew = $result->fetchArray();
$totaleview = $rownew['total'];
$total_pages = ceil($rownew['total'] / $results_per_page);
$res1 = $db1->query("SELECT * FROM sub_revenda $searchQuery ORDER BY id ASC LIMIT $start_from, $results_per_page");

if (isset($_GET['delete'])) {
    $ids_to_delete = explode(',', $_GET['delete']);
    foreach ($ids_to_delete as $id) {
        if (!is_numeric($id)) continue;
        
        $result_usuario = $db1->query("SELECT usuario FROM sub_revenda WHERE id = $id");
        if ($row = $result_usuario->fetchArray()) {
             $user = $row['usuario'];
             
             $db1->exec("DELETE FROM sub_revenda WHERE id = $id");
             $db1->exec("UPDATE ibo SET seller = 'ADM' WHERE seller= '$user'");
             // remover arquivos e outros
             @unlink("a/rtx/Setting_$user.json");
             @unlink("a/rtx/logo_filenames_$user.json");
             @unlink("a/rtx/image_filenames_$user.json");
             @unlink("a/note_$user.json");
             @unlink("api/theme_$user.json");
             
             $db2 = new SQLite3("api/.adb.db");
             $db2->exec("DELETE FROM ads WHERE owner = '$user'");
             $db3 = new SQLite3("api/intro.db");
             $db3->exec("DELETE FROM intro WHERE owner = '$user'");
        }
    }
    header('Location: sub_revenda.php');
    exit();
}

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0 text-white fw-bold"><i class="fas fa-users-cog me-2 text-primary"></i> Gerenciamento de Sub Revendas</h2>
    <span class="badge bg-primary px-3 py-2 rounded-pill"><i class="fas fa-chart-bar me-1"></i> Total: <?php echo $totaleview; ?></span>
</div>

<div class="glass-card mb-4">
    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <form method="get" class="d-flex flex-grow-1" style="max-width: 500px;">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Pesquise por nome ou usuario..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-search"></i> Pesquisar</button>
            </div>
        </form>
        
        <div class="d-flex gap-2">
            <a href="./sub_revenda_create.php" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-1"></i> Nova Sub Revenda
            </a>
            <button type="button" class="btn btn-danger shadow-sm" id="excluirSelecionados">
                <i class="fas fa-trash me-1"></i> Excluir Selecionados
            </button>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-dark bg-opacity-25">
                    <tr>
                        <th width="5%" class="text-center">
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" id="selecionarTodos">
                            </div>
                        </th>
                        <th>Ref.ID</th>
                        <th>Nome</th>
                        <th>Usuário</th>
                        <th>Senha</th>
                        <th>Registro</th>
                        <th>Registrado por</th>
                        <th>MACs</th>
                        <th>Extra</th>
                        <th width="15%" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($totaleview > 0): ?>
                        <?php while ($row1 = $res1->fetchArray()) { ?>
                            <tr>
                                <?php
                                $subrevenda_id = $row1['id'];
                                $subrevenda_rid = htmlspecialchars($row1['id_ref'] ?? '');
                                $subrevenda_nome = htmlspecialchars($row1['nome'] ?? '');
                                $subrevenda_usuario = htmlspecialchars($row1['usuario'] ?? '');
                                $subrevenda_senha = htmlspecialchars($row1['senha'] ?? '');
                                $subrevenda_registro = htmlspecialchars($row1['registro'] ?? '');
                                $subrevenda_registrado = htmlspecialchars($row1['registrado_por'] ?? '');
                                $subrevenda_macs = htmlspecialchars($row1['macs'] ?? '');
                                $subrevenda_extra = htmlspecialchars($row1['extra'] ?? '');
                                ?>
                                <td class="text-center">
                                    <div class="form-check d-flex justify-content-center">
                                        <input class="form-check-input delete-checkbox" type="checkbox" name="delete_check[]" value="<?php echo $subrevenda_id; ?>">
                                    </div>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo $subrevenda_rid; ?></span></td>
                                <td class="fw-semibold text-white"><?php echo $subrevenda_nome; ?></td>
                                <td><?php echo $subrevenda_usuario; ?></td>
                                <td class="font-monospace text-muted"><?php echo $subrevenda_senha; ?></td>
                                <td><?php echo $subrevenda_registro; ?></td>
                                <td><span class="text-primary small fw-bold"><?php echo $subrevenda_registrado; ?></span></td>
                                <td><span class="badge bg-info text-dark"><?php echo $subrevenda_macs; ?></span></td>
                                <td><small class="text-muted"><?php echo $subrevenda_extra; ?></small></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="./sub_revenda_update.php?update=<?php echo $subrevenda_id; ?>" class="action-btn action-edit" title="Editar">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button type="button" class="action-btn action-delete border-0" onclick="SetModalFun('<?php echo $subrevenda_id;?>');" data-bs-toggle="modal" data-bs-target="#confirm-delete" title="Deletar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <div class="text-muted d-flex flex-column align-items-center">
                                    <i class="fas fa-users-cog fa-3x mb-3 opacity-50"></i>
                                    <h5>Nenhuma sub revenda encontrada</h5>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php if ($total_pages > 1): ?>
        <div class="card-footer bg-transparent border-top border-secondary py-3">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mb-0" data-bs-theme="dark">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="sub_revenda.php?view=<?php echo ($page - 1); ?>&search=<?php echo urlencode($searchTerm); ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link" href="sub_revenda.php?view=<?php echo $i; ?>&search=<?php echo urlencode($searchTerm); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="sub_revenda.php?view=<?php echo ($page + 1); ?>&search=<?php echo urlencode($searchTerm); ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="confirm-delete" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-danger">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title text-danger fw-bold" id="deleteModalLabel"><i class="fas fa-exclamation-triangle me-2"></i> Confirmar Exclusão</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4">
                <p class="mb-0">Você tem certeza absoluta que deseja excluir esta sub revenda? Esta ação destruirá os dados vinculados.</p>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-outline-light px-4" data-bs-dismiss="modal">Cancelar</button>
                <a class="btn btn-danger px-4 shadow" id="deletar_modal"><i class="fas fa-trash me-2"></i>Sim, Deletar</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Select All Checkboxes
    const selectAllBtn = document.getElementById("selecionarTodos");
    if(selectAllBtn) {
        selectAllBtn.addEventListener("change", function() {
            var checkboxes = document.querySelectorAll(".delete-checkbox");
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = selectAllBtn.checked;
            });
        });
    }

    // Delete Selected
    const deleteSelectedBtn = document.getElementById("excluirSelecionados");
    if (deleteSelectedBtn) {
        deleteSelectedBtn.addEventListener("click", function() {
            var selectedIds = [];
            var checkboxes = document.querySelectorAll(".delete-checkbox:checked");
            checkboxes.forEach(function(checkbox) {
                selectedIds.push(checkbox.value);
            });
            
            if (selectedIds.length > 0) {
                var confirmation = confirm("Tem certeza de que deseja excluir " + selectedIds.length + " sub revenda(s) selecionada(s)?");
                if (confirmation) {
                    window.location.href = 'sub_revenda.php?delete=' + selectedIds.join(',');
                }
            } else {
                alert("Por favor, selecione pelo menos um item para excluir.");
            }
        });
    }

    // Set Delete Modal ID
    window.SetModalFun = function(id) {
        document.getElementById('deletar_modal').href = 'sub_revenda.php?delete=' + id;
    }
});
</script>

<?php require 'includes/egz.php'; ?>
<?php include 'includes/footer.php'; ?>
