<?php

namespace Core;

//Pongo en off porque ya muestro los errores mediante el JSON
ini_set('display_errors', 'Off');

class Database
{
    private static $instance;
    private $connection;
    private $config = [];
    private function __construct()
    {
        $this->loadConfig();

        $this->connection = new \PDO(
            "mysql:host={$this->config['host']};dbname={$this->config['dbName']}",
            $this->config['user'],
            $this->config['password']
        );

        $this->connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    }
    private function loadConfig()
    {
        $json_file = file_get_contents(__DIR__ . '/../config/db-conf.json');
        $this->config = json_decode($json_file, true);
    }

    public static function getInstance()
    {
        if (!self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }


    public function getConnection()
    {
        return $this->connection;
    }
}

?>