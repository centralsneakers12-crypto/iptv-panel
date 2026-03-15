<?php 
include ('includes/header.php');
$logdb = new SQLite3("a/.logs.db");
$res = $logdb->query("SELECT * FROM logs ORDER by id DESC");

if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $logdb->exec("DELETE FROM logs WHERE id = '$id'");
    echo '<script>window.location.replace("snoop.php");</script>';
    exit();
}

// Alterado para POST para evitar o erro HTTP 414 URI Too Long quando há muitos logs
if(isset($_POST['delete_selected'])) {
    $ids_to_delete = isset($_POST['delete_check']) ? $_POST['delete_check'] : [];
    foreach ($ids_to_delete as $id) {
        // Assegurar que $id seja sanitizado ou escapado se não for número, mas id costuma ser numérico
        $logdb->exec("DELETE FROM logs WHERE id = '$id'");
    }
    // Redirecionamento após a exclusão usando JavaScript
    echo '<script>window.location.replace("snoop.php");</script>';
    exit();
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0 text-white fw-bold"><i class="fas fa-eye me-2 text-primary"></i> Registros de Acesso (Logs)</h2>
</div>

<div class="glass-card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-list fa-fw me-2"></i> Histórico de Logs</h6>
    </div>
    
    <div class="card-body p-0">
        <form method="POST">
            <div class="p-3 border-bottom border-secondary" style="border-color: var(--border-glass) !important;">
                <button type="submit" class="btn btn-danger shadow-sm" name="delete_selected" onclick="return confirm('Tem certeza que deseja excluir os logs selecionados?');">
                    <i class="fas fa-trash me-2"></i>Excluir Selecionados
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-dark bg-opacity-25">
                        <tr>
                            <th width="5%" class="text-center">
                                <div class="form-check d-flex justify-content-center">
                                    <input class="form-check-input" type="checkbox" id="selecionarTodos">
                                </div>
                            </th>
                            <th width="10%">ID</th>
                            <th>Data</th>
                            <th>IP Address</th>
                            <th width="10%" class="text-center">Deletar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $hasLogs = false;
                        while ($row = $res->fetchArray()) {
                            $hasLogs = true;
                        ?>
                        <tr>
                            <td class="text-center">
                                <div class="form-check d-flex justify-content-center">
                                    <input class="form-check-input checkbox" type="checkbox" name="delete_check[]" value="<?php echo $row['id']; ?>">
                                </div>
                            </td>
                            <td><span class="badge bg-secondary"><?php echo $row['id']; ?></span></td>
                            <td><i class="far fa-calendar-alt me-2 text-muted"></i><?php echo htmlspecialchars($row['date']); ?></td>
                            <td class="font-monospace text-info"><?php echo htmlspecialchars($row['ipaddress']); ?></td>
                            <td class="text-center">
                                <a href="snoop.php?delete=<?php echo $row['id']; ?>" class="action-btn action-delete w-auto px-3 border-0" onclick="return confirm('Excluir este log?');" title="Deletar">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                        
                        <?php if(!$hasLogs): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted d-flex flex-column align-items-center">
                                    <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                    <h5>Nenhum registro encontrado</h5>
                                    <p class="mb-0">Não há logs de acesso para visualizar no momento.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>

</main> <!-- encerra do header -->
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectAllBtn = document.getElementById('selecionarTodos');
        if(selectAllBtn) {
            selectAllBtn.addEventListener('change', function() {
                var checkboxes = document.getElementsByClassName('checkbox');
                for (var i = 0; i < checkboxes.length; i++) {
                    checkboxes[i].checked = this.checked;
                }
            });
        }
        
        // Sidebar collapse chevron toggle animation
        const configCollapse = document.getElementById('collapseConfig');
        if(configCollapse) {
            configCollapse.addEventListener('show.bs.collapse', function () {
                document.querySelector('[data-bs-target="#collapseConfig"] .fa-chevron-down').style.transform = 'rotate(180deg)';
            });
            configCollapse.addEventListener('hide.bs.collapse', function () {
                document.querySelector('[data-bs-target="#collapseConfig"] .fa-chevron-down').style.transform = 'rotate(0deg)';
            });
        }
    });
</script>

</body>
</html>
