const inputTitulo = document.getElementById('q_titulo');
const inputDescripcion = document.getElementById('q_descripcion');
const tbody = document.getElementById('tabla_noticias_body');

function buscar() {
    const params = new URLSearchParams({
        q_titulo: inputTitulo.value.trim(),
        q_descripcion: inputDescripcion.value.trim()
    });

    fetch('buscadorAdmin.php?' + params)
        .then(res => res.json())
        .then(data => renderTabla(data));
}

function formatFecha(str) {
    const [y, m, d] = str.split('-');
    return `${d}/${m}/${y}`;
}

function renderTabla(noticias) {
    if (noticias.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center">No se encontraron noticias.</td></tr>';
        return;
    }

    tbody.innerHTML = noticias.map(n => `
        <tr>
            <td><a href="noticia.php?id=${n.id}" style="color:#2d6a3f;">${n.titulo}</a></td>
            <td>${formatFecha(n.fecha)}</td>
            <td>${n.tipo ?? ''}</td>
            <td>${n.nombre_lugar ?? ''}</td>
            <td style="text-align:center">
                <input type="checkbox" class="check_publicado" data-id="${n.id}" ${Number(n.publicado) ? 'checked' : ''}>
            </td>
            <td class="acciones">
                <a href="editar_noticia.php?id=${n.id}" class="btn_accion btn_editar">Editar</a>
                <form method="POST" action="delete_noticia.php" onsubmit="return confirm('¿Borrar esta noticia y todos sus datos?');">
                    <input type="hidden" name="id" value="${n.id}">
                    <button type="submit" class="btn_accion btn_eliminar_small">Borrar</button>
                </form>
            </td>
        </tr>
    `).join('');

    attachCheckboxListeners();
}

function attachCheckboxListeners() {
    document.querySelectorAll('.check_publicado').forEach(cb => {
        cb.addEventListener('change', function () {
            const formData = new FormData();
            formData.append('id', this.dataset.id);

            fetch('cambiarPublicado.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => { this.checked = Boolean(Number(data.publicado)); });
        });
    });
}

inputTitulo.addEventListener('input', buscar);
inputDescripcion.addEventListener('input', buscar);

attachCheckboxListeners();
