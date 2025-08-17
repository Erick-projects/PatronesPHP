<?php
interface IPersonaje {
    public function descripcion();
    public function poder();
}

class Guerrero implements IPersonaje {
    public function descripcion() {
        return "Guerrero";
    }
    public function poder() {
        return 10;
    }
}

class Mago implements IPersonaje {
    public function descripcion() {
        return "Mago";
    }
    public function poder() {
        return 8;
    }
}

abstract class ArmaDecorator implements IPersonaje {
    protected $personaje;
    public function __construct(IPersonaje $personaje) {
        $this->personaje = $personaje;
    }
    abstract public function descripcion();
    abstract public function poder();
}

class Espada extends ArmaDecorator {
    public function descripcion() {
        return $this->personaje->descripcion() . " con Espada";
    }
    public function poder() {
        return $this->personaje->poder() + 5;
    }
}

class VaritaMagica extends ArmaDecorator {
    public function descripcion() {
        return $this->personaje->descripcion() . " con Varita Mágica";
    }
    public function poder() {
        return $this->personaje->poder() + 7;
    }
}

$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipoPersonaje = $_POST['personaje'] ?? '';
    $arma = $_POST['arma'] ?? '';

    switch ($tipoPersonaje) {
        case 'guerrero':
            $personaje = new Guerrero();
            break;
        case 'mago':
            $personaje = new Mago();
            break;
        default:
            $resultado = "Personaje no válido";
    }

    if (!isset($resultado)) {
        switch ($arma) {
            case 'espada':
                $personaje = new Espada($personaje);
                break;
            case 'varita':
                $personaje = new VaritaMagica($personaje);
                break;
        }
        $resultado = "Personaje: " . $personaje->descripcion() . " | Poder total: " . $personaje->poder();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3 - Decorator</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 30px; }
        .container { max-width: 500px; margin: auto; background: #fff; padding: 20px 30px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0,0,0,0.2); }
        h1 { text-align: center; color: #333; }
        select, button { width: 100%; padding: 10px; margin-top: 10px; border-radius: 5px; border: 1px solid #ccc; font-size: 16px; }
        button { background-color: #9C27B0; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #7B1FA2; }
        .resultado { margin-top: 20px; padding: 15px; background-color: #e7f3fe; border-left: 5px solid #2196F3; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Agregar Armas a Personajes</h1>
        <form method="POST">
            <label for="personaje">Selecciona un personaje:</label>
            <select name="personaje" id="personaje">
                <option value="guerrero">Guerrero</option>
                <option value="mago">Mago</option>
            </select>

            <label for="arma">Selecciona un arma:</label>
            <select name="arma" id="arma">
                <option value="espada">Espada</option>
                <option value="varita">Varita Mágica</option>
            </select>

            <button type="submit">Añadir Arma</button>
        </form>

        <?php if ($resultado): ?>
            <div class="resultado"><?php echo $resultado; ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
