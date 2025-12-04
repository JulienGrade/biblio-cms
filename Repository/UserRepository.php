<?php
// Repository/UserRepository.php

require_once __DIR__ . '/AbstractRepository.php';
require_once __DIR__ . '/../Entity/User.php';

class UserRepository extends AbstractRepository
{
    public function findAll(): array
    {
        $users = [];
        $sql = "SELECT id, nom_utilisateur, mot_de_passe FROM utilisateurs ORDER BY id DESC";
        $result = $this->connection->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $users[] = new User(
                    $row['nom_utilisateur'],
                    $row['mot_de_passe'],
                    (int)$row['id']
                );
            }
        }
        return $users;
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->connection->prepare("SELECT id, nom_utilisateur, mot_de_passe FROM utilisateurs WHERE id = ?");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->bind_result($resId, $username, $hash);
        if ($stmt->fetch()) {
            $stmt->close();
            return new User($username, $hash, (int)$resId);
        }
        $stmt->close();
        return null;
    }

    public function findByUsername(string $username): ?User
    {
        $stmt = $this->connection->prepare("SELECT id, nom_utilisateur, mot_de_passe FROM utilisateurs WHERE nom_utilisateur = ?");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->bind_result($id, $resUsername, $hash);
        if ($stmt->fetch()) {
            $stmt->close();
            return new User($resUsername, $hash, (int)$id);
        }
        $stmt->close();
        return null;
    }

    public function save(object $entity): bool
    {
        if (!($entity instanceof User)) {
            throw new InvalidArgumentException('User attendu');
        }

        $id = $entity->getId();
        $username = $entity->getUsername();
        $hash = $entity->getPasswordHash();

        if ($id === null) {
            // INSERT
            $stmt = $this->connection->prepare("INSERT INTO utilisateurs (nom_utilisateur, mot_de_passe) VALUES (?, ?)");
            if (!$stmt) {
                return false;
            }
            $stmt->bind_param('ss', $username, $hash);
            $ok = $stmt->execute();
            $stmt->close();
            return $ok;
        } else {
            $stmt = $this->connection->prepare("UPDATE utilisateurs SET nom_utilisateur = ?, mot_de_passe = ? WHERE id = ?");
            if (!$stmt) {
                return false;
            }
            $stmt->bind_param('ssi', $username, $hash, $id);
            $ok = $stmt->execute();
            $stmt->close();
            return $ok;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM utilisateurs WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
