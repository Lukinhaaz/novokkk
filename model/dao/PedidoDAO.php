<?php  
    class PedidoDAO {
        public function create ($pedido) {
            try {
                $query = BD::getConexao()->prepare(
                    "INSERT INTO quarto(id_pedido, valor, id_pagamento, usuario_id_usuario)
                    VALUES (:i, :v, :p, :u)"
                    );
                    $query->bindValue(':v', $pedido->getValor(),PDO::PARAM_STR);
                    // Bind para chave estrangeira
                    $query->bindValue(':i', $pedido->getPagamento()->getId(),PDO::PARAM_INT);
                    $query->bindValue(':h', $pedido->getUsuario()->getId(),PDO::PARAM_INT);

                    if(!$query->execute()) { 
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #1: " . $e->getMessage ();
            }
        }

        public function read() {
            try {
                $query = BD::getConexao()->prepare("SELECT * FROM pedido");

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }

                $listapedido = array ();
                foreach($query->fetchAll(PDO::FETCH_ASSOC) as $linha) {
                    $pedido = new pedido(); // Classe bean
                    $pedido->setId($linha['id_pedido']);
                    $pedido->setValor($linha['valor']);
                    // Atributo da associação
                    $daoPagamento = new PagamentoDAO();
                    $pagamento = $daoPagamento->find($linha['id_pagamento']);
                    $pedido->setPagamento($pagamento);

                    $daoUsuario = new UsuarioDAO();
                    $usuario = $daoUsuario->find($linha['usuario_id_usuario']);
                    $pedido->setUsuario($usuario);

                    array_push($listapedido, $pedido);
                }

                return $listapedido;
            
            }
            catch(PDOException $e) {
                echo "Erro #2: " . $e->getMessage();
            }
        }

         public function find($id) {
            try {
                $query = BD::getConexao()->prepare("SELECT * FROM pedido WHERE id_pedido = :i");
                $query->bindValue(':i', $id,PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }

                if($linha = $query->fetch(PDO::FETCH_ASSOC)) {
                    $pedido = new Pedido(); // Classe bean
                    $pedido->setId($linha['id_pedido']);
                    $pedido->setValor($linha['valor']);
        
                }

                return $pedido;
            
            }
            catch(PDOException $e) {
                echo "Erro #3: " . $e->getMessage();
            }


        }

        public function update($pedido) {
            try {
                $query = BD::getConexao()->prepare(
                    "UPDATE pedido
                    SET valor = :v, id_pagamento = :p, usuario_id_usuario  = :u 
                    WHERE id_pedido = :i"
                    );
                    $query->bindValue(':v', $pedido->getValor(),PDO::PARAM_STR);
                    $query->bindValue(':p', $pedido->getPagamento(),PDO::PARAM_STR);
                    $query->bindValue(':u', $pedido->getUsuario(),PDO::PARAM_STR);
                    $query->bindValue(':i', $pedido->getId(),PDO::PARAM_INT);

                    if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #4: " . $e->getMessage ();
            }
        }

        public function destroy($id) {
            try {
                $query = BD::getConexao()->prepare(
                    "DELETE FROM pedido
                    WHERE id_pedido = :i"
                    );
                    $query->bindValue(':i', $id,PDO::PARAM_INT);

                    if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #5: " . $e->getMessage ();
            }
        }

    

    }