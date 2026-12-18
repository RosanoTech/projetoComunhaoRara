<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, PUT, POST, DELETE");
header('Content-Type: application/json; charset=utf-8');

include_once("../config/conexao.php");

//tirar depois de tudo estar certo!!!
//echo json_encode($_POST);
//exit;


// Função para limpar e obter valor de forma segura
function limpar($campo) {
    return trim($_POST[$campo] ?? '');
}

// Recebe e trata os dados
$cpf            = limpar('cpf');
$senha          = limpar('senha');
$perfil         = limpar('perfil');

// Verificação dos campos obrigatórios

$obrigatorios = [
    'cpf' => $cpf,
    'senha' => $senha,
    'perfil' => $perfil

];

$faltando = [];

foreach ($obrigatorios as $campo => $valor) {
  if ($valor === '') {
    $faltando[] = $campo;
  }
}

if (!empty($faltando)) {
  echo json_encode([
    'status' => 'error',
    'code' => 3,
    'faltando' => $faltando
  ]);
  exit;
}

$hash = password_hash($senha, PASSWORD_DEFAULT);

try {
    // Prepara a query SQL
    $sql = "INSERT INTO  login (
    username, password, cpf, perfil
        
    ) VALUES (
        :username, :password, :cpf, :perfil 
        
    )";

    $stmt = $pdo->prepare($sql);

    // Faz o bind dos parâmetros
    $stmt->bindParam(':username', $cpf);
    $stmt->bindParam(':password', $hash);
    $stmt->bindParam(':cpf', $cpf);
    $stmt->bindParam(':perfil', $perfil);

    

    // Executa o INSERT
    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'code' => 1,
            'message' => 'Cadastro realizado com sucesso'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'code' => 2,
            'message' => 'Erro ao executar cadastro'
        ]);
    }

} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'code' => 2,
        'message' => 'Erro de banco de dados: ' . $e->getMessage()
    ]);
}
?>
