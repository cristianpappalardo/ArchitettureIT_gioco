<?php

class Connection
{
    private $host = 'localhost';
    private $db = 'gioco';
    private $user = 'root';
    private $pass = 'root';

    /** @var mysqli|null */
    private $conn = null;

    public function __construct()
    {
        $this->connect();
    }

    private function connect()
    {
        $this->conn = @new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->conn->connect_errno) {
            throw new \RuntimeException('MySQL connection error: ' . $this->conn->connect_error);
        }
    }

    public function getConnection(): mysqli
    {
        if ($this->conn === null) {
            $this->connect();
        }
        return $this->conn;
    }
}

$ip = $_POST['ip'] ?? null;
if ($ip) {
    try {
        addIpAddress($ip);
        echo "IP address added successfully.";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "No IP address provided.";
}

function addIpAddress($ip)
{
    $connection = new Connection();
    $conn = $connection->getConnection();

    $stmt = $conn->prepare("INSERT INTO Utenti (id, ip) VALUES (1, ?)");
    if (!$stmt) {
        throw new \RuntimeException('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("s", $ip);
    if (!$stmt->execute()) {
        throw new \RuntimeException('Execute failed: ' . $stmt->error);
    }

    $stmt->close();
    $conn->close();
}
