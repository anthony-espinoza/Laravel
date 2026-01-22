<?php
/*$name = "Tony";
$age = "45";
$price = "5.50";
echo $name;
echo $age;
echo $price;

$stock = 10;
$cantidad = 5;
*/
/*if ($stock >= $cantidad) {
    echo "Hay suficiente stock.";
} else {
    echo "No hay suficiente stock.";
}*/
/*$diasemana = date("w");

echo "Hoy es dia: $diasemana\n";
switch ($diasemana) {
    case 1:
        echo "Domingo";
        break;
    case 2:
        echo "Lunes";
        break;
    case 3:
        echo "Martes";
        break;
    case 4:
        echo "Miércoles";
        break;
    case 5:
        echo "Jueves";
        break;
    case 6:
        echo "Viernes";
        break;
    case 7:
        echo "Sábado";
        break;
}*/

/*$personas = [
    [
        "nombre" => "Tony",
        "edad" => 45,
        "precio" => 5.50
    ],
    [
        "nombre" => "Maria",
        "edad" => 30,
        "precio" => 10.00
    ],
    [
        "nombre" => "Luis",
        "edad" => 28,
        "precio" => 15.75
    ],
    [
        "nombre" => "Ana",
        "edad" => 22,
        "precio" => 12.50
    ]
];

foreach ($personas as $persona) {
    echo "Nombre: " . $persona['nombre'] . ", Edad: " . $persona['edad'] . ", Precio" . $persona['precio'] . "<br>";
}*/


class Producto
{
    private $nombre;
    private $precio;

    public function __construct($nombre, $precio)
    {
        $this->nombre = $nombre;
        $this->precio = $precio;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getPrecio()
    {
        return $this->precio;
    }
}

$producto = new Producto("Laptop", 1550);

echo "Nombre: " . $producto->getNombre() . " Precio:" . $producto->getPrecio();


