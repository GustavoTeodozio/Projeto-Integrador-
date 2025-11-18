<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Lista de Alunos</h2>
    <a href="<?php echo BASE_URL; ?>alunos/criar" class="btn btn-primary">
        <i class="bi bi-person-plus me-2"></i>Novo Aluno
    </a>
</div>

<?php if (empty($alunos)): ?>
    <div class="alert alert-info text-center" role="alert">
        <i class="bi bi-info-circle me-2"></i>Nenhum aluno cadastrado. <a href="<?php echo BASE_URL; ?>alunos/criar" class="alert-link">Cadastrar primeiro aluno</a>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($alunos as $aluno): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-person-circle me-2"></i><?php echo htmlspecialchars($aluno['nome']); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($aluno['email']): ?>
                            <p class="card-text">
                                <i class="bi bi-envelope me-2 text-muted"></i>
                                <a href="mailto:<?php echo htmlspecialchars($aluno['email']); ?>">
                                    <?php echo htmlspecialchars($aluno['email']); ?>
                                </a>
                            </p>
                        <?php endif; ?>
                        <?php if ($aluno['telefone']): ?>
                            <p class="card-text">
                                <i class="bi bi-telephone me-2 text-muted"></i>
                                <?php echo htmlspecialchars($aluno['telefone']); ?>
                            </p>
                        <?php endif; ?>
                        <div class="text-muted small">
                            <i class="bi bi-calendar me-1"></i>
                            Cadastrado em: <?php echo date('d/m/Y', strtotime($aluno['data_criacao'])); ?>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="btn-group w-100" role="group">
                            <a href="<?php echo BASE_URL; ?>alunos/editar/<?php echo $aluno['id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil me-1"></i>Editar
                            </a>
                            <form method="POST" action="<?php echo BASE_URL; ?>alunos/deletar/<?php echo $aluno['id']; ?>" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja deletar este aluno?');">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash me-1"></i>Deletar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>


