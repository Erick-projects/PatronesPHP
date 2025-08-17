<?php
interface IArchivo {
    public function abrir();
}

class Word7 implements IArchivo {
    public function abrir() {
        return "Abriendo Word versión 7...";
    }
}

class Excel7 implements IArchivo {
    public function abrir() {
        return "Abriendo Excel versión 7...";
    }
}

class PowerPoint7 implements IArchivo {
    public function abrir() {
        return "Abriendo PowerPoint versión 7...";
    }
}

interface IArchivoWindows10 {
    public function abrirWindows10();
}

class ArchivoAdapter implements IArchivoWindows10 {
    private $archivoViejo;

    public function __construct(IArchivo $archivoViejo) {
        $this->archivoViejo = $archivoViejo;
    }

    public function abrirWindows10() {
        return "Adaptando archivo antiguo -> " . $this->archivoViejo->abrir();
    }
}

$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['archivo'] ?? '';
    
    try {
        switch ($tipo) {
            case 'word':
                $archivo = new Word7();
                break;
            case 'excel':
                $archivo = new Excel7();
                break;
            case 'ppt':
                $archivo = new PowerPoint7();
                break;
            default:
                throw new Exception("Archivo no soportado");
        }
        
        $adapter = new ArchivoAdapter($archivo);
        $resultado = $adapter->abrirWindows10();
        
    } catch (Exception $e) {
        $resultado = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2 - Adapter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            padding: 30px;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        select, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            background-color: #FF9800;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #e68a00;
        }
        .resultado {
            margin-top: 20px;
            padding: 15px;
            background-color: #e7f3fe;
            border-left: 5px solid #2196F3;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Adaptar Archivos Antiguos</h1>
        <form method="POST">
            <label for="archivo">Selecciona un archivo de Windows 7:</label>
            <select name="archivo" id="archivo">
                <option value="word">Word 7</option>
                <option value="excel">Excel 7</option>
                <option value="ppt">PowerPoint 7</option>
            </select>
            <button type="submit">Abrir en Windows 10</button>
        </form>

        <?php if ($resultado): ?>
            <div class="resultado">
                <?php echo $resultado; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
