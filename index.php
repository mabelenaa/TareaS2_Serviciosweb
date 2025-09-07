<?php
// Funciones
function saludar($nombre){
    return "Hola $nombre, bienvenido a PHP!";
}

function calcularIMC($peso, $altura){
    return $peso / ($altura * $altura);
}

// Variables iniciales
$saludo = "";
$imc = "";
$edad = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $edad = $_POST["edad"];
    $peso = $_POST["peso"];
    $altura = $_POST["altura"];

    $saludo = saludar($nombre);
    $imc = calcularIMC($peso, $altura);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario PHP</title>
</head>
<body>
    <h1>Formulario de IMC</h1>
    <form action="" method="POST">
        <div>
            <label for="nombre">Ingrese su nombre</label>
            <input type="text" name="nombre" id="nombre" required placeholder="Ej: Carlos Herrera" />
        </div>
        <div>
            <label for="edad">Ingrese su edad</label>
            <input type="number" name="edad" id="edad" required placeholder="Ej: 20" />
        </div>
        <div>
            <label for="peso">Ingrese su peso (kg)</label>
            <input type="number" name="peso" id="peso" required placeholder="Ej: 70" />
        </div>
        <div>
            <label for="altura">Ingrese su altura (m)</label>
            <input type="number" step="0.01" name="altura" id="altura" required placeholder="Ej: 1.50" />
        </div>
        <button type="submit">Enviar</button>
    </form>

    <?php if (!empty($saludo)): ?>
        <h2><?php echo $saludo; ?></h2>
        <p>Edad: <?php echo $edad; ?> años</p>
        <p>Su índice de masa corporal es: <?php echo number_format($imc, 2); ?></p>
    <?php endif; ?>
</body>
</html>


