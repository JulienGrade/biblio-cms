<?php

require_once __DIR__ . '/AbstractRepository.php';
require_once __DIR__ . '/../Entity/Article.php';

class ArticleRepository extends AbstractRepository
{
    public function findAll(): array
    {
        $articles = [];
        $sql = "SELECT id, titre, contenu FROM articles ORDER BY id DESC";
        $result = $this->connection->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $articles[] = new Article($row['titre'], $row['contenu'], (int)$row['id']);
            }
        }
        return $articles;
    }

    public function findById(int $id): ?Article
    {
        $stmt = $this->connection->prepare("SELECT id, titre, contenu FROM articles WHERE id = ?");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->bind_result($resId, $titre, $contenu);
        if ($stmt->fetch()) {
            $stmt->close();
            return new Article($titre, $contenu, (int)$resId);
        }
        $stmt->close();
        return null;
    }

    public function save(object $entity): bool
    {
        if (!($entity instanceof Article)) {
            throw new InvalidArgumentException('Article attendu');
        }

        $id = $entity->getId();
        $titre = $entity->getTitre();
        $contenu = $entity->getContenu();

        if ($id === null) {
            $stmt = $this->connection->prepare("INSERT INTO articles (titre, contenu) VALUES (?, ?)");
            if (!$stmt) {
                return false;
            }
            $stmt->bind_param('ss', $titre, $contenu);
            $ok = $stmt->execute();
            $stmt->close();
            return $ok;
        } else {
            $stmt = $this->connection->prepare("UPDATE articles SET titre = ?, contenu = ? WHERE id = ?");
            if (!$stmt) {
                return false;
            }
            $stmt->bind_param('ssi', $titre, $contenu, $id);
            $ok = $stmt->execute();
            $stmt->close();
            return $ok;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM articles WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
