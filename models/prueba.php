<!DOCTYPE html>
<html>
<head>
    <title>Prueba Estados</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h1>Prueba de Insertar Estado</h1>
    
    <button id="btnTestInsert">Probar Inserción</button>
    
    <div id="resultado" style="margin-top: 20px; padding: 10px; border: 1px solid #ccc;"></div>

    <script>
    $(document).ready(function() {
        $('#btnTestInsert').click(function() {
            // Datos de prueba (ajusta según necesites)
            const testData = {
                desc_estado: "Estado de prueba",
                peso_estado: 5,
                defecto_estado: 1
            };

            $.ajax({
                url: '../controller/estados.php?op=guardaryeditar',
                type: 'POST',
                data: testData,
                dataType: 'json',
                success: function(response) {
                    let output = '<h3>Resultado:</h3>';
                    
                    if(response) {
                        output += '<pre>' + JSON.stringify(response, null, 2) + '</pre>';
                    } else {
                        output += 'Respuesta vacía del servidor';
                    }
                    
                    $('#resultado').html(output);
                },
                error: function(xhr, status, error) {
                    let errorMsg = '<h3>Error:</h3>';
                    errorMsg += '<p>Status: ' + status + '</p>';
                    errorMsg += '<p>Error: ' + error + '</p>';
                    
                    if(xhr.responseText) {
                        errorMsg += '<h4>Respuesta del servidor:</h4>';
                        errorMsg += '<pre>' + xhr.responseText + '</pre>';
                    }
                    
                    $('#resultado').html(errorMsg);
                }
            });
        });
    });
    </script>
</body>
</html>