<?php
namespace Application\UseCases\Persona;

use Domain\Repositories\PersonaRepositoryInterface;
use Domain\Repositories\ActoresRepositoryInterface;

class AutenticarPersona {
    private PersonaRepositoryInterface $personaRepository;
    private ActoresRepositoryInterface $actoresRepository;

    public function __construct(
        PersonaRepositoryInterface $personaRepository,
        ActoresRepositoryInterface $actoresRepository
    ) {
        $this->personaRepository = $personaRepository;
        $this->actoresRepository = $actoresRepository;
    }

    public function ejecutar(string $email, string $password): array {
        $persona = $this->personaRepository->buscarPorEmail($email);

        if (!$persona) {
            return ['success' => false, 'message' => 'Credenciales inválidas'];
        }

        if (!$persona->verificarPassword($password)) {
            return ['success' => false, 'message' => 'Credenciales inválidas'];
        }

        if (!$persona->isConfirmed()) {
            return ['success' => false, 'message' => 'Cuenta no confirmada'];
        }

        // Obtener el rol principal de la persona (estudiante por defecto)
        $rol = 'estudiante';
        $actores = $this->actoresRepository->buscarPorPersona($persona->getIdPersona());
        
        // Buscar si tiene rol de docente o admin
        // Prioridad: Admin > Docente > Estudiante
        foreach ($actores as $actor) {
            if ($actor->getIdTipoRol() === 'ROL005') {
                $rol = 'admin';
                break; // Admin tiene prioridad
            }
            if ($actor->getIdTipoRol() === 'ROL002' || $actor->getIdTipoRol() === 'ROL003') {
                $rol = 'docente';
                // No break aquí para que admin tenga prioridad si existe
            }
        }
        
        // Si no hay actores, verificar si el email es de admin o docente por convención
        if (empty($actores)) {
            $email = strtolower($persona->getCorreoElectronico());
            if (strpos($email, 'admin') !== false || strpos($email, '@sistema.com') !== false) {
                $rol = 'admin';
            } elseif (strpos($email, 'docente') !== false || strpos($email, '@universidad.edu') !== false) {
                $rol = 'docente';
            }
        }

        return [
            'success' => true,
            'usuario' => [
                'id' => $persona->getIdPersona(),
                'id_persona' => $persona->getIdPersona(),
                'nombre' => $persona->getNombreCompleto(),
                'nombres' => $persona->getNombres(),
                'apellidos' => $persona->getApellidos(),
                'email' => $persona->getCorreoElectronico(),
                'rol' => $rol
            ]
        ];
    }
}

