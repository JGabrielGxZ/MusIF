<?php
    class EmprestimosModel {
        private PDO $conn;

        public function __construct(PDO $conn) {
            $this->conn = $conn;
        }

        // Registra o empréstimo. Tudo acontece numa transação:
        // ou grava o empréstimo e muda o status do instrumento, ou não grava nada
        public function emprestar(int $idInstrumento, string $matricula, string $nome, int $idUsuario) {
            try {
                $this->conn->beginTransaction();

                // FOR UPDATE trava a linha, assim duas pessoas não pegam o mesmo instrumento
                $sql = "SELECT status FROM instrumentos WHERE id = :i FOR UPDATE";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(":i", $idInstrumento);
                $stmt->execute();
                $instrumento = $stmt->fetch();

                if ($instrumento === false || $instrumento['status'] !== 'disponivel') {
                    $this->conn->rollBack();
                    return false;
                }

                // Procura a pessoa pela matrícula. Se não existir, cadastra
                $sql = "SELECT id FROM solicitante WHERE matricula = :m";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(":m", $matricula);
                $stmt->execute();
                $solicitante = $stmt->fetch();

                if ($solicitante === false) {
                    $sql = "INSERT INTO solicitante (matricula, nome) values (:m, :n)";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bindParam(":m", $matricula);
                    $stmt->bindParam(":n", $nome);
                    $stmt->execute();
                    $idSolicitante = $this->conn->lastInsertId();
                } else {
                    $idSolicitante = $solicitante['id'];
                    $sql = "UPDATE solicitante SET nome = :n WHERE id = :i";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bindParam(":n", $nome);
                    $stmt->bindParam(":i", $idSolicitante);
                    $stmt->execute();
                }

                $sql = "INSERT INTO emprestimos (id_instrumento, id_solicitante, id_usuario, data_retirada) values (:i, :s, :u, NOW())";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(":i", $idInstrumento);
                $stmt->bindParam(":s", $idSolicitante);
                $stmt->bindParam(":u", $idUsuario);
                $stmt->execute();

                $sql = "UPDATE instrumentos SET status = 'emprestado' WHERE id = :i";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(":i", $idInstrumento);
                $stmt->execute();

                $this->conn->commit();
                return true;

            } catch (PDOException $e) {
                if ($this->conn->inTransaction()) {
                    $this->conn->rollBack();
                }
                return false;
            }
        }

        // Registra a devolução e deixa o instrumento disponível de novo
        public function devolver(int $id, string $observacao) {
            try {
                $this->conn->beginTransaction();

                $sql = "SELECT id_instrumento FROM emprestimos WHERE id = :i AND data_devolucao IS NULL FOR UPDATE";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(":i", $id);
                $stmt->execute();
                $emprestimo = $stmt->fetch();

                if ($emprestimo === false) {
                    $this->conn->rollBack();
                    return false;
                }

                $obs = $observacao !== '' ? $observacao : null;
                $sql = "UPDATE emprestimos SET data_devolucao = NOW(), observacao = :o WHERE id = :i";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(":o", $obs);
                $stmt->bindParam(":i", $id);
                $stmt->execute();

                $idInstrumento = $emprestimo['id_instrumento'];
                $sql = "UPDATE instrumentos SET status = 'disponivel' WHERE id = :i";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(":i", $idInstrumento);
                $stmt->execute();

                $this->conn->commit();
                return true;

            } catch (PDOException $e) {
                if ($this->conn->inTransaction()) {
                    $this->conn->rollBack();
                }
                return false;
            }
        }

        // Empréstimos que ainda não foram devolvidos.
        // atrasado = 1 quando a retirada foi num dia anterior (a devolução é no mesmo dia)
        public function listarAbertos() {
            $sql = "SELECT e.id, e.data_retirada, i.nome AS instrumento, i.cod, s.nome AS solicitante, s.matricula,
                    u.nome AS bolsista, (DATE(e.data_retirada) < CURDATE()) AS atrasado
                    FROM emprestimos e
                    JOIN instrumentos i ON i.id = e.id_instrumento
                    JOIN solicitante s ON s.id = e.id_solicitante
                    JOIN usuario u ON u.id = e.id_usuario
                    WHERE e.data_devolucao IS NULL
                    ORDER BY e.data_retirada";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        }

        // Últimos empréstimos já devolvidos
        public function listarHistorico() {
            $sql = "SELECT e.id, e.data_retirada, e.data_devolucao, e.observacao, i.nome AS instrumento, i.cod,
                    s.nome AS solicitante, s.matricula
                    FROM emprestimos e
                    JOIN instrumentos i ON i.id = e.id_instrumento
                    JOIN solicitante s ON s.id = e.id_solicitante
                    WHERE e.data_devolucao IS NOT NULL
                    ORDER BY e.data_devolucao DESC
                    LIMIT 20";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        }
    }

?>
