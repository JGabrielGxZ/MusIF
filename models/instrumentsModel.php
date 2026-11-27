<?php
    class InstrumentsModel {
        private PDO $conn;

        public function __construct(PDO $conn) {
            $this->conn = $conn;
        }

        // Cadastra um ou vários instrumentos iguais de uma vez (ex.: 50 flautas doces).
        // Cada unidade vira uma linha própria, com o seu código.
        // Tudo numa transação: ou cadastra todas, ou não cadastra nenhuma
        public function criar(string $nome, string $modelo, ?string $marca, ?string $cor, string $estado, ?string $patrimonio, int $quantidade) {
            try {
                $this->conn->beginTransaction();

                for ($n = 0; $n < $quantidade; $n++) {
                    $sql = "INSERT INTO instrumentos (nome, modelo, marca, cor, estado, patrimonio) values (:n, :m, :ma, :co, :e, :p)";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bindParam(":n", $nome);
                    $stmt->bindParam(":m", $modelo);
                    $stmt->bindParam(":ma", $marca);
                    $stmt->bindParam(":co", $cor);
                    $stmt->bindParam(":e", $estado);
                    $stmt->bindParam(":p", $patrimonio);
                    $stmt->execute();

                    $id = $this->conn->lastInsertId();
                    $cod = 6766 . $id;

                    $sql = "UPDATE instrumentos SET cod = :c WHERE id = :i";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bindParam(":i", $id);
                    $stmt->bindParam(":c", $cod);
                    $stmt->execute();
                }

                $this->conn->commit();
                return true;

            } catch (PDOException $e) {
                if ($this->conn->inTransaction()) {
                    $this->conn->rollBack();
                }
                // Joga o erro de novo para o controller tratar (ex.: patrimônio repetido)
                throw $e;
            }
        }

        // Lista os instrumentos. Se tiver busca ou status, filtra o resultado
        public function listar(string $busca = "", string $status = "") {
            $sql = "SELECT * FROM instrumentos WHERE (nome LIKE :n OR modelo LIKE :m OR cod LIKE :c OR patrimonio LIKE :p OR marca LIKE :ma OR cor LIKE :co)";
            if ($status !== "") {
                $sql .= " AND status = :s";
            }
            $sql .= " ORDER BY nome";

            $termo = "%" . $busca . "%";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":n", $termo);
            $stmt->bindParam(":m", $termo);
            $stmt->bindParam(":c", $termo);
            $stmt->bindParam(":p", $termo);
            $stmt->bindParam(":ma", $termo);
            $stmt->bindParam(":co", $termo);
            if ($status !== "") {
                $stmt->bindParam(":s", $status);
            }
            $stmt->execute();
            return $stmt->fetchAll();
        }

        public function buscar(int $id) {
            $sql = "SELECT * FROM instrumentos WHERE id = :i";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":i", $id);
            $stmt->execute();
            return $stmt->fetch();
        }

        public function editar(int $id, string $nome, string $modelo, ?string $marca, ?string $cor, string $estado, ?string $patrimonio) {
            $sql = "UPDATE instrumentos SET nome = :n, modelo = :m, marca = :ma, cor = :co, estado = :e, patrimonio = :p WHERE id = :i";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":n", $nome);
            $stmt->bindParam(":m", $modelo);
            $stmt->bindParam(":ma", $marca);
            $stmt->bindParam(":co", $cor);
            $stmt->bindParam(":e", $estado);
            $stmt->bindParam(":p", $patrimonio);
            $stmt->bindParam(":i", $id);
            return $stmt->execute();
        }

        // Só exclui se o instrumento nunca foi emprestado (para não perder o histórico)
        public function excluir(int $id) {
            $sql = "SELECT COUNT(*) FROM emprestimos WHERE id_instrumento = :i";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":i", $id);
            $stmt->execute();

            if ($stmt->fetchColumn() > 0) {
                return false;
            }

            $sql = "DELETE FROM instrumentos WHERE id = :i";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":i", $id);
            return $stmt->execute();
        }

        // Troca entre disponivel e manutencao. Instrumento emprestado não muda por aqui
        public function mudarStatus(int $id, string $status) {
            $sql = "UPDATE instrumentos SET status = :s WHERE id = :i AND status != 'emprestado'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":s", $status);
            $stmt->bindParam(":i", $id);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        }

        public function listarDisponiveis() {
            $sql = "SELECT id, nome, modelo, cor, cod FROM instrumentos WHERE status = 'disponivel' ORDER BY nome";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        }

        // Conta quantos instrumentos existem em cada situação
        public function contar() {
            $sql = "SELECT COUNT(*) AS total,
                    COALESCE(SUM(status = 'disponivel'), 0) AS disponiveis,
                    COALESCE(SUM(status = 'emprestado'), 0) AS emprestados,
                    COALESCE(SUM(status = 'manutencao'), 0) AS manutencao
                    FROM instrumentos";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetch();
        }

        // Resumo do acervo: agrupa as unidades iguais (mesmo nome, modelo, marca e cor)
        // e mostra quantas existem e quantas estão disponíveis
        public function resumo() {
            $sql = "SELECT nome, modelo, marca, cor, COUNT(*) AS total,
                    COALESCE(SUM(status = 'disponivel'), 0) AS disponiveis
                    FROM instrumentos
                    GROUP BY nome, modelo, marca, cor
                    ORDER BY nome, modelo, cor";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        }
    }

?>
