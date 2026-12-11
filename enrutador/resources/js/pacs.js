document.addEventListener("DOMContentLoaded", () => {
    const kgHcl = document.getElementById("kg_hcl");
    const kgHidrato = document.getElementById("kg_hidrato");
    const kgInicioMezclador = document.getElementById("kg_inicio_mezclador");
    const btnIniciarFabricacion = document.getElementById("btnIniciarFabricacion");
    const formulario = document.getElementById("formulario");
    const idMezclador = formulario.dataset.id;

    btnIniciarFabricacion.addEventListener("click", async (e) => {        
        e.preventDefault();

        const kg_Inicio = Number(kgInicioMezclador.value);
        const kg_Hcl = Number(kgHcl.value);
        const kg_Hidrato = Number(kgHidrato.value);

        const vacio = [kgInicioMezclador, kgHcl, kgHidrato].some((i) => i.value.trim() === "");
        if (vacio ||
            !Number.isInteger(kg_Inicio) || kg_Inicio < 0 ||
            !Number.isInteger(kg_Hcl) || kg_Hcl < 0 ||
            !Number.isInteger(kg_Hidrato) || kg_Hidrato < 0) {
            alert("Introduce pesos enteros válidos (>= 0).");
            return;
        }

        const datos = new FormData();
        datos.append("kg_inicio_mezclador", kg_Inicio);
        datos.append("kg_hcl", kg_Hcl);
        datos.append("kg_hidrato", kg_Hidrato);

        try {
            const respuesta = await fetch("/pacs/" + idMezclador, {
                method: "POST",
                body: datos
            });
            const resultado = await respuesta.json();

            if (resultado.ok) {
                alert("Guardado correctamente");
                window.location.href = "/";
            } else {
                alert(resultado.error || "No se pudo guardar");
            } 
        } catch (error) {
                console.error(error);
                alert("Error de comunicación con el servidor");
            }
    })


});