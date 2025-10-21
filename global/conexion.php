<?php
class Conexion {
    private $user = "root";
    private $pass = "";
    private $pdo;

    public function conectar() {
        try {
            $this->pdo = new PDO('mysql:host=localhost;dbname=papeleria_web', $this->user, $this->pass);
            //echo "<script>alert('Conexion correcta ')</script>";
        } catch (PDOException $error) {
            //echo '<script type="text/javascript">alert("No se pudo conectar'. $error->getMessage() . '")</script>';
        }
    }

    public function obtenerConexion() {
        return $this->pdo;
    }
}

$nuevaConexion = new Conexion();
$nuevaConexion->conectar();
$pdo = $nuevaConexion->obtenerConexion();
?>