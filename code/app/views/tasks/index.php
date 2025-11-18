<!-- Estatísticas de Tarefas -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card border-warning">
            <div class="card-body text-center">
                <h5 class="card-title text-warning">
                    <i class="bi bi-clock-history me-2"></i>Pendentes
                </h5>
                <h2 class="text-warning mb-0"><?php echo $totalPendentes; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-info">
            <div class="card-body text-center">
                <h5 class="card-title text-info">
                    <i class="bi bi-arrow-repeat me-2"></i>Em Andamento
                </h5>
                <h2 class="text-info mb-0"><?php echo $totalEmAndamento; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-success">
            <div class="card-body text-center">
                <h5 class="card-title text-success">
                    <i class="bi bi-check-circle me-2"></i>Concluídas
                </h5>
                <h2 class="text-success mb-0"><?php echo $totalConcluidas; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-primary">
            <div class="card-body text-center">
                <h5 class="card-title text-primary">
                    <i class="bi bi-people me-2"></i>Total de Alunos
                </h5>
                <h2 class="text-primary mb-0"><?php echo $totalAlunos; ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Seção de Alunos -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-people me-2"></i>Alunos Cadastrados
                </h5>
                <a href="<?php echo BASE_URL; ?>alunos" class="btn btn-sm btn-primary">
                    <i class="bi bi-eye me-1"></i>Ver Todos
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($alunos)): ?>
                    <p class="text-muted mb-0">Nenhum aluno cadastrado. <a href="<?php echo BASE_URL; ?>alunos/criar">Cadastrar primeiro aluno</a></p>
                <?php else: ?>
                    <div class="row">
                        <?php foreach (array_slice($alunos, 0, 6) as $aluno): ?>
                            <div class="col-md-4 col-lg-2 mb-2">
                                <div class="d-flex align-items-center p-2 border rounded">
                                    <i class="bi bi-person-circle text-primary me-2 fs-4"></i>
                                    <div>
                                        <strong class="d-block"><?php echo htmlspecialchars($aluno['nome']); ?></strong>
                                        <small class="text-muted">ID: <?php echo $aluno['id']; ?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($alunos) > 6): ?>
                        <div class="text-center mt-3">
                            <a href="<?php echo BASE_URL; ?>alunos" class="btn btn-sm btn-outline-primary">
                                Ver todos os <?php echo count($alunos); ?> alunos
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Lista de Tarefas</h2>
    <a href="<?php echo BASE_URL; ?>tarefas/criar" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nova Tarefa
    </a>
</div>

<?php if (empty($tarefas)): ?>
    <div class="alert alert-info text-center" role="alert">
        <i class="bi bi-info-circle me-2"></i>Nenhuma tarefa cadastrada. <a href="<?php echo BASE_URL; ?>tarefas/criar" class="alert-link">Criar primeira tarefa</a>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($tarefas as $tarefa): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($tarefa['titulo']); ?></h5>
                        <?php
                        $prioridadeClasses = [
                            'baixa' => 'bg-secondary',
                            'media' => 'bg-warning',
                            'alta' => 'bg-danger'
                        ];
                        $prioridadeClass = $prioridadeClasses[$tarefa['prioridade']] ?? 'bg-secondary';
                        ?>
                        <span class="badge <?php echo $prioridadeClass; ?>"><?php echo ucfirst($tarefa['prioridade']); ?></span>
                    </div>
                    <div class="card-body">
                        <p class="card-text"><?php echo htmlspecialchars($tarefa['descricao'] ?: 'Sem descrição'); ?></p>
                        <?php
                        $statusClasses = [
                            'pendente' => 'warning',
                            'em_andamento' => 'info',
                            'concluida' => 'success'
                        ];
                        $statusLabels = [
                            'pendente' => 'Pendente',
                            'em_andamento' => 'Em Andamento',
                            'concluida' => 'Concluída'
                        ];
                        $statusClass = $statusClasses[$tarefa['status']] ?? 'secondary';
                        $statusLabel = $statusLabels[$tarefa['status']] ?? $tarefa['status'];
                        ?>
                        <span class="badge bg-<?php echo $statusClass; ?> mb-2">
                            <?php echo $statusLabel; ?>
                        </span>
                        <?php if (!empty($tarefa['aluno_nome'])): ?>
                            <div class="mb-2">
                                <i class="bi bi-person me-1 text-primary"></i>
                                <strong>Aluno:</strong> <?php echo htmlspecialchars($tarefa['aluno_nome']); ?>
                            </div>
                        <?php else: ?>
                            <div class="mb-2 text-muted small">
                                <i class="bi bi-person-x me-1"></i>Sem aluno atribuído
                            </div>
                        <?php endif; ?>
                        <div class="text-muted small">
                            <i class="bi bi-calendar me-1"></i>
                            Criada em: <?php echo date('d/m/Y H:i', strtotime($tarefa['data_criacao'])); ?>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="btn-group w-100" role="group">
                            <a href="<?php echo BASE_URL; ?>tarefas/editar/<?php echo $tarefa['id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil me-1"></i>Editar
                            </a>
                            <form method="POST" action="<?php echo BASE_URL; ?>tarefas/deletar/<?php echo $tarefa['id']; ?>" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja deletar esta tarefa?');">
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

