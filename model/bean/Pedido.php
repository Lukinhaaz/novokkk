<?php  
    class Pedido {
        // Atributos
        private $id;
        private $valor;
        private $pagamento;
        private $usuario;


 // Métodos de encapsulamento (getters e setters)
        public function getId() {
            return $this->id;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function getValor() {
            return $this->valor;
        }

         public function setValor($valor) {
            $this->valor = $valor;
        }

        
        public function getPagamento() {
            return $this->pagamento;
        }


        public function setPagamento($pagamento) {
            $this->pagamento = $pagamento;
        }

        public function getUsuario() {
            return $this->usuario;
        }

        public function setUsuario($usuario) {
            $this->usuario = $usuario;
        }

    }