<?php

declare(strict_types=1);

namespace App\Common\Services;

use App\Common\ServiceContainer\Service;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Query\QueryBuilder;

#[Service]
class Database
{
    protected Connection $connection;

    protected QueryBuilder $queryBuilder;

    public function __construct()
    {
        $config = [
            'dbname' => 'test',
            'user' => 'root',
            'password' => 'password',
            'host' => 'localhost',
            'driver' => 'pdo_mysql',
        ];

        $this->connection = DriverManager::getConnection($config);
        $this->queryBuilder = $this->connection->createQueryBuilder();
    }

    public function ping()
    {
        return $this->queryBuilder->select("email", "id", "name")->from("users")->fetchAllAssociative();
    }
}
