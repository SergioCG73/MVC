<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/resources/css/formularios.css">
    <script src="/resources/js/pacs.js" defer></script>
    <title>PACS</title>
</head>

<body>
    <h1>Formulario PACS</h1>
     <form id="formulario" data-id="<?= htmlspecialchars($id) ?>">
        <div id="pesos_mezclador" class="mezclador">
            <fieldset>
                <legend>Mezclador</legend>

                <div class="campo-formulario">
                    <label for="kg_inicio_mezclador" class="input-label">
                        Peso inicial mezclador (Kg):
                    </label>
                    <input
                        type="number"
                        id="kg_inicio_mezclador"
                        name="kg_inicio_mezclador"
                        min="0"
                        step="1"
                        required>
                </div>

                <div class="campo-formulario">
                    <label for="kg_hcl" class="input-label">
                        Cantidad HCL (Kg):
                    </label>
                    <input
                        type="number"
                        id="kg_hcl"
                        name="kg_hcl"
                        min="0"
                        step="1"
                        required>
                </div>

                <div class="campo-formulario">
                    <label for="kg_hidrato" class="input-label">
                        Cantidad hidrato (Kg):
                    </label>
                    <input
                        type="number"
                        id="kg_hidrato"
                        name="kg_hidrato"
                        min="0"
                        step="1"
                        required>
                </div>

            </fieldset>
        </div>

    </form>
    <div id="botonera">
        <button type="button" id="btnRegresar" class="boton-regresar">
            Home
        </button>

        <button type="submit" id="btnIniciarFabricacion" class="boton-guardar">
            Iniciar Fabricacion
        </button>        
    </div>
</body>

</html>