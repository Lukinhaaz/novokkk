<?php
    // Incluir o arquivo de autoload
    require "../../autoload.php";

    // Instanciar um objeto da classe quarto (bean)
    $pedido = new Pedido ();

    // Definir os valores dos atributos a partir do form
    $pedido->setValor($_POST['valor']);

    // Instanciar um objeto da Categoria
    $pagamento = new Pagamento();
    $pagamento->setId($_POST['id_pagamento']);

    $usuario = new Usuario();
    $usuario->setId($_POST['usuario_id_usuario']);

   
    $pedido->setPagamento($pagamento);
    $pedido->setUsuario($usuario);

  
    $dao = new PedidoDAO ();

    // Invocar o método create
    $dao->create($pedido);

    // Redirecionar para o index (comentar caso nao funcione)
   header('Location: index.php');

