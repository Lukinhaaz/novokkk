<?php
    class PagamentoDAO {
    public function create($pagamento){
        try {
            $query = BD::getConexao()->prepare(

                "INSERT INTO pagamento( tipo, status) 
                VALUES (:t, :s, )"
            );
        
            $query->bindValue(':t', $pagamento->getTipo(),PDO::PARAM_STR);
            $query->bindValue(':s', $pagamento->getStatus(),PDO::PARAM_STR);



         

            if(!$query->execute()) {
                    print_r($query->errorInfo());
             
        } 
        } 
        
                    catch(PDOException $e) {
                echo "Erro #1: " . $e->getMessage();
            }
        }
        
        

    
        public function read() {
            try {
                $query = BD::getConexao()->prepare("SELECT * FROM pagamento");
              
                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }

                $listapagamento = array();
                foreach($query->fetchAll(PDO::FETCH_ASSOC) as $linha) {
                    $pagamento = new Pagamento(); //Classe bean
                    $pagamento->setId($linha['id_pagamento']);
                    $pagamento->setTipo($linha['tipo']);
                    $pagamento->setStatus($linha['status']);
                   

                    array_push($listapagamento, $pagamento);
                  
                }

                return $listapagamento;

                
            }  
                catch(PDOException $e) {
                echo "Erro #1: " . $e->egtMessage();
            }
       

        }

            public function find($id) {
            try {
                $query = BD::getConexao()->prepare(
                    "SELECT * FROM pagamento WHERE id_pagamento = :i"
                );
                $query->bindValue(':i', $id, PDO::PARAM_INT);
                
                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }

                if($linha = $query->fetch(PDO::FETCH_ASSOC)) {
                    $pagamento = new pagamento(); // Classe bean
                    $pagamento->setId($linha['id_pagamento']);
                    $pagamento->setTipo($linha['tipo']);
                    $pagamento->setStatus($linha['status']);
                
                }
                
                return $pagamento;
            } 
            catch(PDOException $e) {
                echo "Erro #3: " . $e->getMessage();
            }            
        }

        public function update($pagamento) {
            try {
                $query = BD::getConexao()->prepare(
                    "UPDATE pagamento
                    SET tipo = :t, status = :s
                    WHERE id_pagamento = :i"
                );
                $query->bindValue(':t', $pagamento->getTipo(), PDO::PARAM_STR);
                $query->bindValue(':s', $pagamento->getStatus(), PDO::PARAM_STR);
                $query->bindValue(':i', $pagamento->getId(), PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #4: " . $e->getMessage();
            }
        }

        public function destroy($id) {
            try {
                $query = BD::getConexao()->prepare(
                    "DELETE FROM pagamento
                    WHERE id_pagamento = :i"
                );                
                $query->bindValue(':i', $id, PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #5: " . $e->getMessage();
            }
        }
    }

    