<?php
interface IOutputStrategy {
    public function mostrar($mensaje);
}

class Consola implements IOutputStrategy {
    public function mostrar($mensaje) {
        return "Consola: " . $mensaje;
    }
}

class JSONOutput implements IOutputStrategy {
    public function mostrar($mensaje) {
        return json_encode(["mensaje" => $mensaje]);
    }
}

class TXTOutput implements IOutputStrategy {
    public function mostrar($mensaje) {
        $archivo = "mensaje.txt";
        file_put_contents($archivo, $mensaje);
        return "Archivo TXT generado: $archivo";
    }
}

class Mensaje {
    private $strategy;

    public function __construct(IOutputStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function setStrategy(IOutputStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function mostrar($mensaje) {
        return $this->strategy->mostrar($mensaje);
    }
}

$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mensaje = $_POST['mensaje'] ?? '';
    $tipo = $_POST['tipo'] ?? '';

    switch ($tipo) {
        case 'consola':
            $strategy = new Consola();
            break;
        case 'json':
            $strategy = new JSONOutput();
            break;
        case 'txt':
            $strategy = new TXTOutput();
            break;
        default:
            $strategy = new Consola();
    }

    $mensajeObj = new Mensaje($strategy);
    $resultado = $mensajeObj->mostrar($mensaje);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4 - Strategy</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 30px; }
        .container { max-width: 500px; margin: auto; background: #fff; padding: 20px 30px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0,0,0,0.2); }
        h1 { text-align: center; color: #333; }
        input, select, button { width: 100%; padding: 10px; margin-top: 10px; border-radius: 5px; border: 1px solid #ccc; font-size: 16px; }
        button { background-color: #2196F3; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #1976D2; }
        .resultado { margin-top: 20px; padding: 15px; background-color: #e7f3fe; border-left: 5px solid #2196F3; border-radius: 5px; word-wrap: break-word; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Mostrar Mensaje</h1>
        <form method="POST">
            <label for="mensaje">Mensaje:</label>
            <input type="text" name="mensaje" id="mensaje" required>

            <label for="tipo">Tipo de salida:</label>
            <select name="tipo" id="tipo">
                <option value="consola">Consola</option>
                <option value="json">JSON</option>
                <option value="txt">Archivo TXT</option>
            </select>

            <button type="submit">Mostrar Mensaje</button>
        </form>

        <?php if ($resultado): ?>
            <div class="resultado"><?php echo $resultado; ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
