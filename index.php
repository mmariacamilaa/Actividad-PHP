<?php
session_start();

class DadoPoker {
    private static $figuras = ["As", "K", "Q", "J", "7", "8"];
    private $ultimaFigura;
    private static $tiradasTotales = 0;

    public function tira() {
        $indice = rand(0, count(self::$figuras) - 1);
        $this->ultimaFigura = self::$figuras[$indice];
        self::$tiradasTotales++;
    }

    public function nombreFigura() {
        return $this->ultimaFigura;
    }

    public static function getTiradasTotales() {
        return self::$tiradasTotales;
    }

    public static function resetTiradas() {
        self::$tiradasTotales = 0;
    }
}

if (isset($_POST['reiniciar'])) {
    DadoPoker::resetTiradas();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

$dados = [];
for ($i = 0; $i < 5; $i++) {
    $dados[$i] = new DadoPoker();
    $dados[$i]->tira();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dado Poker</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            text-align: center;
            padding: 40px;
        }
        h1 {
            color: #333;
        }
        .cubilete {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
        }
        .dado {
            background: #fff;
            border: 2px solid #ccc;
            border-radius: 10px;
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: bold;
            color: #444;
            box-shadow: 2px 2px 6px rgba(0,0,0,0.2);
        }
        .info {
            margin-top: 20px;
            font-size: 18px;
            color: #555;
        }
        button {
            background: #007BFF;
            color: white;
            border: none;
            padding: 12px 20px;
            margin: 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Cubilete de Dado Póker</h1>
    <div class="cubilete">
        <?php
        foreach ($dados as $dado) {
            echo "<div class='dado'>".$dado->nombreFigura()."</div>";
        }
        ?>
    </div>
    <div class="info">
        Tiradas totales: <?php echo DadoPoker::getTiradasTotales(); ?>
    </div>
    <form method="post">
        <button type="submit" name="tirar">Tirar cubilete</button>
        <button type="submit" name="reiniciar">Reiniciar</button>
    </form>
</body>
</html>
