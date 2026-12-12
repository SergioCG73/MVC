const colores = {
     OPERATIVO: '#808080',
    AVERIDADO: '#ef4444',
    VACIO:     '#9ca3af',
    OCUPADO:   '#f59e0b',
}

async function cargarMezcladores() {
    const contenedor = document.getElementById("equipos");
    const respuesta = await fetch("/api/mezcladores");       //web.php -> Route::get("/api/mezcladores", [HomeController::class, "mezcladores"]);
    const equipos = await respuesta.json();

    const svgBase = await(await fetch("/resources/img/mezclador.svg")).text();

    equipos.forEach((equipo) => {
        const color = colores[equipo.Estado] ?? '#9ca3af';
        const svg = svgBase.replace('__LED__', color);
        const tarjeta = document.createElement('a');
        tarjeta.className = 'tarjeta';
        tarjeta.innerHTML = svg + `<p>${equipo.NombreEquipo}</p>`;
        tarjeta.href = '/pacs/' + equipo.Equipo_id;
        contenedor.appendChild(tarjeta);
    });
}

cargarMezcladores();