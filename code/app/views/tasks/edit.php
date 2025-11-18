<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0">
                    <i class="bi bi-pencil me-2"></i>Editar Tarefa
                </h3>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>tarefas/editar/<?php echo $tarefa['id']; ?>">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($tarefa['titulo']); ?>" required placeholder="Digite o título da tarefa">
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="5" placeholder="Digite a descrição da tarefa (opcional)"><?php echo htmlspecialchars($tarefa['descricao']); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="pendente" <?php echo $tarefa['status'] === 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                                <option value="em_andamento" <?php echo $tarefa['status'] === 'em_andamento' ? 'selected' : ''; ?>>Em Andamento</option>
                                <option value="concluida" <?php echo $tarefa['status'] === 'concluida' ? 'selected' : ''; ?>>Concluída</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="prioridade" class="form-label">Prioridade</label>
                            <select class="form-select" id="prioridade" name="prioridade">
                                <option value="baixa" <?php echo $tarefa['prioridade'] === 'baixa' ? 'selected' : ''; ?>>Baixa</option>
                                <option value="media" <?php echo $tarefa['prioridade'] === 'media' ? 'selected' : ''; ?>>Média</option>
                                <option value="alta" <?php echo $tarefa['prioridade'] === 'alta' ? 'selected' : ''; ?>>Alta</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="aluno_id" class="form-label">Atribuir ao Aluno</label>
                            <select class="form-select" id="aluno_id" name="aluno_id">
                                <option value="">Nenhum aluno</option>
                                <?php foreach ($alunos as $aluno): ?>
                                    <option value="<?php echo $aluno['id']; ?>" <?php echo (isset($tarefa['aluno_id']) && $tarefa['aluno_id'] == $aluno['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($aluno['nome']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?php echo BASE_URL; ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Atualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

