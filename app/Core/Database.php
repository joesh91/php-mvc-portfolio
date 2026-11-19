<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use InvalidArgumentException;

/**
 * Database class.
 *
 * Responsible for establishing and managing
 * the application's PDO database connection.
 */
class Database
{
    /**
     * Stores the PDO connection.
     */
    private ?PDO $connection = null;

    /**
     * Stores the database configuration.
     */
    private array $config;

    /**
     * Receives database settings.
     */
    public function __construct(array $config)
    {
        $this->config = $config;

        $requiredKeys = [
            'host',
            'port',
            'name',
            'charset',
            'username',
            'password',
        ];

        foreach ($requiredKeys as $key) {
            if (!array_key_exists($key, $this->config)) {
                throw new InvalidArgumentException(
                    "Missing database configuration: {$key}"
                );
            }
        }

        if (
            !is_string($this->config['host']) ||
            trim($this->config['host']) === ''
        ) {
            throw new InvalidArgumentException(
                'Invalid database host configuration.'
            );
        }

        if (
            !filter_var(
                $this->config['port'],
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1, 'max_range' => 65535]]
            )
        ) {
            throw new InvalidArgumentException(
                'Invalid database port configuration.'
            );
        }

        foreach (['name', 'charset', 'username', 'password'] as $key) {
            if (!is_string($this->config[$key])) {
                throw new InvalidArgumentException(
                    "Invalid database configuration: {$key}"
                );
            }
        }

        if (
            trim($this->config['name']) === '' ||
            trim($this->config['charset']) === ''
        ) {
            throw new InvalidArgumentException(
                'Database name and charset cannot be empty.'
            );
        }
    }

    /**
     * Creates a PDO connection if one does not exist.
     *
     * Returns the existing connection on subsequent calls.
     *
     * @return PDO Active PDO connection.
     * @throws PDOException If the database connection fails.
     */
    public function getConnection(): PDO
    {
        // Reuse the existing connection.
        if ($this->connection !== null) {
            return $this->connection;
        }

        // Build the MySQL connection string.
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $this->config['host'],
            $this->config['port'],
            $this->config['name'],
            $this->config['charset']
        );

        // Configure PDO.
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {

            $this->connection = new PDO(
                $dsn,
                $this->config['username'],
                $this->config['password'],
                $options
            );

        } catch (PDOException $exception) {

            // Log technical details privately.
            error_log(
                'Database connection failed: ' .
                $exception->getMessage()
            );

            // Return a generic error.
            throw new PDOException(
                'Unable to connect to the database.'
            );
        }

        return $this->connection;
    }
}
