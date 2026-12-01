<?php
    require "../../autoload.php";

    // Instanciar um objeto da classe produto (bean)
    $pagamento = new Pagamento();

    // Definir os valores dos atributos a partir dos dados do form
    $pagamento->setTipo($_POST['tipo']);
    $pagamento->setStatus($_POST['status']);
    $pagamento->setId($_POST['id']);

    // Instanciar um objeto da classe produtoDAO
    $dao = new PagamentoDAO();

    // Invocar o método update da classe produtoDAO
    $dao->update($pagamento);

    // Redirecionar para o index
    header('Location: index.php');