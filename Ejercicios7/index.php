<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta</title>
</head>
<body>
    <form action="generar_encuesta.php" method="post">
        <table border="2" width="40%">
            <thead>
                <tr>
                    <th colspan="2">¿Cuántas personas vas a escuestar?</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Número de encuestados</td>
                    <td>
                        <input type="number" name="cantidad" id="cantidad" required>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="continuar" value="Continuar">
                    </td>
                </tr>
            </tbody>
        </table>
    </form>
</body>
</html>