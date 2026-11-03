<?php
    class InstrumentsModel {
        private PDO $conn;

        public function __construct(PDO $conn) {
            $this->conn = $conn;
        }

        public function criar(string $nome, string $modelo) {
            $sql = "INSERT INTO instrumentos (nome, modelo) values (:n, :m)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":n", $nome);
            $stmt->bindParam(":m", $modelo);
            $stmt->execute();

            $id = $this->conn->lastInsertId();
            $cod = 6766 . $id;

            $sql = "UPDATE instrumentos SET cod = :c WHERE id = :i";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":i", $id);
            $stmt->bindParam(":c", $cod);

            return $stmt->execute();
        }

        public function listar(): array {
            $sql = "SELECT * FROM instrumentos"; 
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        }
    }

?>