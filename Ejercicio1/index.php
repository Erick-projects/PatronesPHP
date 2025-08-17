<?php
interface IPersonaje {
    public function atacar();
    public function velocidad();
}

class Esqueleto implements IPersonaje {
    public function atacar() {
        return "Esqueleto ataca con arco!";
    }

    public function velocidad() {
        return "Velocidad: rápida";
    }
}

class Zombi implements IPersonaje {
    public function atacar() {
        return "Zombi ataca con mordida!";
    }

    public function velocidad() {
        return "Velocidad: lenta";
    }
}

interface IPersonajeFactory {
    public static function crear($nivel): IPersonaje;
}

class PersonajeFactory implements IPersonajeFactory {
    public static function crear($nivel): IPersonaje {
        if ($nivel === "facil") {
            return new Esqueleto();
        } elseif ($nivel === "dificil") {
            return new Zombi();
        } else {
            throw new Exception("Nivel desconocido");
        }
    }
}

$personaje = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nivel = $_POST['nivel'] ?? '';
    try {
        $personaje = PersonajeFactory::crear($nivel);
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1 - Factory</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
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
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .resultado {
            margin-top: 20px;
            padding: 15px;
            background-color: #e7f3fe;
            border-left: 5px solid #2196F3;
            border-radius: 5px;
        }
        .error {
            color: red;
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Crear Personaje</h1>
        <form method="POST">
            <label for="nivel">Selecciona el nivel:</label>
            <select name="nivel" id="nivel">
                <option value="facil">Fácil</option>
                <option value="dificil">Difícil</option>
            </select>
            <button type="submit">Crear Personaje</button>
        </form>

        <?php if ($personaje): ?>
            <div class="resultado">
                <p><strong>Tipo de Personaje:</strong> <?php echo ucfirst($_POST['nivel']) === "Facil" ? "Esqueleto" : "Zombi"; ?></p>
                <p><strong>Ataque:</strong> <?php echo $personaje->atacar(); ?></p>
                <p><strong>Velocidad:</strong> <?php echo $personaje->velocidad(); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
