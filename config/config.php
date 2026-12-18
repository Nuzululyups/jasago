<?php
class Database
{
    private $db = "";
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "jasago";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM `$tabel`");
        $query->execute();

        return $query->fetchAll();
    }

    
public function getWhere($tabel, $where)
{
    if (empty($where)) {
        $query = $this->db->prepare("SELECT * FROM `$tabel`");
        $query->execute();

        return $query->fetchAll();
    }

    $setCondition = [];

    foreach ($where as $key => $value) {
        $setCondition[] = "`$key` = ?";
    }

    $setCondition = implode(" AND ", $setCondition);

    $query = $this->db->prepare("SELECT * FROM `$tabel` WHERE $setCondition");
    $query->execute(array_values($where));

    return $query->fetchAll();
}


    public function get($tabel, $where)
    {
        if (empty($where)) {
            return false;
        }

        foreach ($where as $key => $value) {
            $setCondition[] = "`$key` = ?";
        }

        $setCondition = implode(" AND ", $setCondition);

        $query = $this->db->prepare("SELECT * FROM `$tabel` WHERE $setCondition LIMIT 1");
        $query->execute(array_values($where));

        return $query->fetch();
    }

    public function countWhere($tabel, $where)
    {
        if (empty($where)) {
            return 0;
        }

        foreach ($where as $key => $value) {
            $setCondition[] = "`$key` = ?";
        }

        $setCondition = implode(" AND ", $setCondition);

        $query = $this->db->prepare("SELECT COUNT(*) FROM `$tabel` WHERE $setCondition");
        $query->execute(array_values($where));

        return $query->fetchColumn();
    }

    public function count($tabel)
    {
        $query = $this->db->prepare("SELECT COUNT(*) FROM `$tabel`");
        $query->execute();

        return $query->fetchColumn();
    }

    public function del($tabel, $where)
    {
        if (empty($where)) {
            return 0;
        }

        foreach ($where as $key => $value) {
            $setCondition[] = "`$key` = ?";
        }

        $setCondition = implode(" AND ", $setCondition);

        $query = $this->db->prepare("DELETE FROM `$tabel` WHERE $setCondition");
        $query->execute(array_values($where));

        return $query->rowCount();
    }

    public function insert($tabel, $data = [])
    {
        try {
            if (empty($data)) {
                return 0;
            }

            $kolom = implode(",", array_map(
                function ($key) {
                    return "`$key`";
                },
                array_keys($data)
            ));

            $placeholder = implode(",", array_fill(0, count($data), "?"));

            $query = $this->db->prepare(
                "INSERT INTO `$tabel` ($kolom) VALUES ($placeholder)"
            );

            $query->execute(array_values($data));

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            if (empty($setvals) || empty($condition)) {
                return 0;
            }

            foreach ($setvals as $key => $value) {
                $setExp[] = "`$key` = ?";
            }

            $setExp = implode(", ", $setExp);

            foreach ($condition as $key => $value) {
                $setCondition[] = "`$key` = ?";
            }

            $setCondition = implode(" AND ", $setCondition);

            $nilai = array_merge(
                array_values($setvals),
                array_values($condition)
            );

            $query = $this->db->prepare(
                "UPDATE `$tabel` SET $setExp WHERE $setCondition"
            );

            $query->execute($nilai);

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }
}
?>
