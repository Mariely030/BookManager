<?php
require_once __DIR__ . '/../config/database.php';

class Titulo
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conectar();
    }

    public function listar()
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                INNER JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.id_titulo";

        $consulta = $this->conn->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id)
    {
        $sql = "SELECT * FROM titulos WHERE id_titulo = :id";
        $consulta = $this->conn->prepare($sql);
        $consulta->execute([':id' => $id]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function publicadores()
    {
        $sql = "SELECT * FROM publicadores ORDER BY nombre_pub";
        $consulta = $this->conn->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($datos)
    {
        $sql = "INSERT INTO titulos
                (id_titulo, titulo, tipo, id_pub, precio, avance,
                 total_ventas, notas, fecha_pub, contrato)
                VALUES
                (:id, :titulo, :tipo, :id_pub, :precio, :avance,
                 :ventas, :notas, :fecha, :contrato)";

        $consulta = $this->conn->prepare($sql);

        return $consulta->execute([
            ':id' => $datos['id_titulo'],
            ':titulo' => $datos['titulo'],
            ':tipo' => $datos['tipo'],
            ':id_pub' => $datos['id_pub'],
            ':precio' => $datos['precio'] !== '' ? $datos['precio'] : null,
            ':avance' => $datos['avance'] !== '' ? $datos['avance'] : null,
            ':ventas' => $datos['total_ventas'] !== '' ? $datos['total_ventas'] : null,
            ':notas' => $datos['notas'],
            ':fecha' => $datos['fecha_pub'],
            ':contrato' => $datos['contrato']
        ]);
    }

    public function actualizar($datos)
    {
        $sql = "UPDATE titulos SET
                titulo = :titulo,
                tipo = :tipo,
                id_pub = :id_pub,
                precio = :precio,
                avance = :avance,
                total_ventas = :ventas,
                notas = :notas,
                fecha_pub = :fecha,
                contrato = :contrato
                WHERE id_titulo = :id";

        $consulta = $this->conn->prepare($sql);

        return $consulta->execute([
            ':id' => $datos['id_titulo'],
            ':titulo' => $datos['titulo'],
            ':tipo' => $datos['tipo'],
            ':id_pub' => $datos['id_pub'],
            ':precio' => $datos['precio'] !== '' ? $datos['precio'] : null,
            ':avance' => $datos['avance'] !== '' ? $datos['avance'] : null,
            ':ventas' => $datos['total_ventas'] !== '' ? $datos['total_ventas'] : null,
            ':notas' => $datos['notas'],
            ':fecha' => $datos['fecha_pub'],
            ':contrato' => $datos['contrato']
        ]);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM titulos WHERE id_titulo = :id";
        $consulta = $this->conn->prepare($sql);

        return $consulta->execute([':id' => $id]);
    }
}
