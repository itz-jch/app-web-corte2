<?php
namespace Infrastructure\Repositories;

use Domain\Entities\Persona;
use Domain\Repositories\PersonaRepositoryInterface;
use Infrastructure\Database\MySQLConnection;
use PDO;

class MySQLPersonaRepository implements PersonaRepositoryInterface {
    private PDO $db;

    public function __construct() {
        $this->db = MySQLConnection::getInstance();
    }

    public function crear(Persona $persona): string {
        $sql = "INSERT INTO PERSONA (id_persona, nombres, apellidos, id_tipo_doc_identidad, num_doc_identidad, 
                numero_celular, fecha_registro, correo_electronico, password, token, confirmed, 
                ultimo_acceso, intentos_fallidos, bloqueado_hasta) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $persona->getIdPersona(),
            $persona->getNombres(),
            $persona->getApellidos(),
            $persona->getIdTipoDocIdentidad(),
            $persona->getNumDocIdentidad(),
            $persona->getNumeroCelular(),
            $persona->getFechaRegistro(),
            $persona->getCorreoElectronico(),
            $persona->getPassword(),
            $persona->getToken(),
            $persona->isConfirmed() ? 1 : 0,
            $persona->getUltimoAcceso(),
            $persona->getIntentosFallidos(),
            $persona->getBloqueadoHasta()
        ]);
        return $persona->getIdPersona();
    }

    public function actualizar(Persona $persona): bool {
        $sql = "UPDATE PERSONA SET nombres = ?, apellidos = ?, id_tipo_doc_identidad = ?, 
                num_doc_identidad = ?, numero_celular = ?, correo_electronico = ?, password = ?, 
                token = ?, confirmed = ?, ultimo_acceso = ?, intentos_fallidos = ?, bloqueado_hasta = ?
                WHERE id_persona = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $persona->getNombres(),
            $persona->getApellidos(),
            $persona->getIdTipoDocIdentidad(),
            $persona->getNumDocIdentidad(),
            $persona->getNumeroCelular(),
            $persona->getCorreoElectronico(),
            $persona->getPassword(),
            $persona->getToken(),
            $persona->isConfirmed() ? 1 : 0,
            $persona->getUltimoAcceso(),
            $persona->getIntentosFallidos(),
            $persona->getBloqueadoHasta(),
            $persona->getIdPersona()
        ]);
    }

    public function buscarPorId(string $id): ?Persona {
        $sql = "SELECT * FROM PERSONA WHERE id_persona = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return $this->mapToEntity($data);
    }

    public function buscarPorEmail(string $email): ?Persona {
        $sql = "SELECT * FROM PERSONA WHERE correo_electronico = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return $this->mapToEntity($data);
    }

    public function buscarPorDocumento(string $numDoc): ?Persona {
        $sql = "SELECT * FROM PERSONA WHERE num_doc_identidad = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$numDoc]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return $this->mapToEntity($data);
    }

    public function listarTodos(): array {
        $sql = "SELECT * FROM PERSONA ORDER BY fecha_registro DESC";
        $stmt = $this->db->query($sql);

        $personas = [];
        while ($data = $stmt->fetch()) {
            $personas[] = $this->mapToEntity($data);
        }

        return $personas;
    }

    private function mapToEntity(array $data): Persona {
        return new Persona(
            $data['id_persona'],
            $data['nombres'],
            $data['apellidos'],
            $data['id_tipo_doc_identidad'],
            $data['num_doc_identidad'],
            $data['correo_electronico'],
            $data['password'],
            $data['numero_celular'],
            $data['fecha_registro'],
            $data['token'],
            (bool)$data['confirmed'],
            $data['ultimo_acceso'],
            (int)$data['intentos_fallidos'],
            $data['bloqueado_hasta']
        );
    }
}

