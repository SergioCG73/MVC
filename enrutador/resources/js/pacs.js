document.addEventListener("DOMContentLoaded", () => {
    const kgHcl = document.getElementById("kg_hcl");
    const kgHidrato = document.getElementById("kg_hidrato");
    const kgInicioMezclador = document.getElementById("kg_inicio_mezclador");
    const btnIniciarFabricacion =document.getElementById("btnIniciarFabricacion");

    btnIniciarFabricacion.addEventListener("click", (e)=>{
        const kg_Inicio = kgInicioMezclador.value;
        const kg_Hcl =  kgHcl.value;
        const kg_Hidrato = kgHidrato.value;

        console.log(kg_Hcl, kg_Hidrato, kg_Inicio); debugger
    })    


});