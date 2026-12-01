<?php
    require "../../autoload.php";

    $pedido = new Pedido();

    $pedido->setValor($_POST['valor']);
    $pedido->setId($_POST['id']);

    $pagamento = new Pagamento();
    $hotel->setId_pagamento($_POST['id_pagamento']);

    $pedido->setUsuario($usuario);

    $usuario = new Usuario();
    $usuario->setUsuario_id_usuario($_POST['usuario_id_usuario']);

    $pedido->setUsuario($usuario);


    $dao = new PedidoDAO();
    $dao->update($pedido);

    header('Location: index.php');
?>