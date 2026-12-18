<?php
class Database
{
    public static function connect(array $config, bool $serverOnly = false): PDO
    {
        $dsn = "mysql:host={$config['host']};port={$config['port']};charset=utf8mb4";
        if (!$serverOnly) {
            $dsn .= ";dbname=".$config['database'];
        }
        return new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public static function install(array $config): void
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/D', $config['database'])) {
            throw new DomainException('Use only letters, numbers and underscores in the database name.');
        }
        $server = self::connect($config, true);
        $sql = file_get_contents(__DIR__.'/../database/curtain_shop.sql');
        $sql = str_replace('curtain_shop_ft', $config['database'], $sql);
        foreach (explode(';', preg_replace('/^--.*$/m', '', $sql)) as $statement) {
            if (trim($statement) !== '') {
                $server->exec($statement);
            }
        }
    }
}

abstract class Model
{
    protected PDO $db;
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    protected function run(string $sql, array $args = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($args);
        return $stmt;
    }
}
