<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplicación</title>
</head>
<body>
    <form action="resultado.php" method="GET">
        <table border="2" width="40%">
            <thead>
                <tr>
                    <th colspan="2">Multiplicación</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Digita un numero</td>
                    <td>
                        <input type="number" name="limite" id="limite" required>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="enviar" value="Enviar">
                    </td>
                </tr>
            </tbody>
        </table>
    </form>
</body>
</html>