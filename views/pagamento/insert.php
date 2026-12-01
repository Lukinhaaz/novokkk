<?php
// Incluir o arquivo de autoload
require "../../autoload.php";

// Instanciar um obketo da classe usuario (bean)
$pagamento = new Pagamento();

//Definir os valores atributos a partir do form 
$pagamento->setTipo($_POST['tipo']);
$pagamento->setStatus($_POST['status']);


//Instanciar um objeto da classe ClineteDAO
$dao = new PagamentoDAO();

//Invocar o metodo create
$dao->create($pagamento);

//Redirecionar para o index(COMENTAR CASO NAO FUNCIONE)
header('Location: index.php');