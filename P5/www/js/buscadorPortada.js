const input = document.getElementById('buscador_input');
const desplegable = document.getElementById('desplegable');

input.addEventListener('input', function () {
    const q = this.value.trim();
    if (q.length < 2) {
        desplegable.innerHTML = '';
        desplegable.style.display = 'none';
        return;
    }

    fetch('buscadorPortada.php?q=' + encodeURIComponent(q))
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                desplegable.innerHTML = '<p class="sin_resultados">Sin resultados</p>';
            } else {
                desplegable.innerHTML = data.map(n =>
                    `<a href="noticia.php?id=${n.id}">${n.titulo}</a>`
                ).join('');
            }
            desplegable.style.display = 'block';
        });
});

document.addEventListener('click', function (e) {
    if (!e.target.closest('.buscador_portada')) {
        desplegable.innerHTML = '';
        desplegable.style.display = 'none';
    }
});
