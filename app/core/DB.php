<?php
require_once(LIBS . 'DB/MysqliDb.php');
class DB
{

    protected $db;
    public function connect()
    {
        try {
            $database = new MysqliDb(HOST, USER, PASS, DBNAME);
            $database->connect();
            $this->db = $database;
            return $this->db;
        } catch (Exception $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }

}