<?php
ini_set('display_errors', 0); // Hide errors to prevent breaking UI
error_reporting(E_ALL);
$results_per_page = 50;

$db1 = new SQLite3('a/.eggziedb.db');

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$searchQuery = '';
if (!empty($searchTerm)) {
    $searchQuery = "WHERE mac_address LIKE '%" . $db1->escapeString($searchTerm) . "%' OR title LIKE '%" . $db1->escapeString($searchTerm) . "%' OR username LIKE '%" . $db1->escapeString($searchTerm) . "%'";
}

$result = $db1->query("SELECT COUNT(id) AS total FROM ibo $searchQuery");
$rownew = $result->fetchArray();
$totaleview = isset($rownew['total']) ? $rownew['total'] : 0;

$res1 = $db1->query("SELECT * FROM ibo $searchQuery ORDER BY id ASC");

if (isset($_GET['delete'])) {
    $ids_to_delete = explode(',', $_GET['delete']);
    foreach ($ids_to_delete as $id) {
        if(is_numeric($id)) {
            $db1->exec('DELETE FROM ibo WHERE id=' . intval($id));
        }
    }
    header('Location: users.php');
    exit();
}

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0 text-white fw-bold"><i class="fas fa-users-cog me-2 text-primary"></i> Gerenciamento de Usuários</h2>
    <span class="badge bg-primary px-3 py-2 rounded-pill"><i class="fas fa-chart-line me-1"></i> Total: <?php echo $totaleview; ?></span>
</div>

<div class="glass-card mb-4">
    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <form method="get" class="d-flex flex-grow-1" style="max-width: 500px;">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Pesquise por MAC, Titulo, Username..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-search"></i> Pesquisar</button>
            </div>
        </form>
        
        <div class="d-flex gap-2">
            <a href="./users_create.php" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-1"></i> Novo Usuário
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
                        <th>Título</th>
                        <th>MAC Address</th>
                        <th>Username</th>
                        <th>Vendedor</th>
                        <th>Validade</th>
                        <th>DNS</th>
                        <th>Extra</th>
                        <th width="15%" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($totaleview > 0): ?>
                        <?php while ($row1 = $res1->fetchArray()) { ?>
                            <tr>
                                <?php
                                $users_id = $row1['id'];
                                $user_mac = htmlspecialchars($row1['mac_address']);
                                $user_username = htmlspecialchars($row1['username']);
                                $user_seller = htmlspecialchars($row1['seller']);
                                $user_expire_date = htmlspecialchars($row1['expire_date']);
                                $user_url = htmlspecialchars($row1['url']);
                                $user_title = htmlspecialchars($row1['title']);
                                $user_extra = htmlspecialchars($row1['extra']);
                                ?>
                                <td class="text-center">
                                    <div class="form-check d-flex justify-content-center">
                                        <input class="form-check-input delete-checkbox" type="checkbox" name="delete_check[]" value="<?php echo $users_id; ?>">
                                    </div>
                                </td>
                                <td class="fw-semibold text-white"><?php echo $user_title; ?></td>
                                <td><span class="badge bg-dark border border-secondary font-monospace"><?php echo $user_mac; ?></span></td>
                                <td><?php echo $user_username; ?></td>
                                <td>
                                    <?php if(!empty($user_seller)): ?>
                                        <span class="badge bg-info text-dark"><i class="fas fa-user-tag me-1"></i><?php echo $user_seller; ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">N/D</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $is_expired = false;
                                    // Basic check, you can improve date validation
                                    if(strtotime(str_replace('/','-',$user_expire_date)) < time() && !empty($user_expire_date)) {
                                        $is_expired = true;
                                    }
                                    ?>
                                    <span class="badge <?php echo $is_expired ? 'bg-danger' : 'bg-success bg-opacity-75'; ?>">
                                        <i class="fas <?php echo $is_expired ? 'fa-times-circle' : 'fa-calendar-check'; ?> me-1"></i> <?php echo $user_expire_date; ?>
                                    </span>
                                </td>
                                <td><small class="text-truncate d-inline-block" style="max-width: 150px;" title="<?php echo $user_url; ?>"><?php echo $user_url; ?></small></td>
                                <td><?php echo $user_extra; ?></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="./users_update.php?update=<?php echo $users_id; ?>" class="action-btn action-edit" title="Editar">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button type="button" class="action-btn action-delete border-0" onclick="SetModalFun('<?php echo $users_id;?>');" data-bs-toggle="modal" data-bs-target="#confirm-delete" title="Deletar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="text-muted d-flex flex-column align-items-center">
                                    <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                    <h5>Nenhum usuário encontrado</h5>
                                    <p class="mb-0">Cadastre um novo usuário para aparecer aqui.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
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
                <p class="mb-0">Você tem certeza absoluta que deseja excluir este usuário? Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-outline-light px-4" data-bs-dismiss="modal">Cancelar</button>
                <a class="btn btn-danger px-4 shadow" id="deletar_modal"><i class="fas fa-trash me-2"></i>Sim, Deletar</a>
            </div>
        </div>
    </div>
</div>

</main> <!-- End Container Fluid from header.php -->
</div> <!-- End Content Wrapper from header.php -->

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // Mobile Sidebar Toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        if(sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                document.body.classList.toggle('sidebar-open');
            });
        }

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
                    var confirmation = confirm("Tem certeza de que deseja excluir " + selectedIds.length + " item(s) selecionado(s)?");
                    if (confirmation) {
                        window.location.href = 'users.php?delete=' + selectedIds.join(',');
                    }
                } else {
                    alert("Por favor, selecione pelo menos um item para excluir.");
                }
            });
        }

        // Set Delete Modal ID
        window.SetModalFun = function(id) {
            document.getElementById('deletar_modal').href = 'users.php?delete=' + id;
        }
    });
</script>

</body>
</html>
