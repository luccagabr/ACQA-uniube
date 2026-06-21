<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Minhas Tarefas</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<div class="container">
    <div class="topbar">
        <h2>Minhas tarefas</h2>
        <a href="<?= BASE_URL ?>/dashboard">« Voltar ao dashboard</a>
    </div>

    <form id="tarefaForm">
        <input type="hidden" name="id" id="id">
        <label>Título<br>
            <input type="text" name="titulo" id="titulo" required style="width:100%;padding:8px;">
        </label><br><br>
        <label>Descrição<br>
            <textarea name="descricao" id="descricao" style="width:100%;padding:8px;"></textarea>
        </label><br><br>
        <label>Status
            <select name="status" id="status">
                <option value="pendente">Pendente</option>
                <option value="concluida">Concluída</option>
            </select>
        </label><br><br>
        <button type="submit">Salvar</button>
        <button type="button" onclick="resetForm()">Limpar</button>
    </form>

    <table id="tarefasTable">
        <thead>
            <tr><th>Título</th><th>Descrição</th><th>Status</th><th>Ações</th></tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<script>
    const BASE_URL = '<?= BASE_URL ?>';
    const form = document.getElementById('tarefaForm');
    const tableBody = document.querySelector('#tarefasTable tbody');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const isUpdate = formData.get('id');

        const url = isUpdate ? `${BASE_URL}/tarefas/atualizar` : `${BASE_URL}/tarefas`;

        await fetch(url, { method: 'POST', body: formData });

        resetForm();
        carregarTarefas();
    });

    function resetForm() {
        form.reset();
        document.getElementById('id').value = '';
    }

    async function carregarTarefas() {
        const res = await fetch(`${BASE_URL}/tarefas/listar`);
        const tarefas = await res.json();
        tableBody.innerHTML = '';

        tarefas.forEach(t => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${t.titulo}</td>
                <td>${t.descricao ?? ''}</td>
                <td>${t.status === 'pendente' ? 'Pendente' : 'Concluída'}</td>
                <td>
                    <button onclick='editarTarefa(${JSON.stringify(t)})'>Editar</button>
                    <button onclick='excluirTarefa(${t.id})'>Excluir</button>
                </td>
            `;
            tableBody.appendChild(tr);
        });
    }

    function editarTarefa(t) {
        document.getElementById('id').value = t.id;
        document.getElementById('titulo').value = t.titulo;
        document.getElementById('descricao').value = t.descricao ?? '';
        document.getElementById('status').value = t.status;
    }

    async function excluirTarefa(id) {
        const formData = new FormData();
        formData.append('id', id);
        await fetch(`${BASE_URL}/tarefas/excluir`, { method: 'POST', body: formData });
        carregarTarefas();
    }

    carregarTarefas();
</script>
</body>
</html>
