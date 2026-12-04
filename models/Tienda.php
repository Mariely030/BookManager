
<?php
require_once __DIR__ . '/../config/database.php';

class Tienda
{
    private $conn;
    private $tabla = "tiendas";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conectar();
    }

    public function listar()
    {
        $sql = "SELECT * FROM " . $this->tabla . " ORDER BY id_tienda";
        $consulta = $this->conn->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id)
    {
        $sql = "SELECT * FROM " . $this->tabla . " WHERE id_tienda = :id";
        $consulta = $this->conn->prepare($sql);
        $consulta->bindParam(':id', $id);
        $consulta->execute();

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($datos)
    {
        $sql = "INSERT INTO tiendas
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                (:id, :nombre, :direccion, :ciudad, :estado, :pais, :postal, :terminos)";

        $consulta = $this->conn->prepare($sql);
        return $consulta->execute([
            ':id' => $datos['id_tienda'],
            ':nombre' => $datos['nombre_tienda'],
            ':direccion' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos']
        ]);
    }

    public function actualizar($datos)
    {
        $sql = "UPDATE tiendas SET
                nombre_tienda = :nombre,
                direcc_tienda = :direccion,
                ciudad = :ciudad,
                estado = :estado,
                pais = :pais,
                cod_postal = :postal,
                terminos = :terminos
                WHERE id_tienda = :id";

        $consulta = $this->conn->prepare($sql);
        return $consulta->execute([
            ':id' => $datos['id_tienda'],
            ':nombre' => $datos['nombre_tienda'],
            ':direccion' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos']
        ]);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM tiendas WHERE id_tienda = :id";
        $consulta = $this->conn->prepare($sql);
        return $consulta->execute([':id' => $id]);
    }
}
