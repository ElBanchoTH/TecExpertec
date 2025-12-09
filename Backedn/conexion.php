<?php 
class Conexion {
    private $servidor = "localhost";
    private $base = "tecexpert_db";
    private $usuario = "root";
    private $pass = "root2024";
    public $enlace = null;
    
    public function Conectar() {
        $this->enlace = mysqli_connect($this->servidor, $this->usuario, $this->pass, $this->base);

        if (!$this->enlace) {
            die('No se pudo conectar a la base de datos');
        }
    }





   public function insertarSolicitud($nombre, $correo, $telefono, $tipo_equipo, $descripcion) {
    // Verificar que la conexión exista
    if ($this->enlace == null) {
        $this->Conectar();
    }

    // Preparar la consulta usando $this->enlace
    $stmt = $this->enlace->prepare('INSERT INTO solicitudes (nombre_cliente, correo_cliente, telefono_cliente, tipo_equipo, descripcion_problema) VALUES (?, ?, ?, ?, ?)');
    
    if (!$stmt) {
        die("Error en prepare: " . $this->enlace->error);
    }

    // Vincular parámetros
    $stmt->bind_param('sssss', $nombre, $correo, $telefono, $tipo_equipo, $descripcion);

    // Ejecutar
    if (!$stmt->execute()) {
        die("Error al ejecutar: " . $stmt->error);
    }

    return true;
}


}
?>
