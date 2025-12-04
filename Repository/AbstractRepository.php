<?php

require_once __DIR__ . '/../Utils/Database.php';
require_once __DIR__ . '/RepositoryInterface.php';

abstract class AbstractRepository implements RepositoryInterface
{
    protected mysqli $connection;

    public function __construct()
    {
        $this->connection = Database::getInstance()->getConnection();
    }

    abstract public function findAll(): array;
    abstract public function findById(int $id): ?object;
    abstract public function save(object $entity): bool;
    abstract public function delete(int $id): bool;
}
