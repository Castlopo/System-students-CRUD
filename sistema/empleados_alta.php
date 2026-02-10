<html>
<head>
    <title>Formularios</title>
    <script>
        function validar(){
            
            var nombre = document.Forma01.nombre.value;
            var apellidos = document.Forma01.apellidos.value;
            var correo = document.Forma01.correo.value;
            var pass = document.Forma01.pass.value;
            var rol = document.Forma01.rol.value;
            

            if (nombre.trim() === "" || apellidos.trim() === "" || correo.trim() === "" || pass.trim() === "" || rol === "0") {
                alert("Faltan campos por llenar");
            } else {
                document.Forma01.submit();
            }
        }
    </script>
</head>
<body>

    Nuevo empleado<br>
    <a href="empleados_lista.php">Regresar</a><br><br>
    <form name="Forma01" method="post" action="empleados_salva.php">
        <input type="text" name="nombre" id="nombre" placeholder="Escribe tu nombre"><br>
        <input type="text" name="apellidos" id="apellidos" placeholder="Escribe tus apellidos"><br>
        <input type="text" name="correo" id="correo" value="@udg.mx"/><br>
        <input type="password" name="pass" id="pass" placeholder="Escribe tu pass"> <br> 
        <select name="rol" id="rol">
            <option value="0">Selecciona</option>
            <option value="1">Gerente</option>
            <option value="2">Ejecutivo</option>
        </select><br>
        <input onclick="validar(); return false;" type="submit" value="Enviar"> 
    </form>
</body>
</html>

