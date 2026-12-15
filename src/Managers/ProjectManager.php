<?php
namespace Managers;

use PDO;
use Models\Project;
use Core\Database;
use Interfaces\ProjectManagerInterface;


// Classe qui gère les projets.
class ProjectManager implements ProjectManagerInterface {
    private PDO $pdo;

    public function __construct(Database $database) {
        $this->pdo = $database->getConnection();
    }


    //Récupère tous les projets.
    public function getProjects(): array {
        $sql = "SELECT * FROM projects";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $requestResults = $stmt->fetchAll();

        $projects = [];

        foreach ($requestResults as $row) {
            $projects[] = new Project(
                $row['id'],
                $row['name'],
                $row['description'],
                $row['creation_date'],
                $row['id_status_type']
            );
        }

        return $projects;
    }


    // Récupère un projet grâce à son identifiant.
    public function getProjectById(int $id): ?Project {
        $sql = "SELECT * FROM projects WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':id', $id);

        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new Project(
            $row['id'],
            $row['name'],
            $row['description'],
            $row['creation_date'],
            $row['id_status_type']
        );
    }

    //Ajoute un projet.
    public function addProject(Project $project): bool {
        $sql = "INSERT INTO projects (name, description, creation_date, id_status_type)
                VALUES (:name, :description, :creation_date, :id_status_type)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':name', $project->getName());
        $stmt->bindValue(':description', $project->getDescription());
        $stmt->bindValue(':creation_date', $project->getCreationDate());
        $stmt->bindValue(':id_status_type', $project->getIdStatusType());

        return $stmt->execute();
    }

    // Modifie les informations d'un projet.
    public function updateProject(Project $project): bool {
        if ($project->getId() === null) {
            return false;
        }

        $sql = "UPDATE projects
                SET name = :name,
                    description = :description,
                    creation_date = :creation_date,
                    id_status_type = :id_status_type
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':name',$project->getName());
        $stmt->bindValue(':description', $project->getDescription());
        $stmt->bindValue(':creation_date', $project->getCreationDate());
        $stmt->bindValue(':id_status_type', $project->getIdStatusType());
        $stmt->bindValue(':id', $project->getId());

        return $stmt->execute();
    }

    //Supprime un projet grâce à son identifiant.
    public function removeProject(int $id): bool {
        $sql = "DELETE FROM projects WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':id',$id);

        return $stmt->execute();
    }

    // Récupère tous les statuts disponibles.
    public function getStatusTypes(): array {
        $sql = "SELECT * FROM status_types";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
