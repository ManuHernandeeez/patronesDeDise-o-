<?php

interface SalidaMensaje {
    public function mostrar(string $mensaje);
}

class SalidaConsola implements SalidaMensaje {
    public function mostrar(string $mensaje) {
        echo "Salida en Consola: " . $mensaje . "<br>";
    }
}

class SalidaJSON implements SalidaMensaje {
    public function mostrar(string $mensaje) {
        $data = ['mensaje' => $mensaje];
        echo json_encode($data) . "<br>";
    }
}

class SalidaTXT implements SalidaMensaje {
    public function mostrar(string $mensaje) {
        $nombreArchivo = 'mensaje.txt';
        file_put_contents($nombreArchivo, "Salida en Archivo TXT: " . $mensaje);
        echo "Mensaje guardado en '{$nombreArchivo}' <br>" ;
    }
}


class SistemaMensajeria {
    private SalidaMensaje $estrategia;

    public function __construct(SalidaMensaje $estrategia) {
        $this->estrategia = $estrategia;
    }

    public function setEstrategia(SalidaMensaje $nuevaEstrategia) {
        $this->estrategia = $nuevaEstrategia;
    }

    public function enviarMensaje(string $mensaje) {
        $this->estrategia->mostrar($mensaje);
    }
}


$mensaje = "Mensaje de pruebaa";

echo "Sistema para mostrar mensajes <br>";

//salida por consola
$sistema = new SistemaMensajeria(new SalidaConsola());
$sistema->enviarMensaje($mensaje);
echo PHP_EOL;

//salida JSON
$sistema->setEstrategia(new SalidaJSON());
$sistema->enviarMensaje($mensaje);
echo PHP_EOL;

//salida a TXT
$sistema->setEstrategia(new SalidaTXT());
$sistema->enviarMensaje($mensaje);
echo PHP_EOL;
?>
