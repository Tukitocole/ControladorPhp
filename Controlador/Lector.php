    <?php

class editar {
public $ruta = "integrantes7moGrupoB.txt";
private $archivo;
private $contenido;
public $tamaño;

public function __construct ($ruta){
    $this-> ruta = $ruta;
    if (!is_file($this->ruta) || !is_readable($this->ruta) || !is_writable($this->ruta))
    throw new Exception("El archivo no existe o no tiene permisos de lectura: " . $this->ruta);
    $this->tamaño = filesize($this->ruta);
}

// funcion para no repetir codigo (fopen en cada metodo) y abrir el archivo
private function abrir($abrirlista) {
    $this->archivo = fopen($this->ruta, $abrirlista);
        if (!$this->archivo) {
            throw new Exception("No se pudo abrir el archivo: " . $this->ruta);
    }
}

// funcion para no repetir codigo (fclose en cada metodo) y cerrar el archivo
private function cerrar() {
        if ($this->archivo) {
            fclose($this->archivo);
        }
}

// funcion para poder escribir dentro del archivo
public function escribir($NuevoAlumno, $posicion = null, $binariobinario = false) {  // declaro posicion null para que si no se le llega a pasar algo de null por defecto 
        $tipo = $binariobinario ? 'r+b' : 'r+'; // si el archivo es binario da true y usamos r+b sino r+
        $this->abrir($tipo);
        $posicion = $posicion ?? $this->tamaño;
        fseek($this->archivo, $posicion);
            if($this->archivo) {
                fwrite($this->archivo, "\n".$NuevoAlumno);
                    echo "<br>Alumno agregado al grupo b (el grupo de los buenos no los burros)<br>";
            } else {
                    echo "<br>No se pudo agregar a el alumno<br>";
            }
        $this->tamaño = filesize($this->ruta);
    $this->cerrar();
}

//funcion para reemplazar alumnos en el archivo de texto como ejemplo
public function reemplazar($viejoIntegrante, $nuevoIntegrante) {
        $this->abrir('r+');
        $contenido = file_get_contents($this->ruta);
        $nuevoContenido = str_replace($viejoIntegrante, $nuevoIntegrante, $contenido);
                if ($nuevoContenido !== $contenido) {
                file_put_contents($this->ruta, $nuevoContenido);
                echo "<br>Alumno actualizado correctamente<br>";
            } else {
                echo "<br>No se pudo actualizar el alumno<br>";
            }
            $this->tamaño = filesize($this->ruta);
            $this->cerrar();
}

// funcion para leer que tipo de archivo estamos leyendo ya sea binario o de texto
public function leer($posicion=0, $binario = false) {
        $tipo = $binario ? 'rb' : 'r';
        $this->abrir($tipo);
        fseek($this->archivo, $posicion);
        $contenido = fread($this->archivo, $this->tamaño);
        $this->cerrar();
        return $contenido;
}

// funcion para poder mostrar el contenido del archivo 
public function mostrar() {
    $contenido = $this->leer();
    $integrantes = explode("\n", $contenido);  // separar por salto de línea
    foreach ($integrantes as $indice => $nombre) {
        if (trim($nombre) !== '') {  // uso trim para evitar líneas vacías
            echo ($indice + 1) . "- " . $nombre . "<br>";
            }
        }
    }
}

$agregar = new editar("integrantes7moGrupoB.txt");
$contenido = $agregar->leer();
$integrantes = explode("\n", $contenido);
echo "<br>ANTES:<br>";
$agregar-> mostrar();
$agregar->reemplazar("Pepito Prueba", "Felipe Ruiz");
$agregar->escribir("Santiago Guerrero");
echo "<br>DESPUES:<br>";
$agregar-> mostrar();
$agregar->leer();        // para leer texto normal
$agregar->leer(0, true); // para leer binario 