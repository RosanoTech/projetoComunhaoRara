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
$cpf             = limpar('cpf');
$cpf             = preg_replace('/\D/', '', $cpf); // 🔹 Remove tudo que não for número (pontos, traços, espaços)
$nome            = limpar('nome');
$data_nascimento = limpar('data_nascimento');
$genero          = limpar('genero');
$cep             = limpar('cep');
$rua             = limpar('rua');
$numero          = limpar('numero');
$bairro          = limpar('bairro');
$cidade          = limpar('cidade');
$estado          = limpar('estado');
$complemento     = limpar('complemento');
$estado_civil    = limpar('estado_civil');
$celula          = limpar('celula');
$tem_filhos      = limpar('tem_filhos');
$quantos         = limpar('quantos');
$avancai         = limpar('avancai');
$gabinete        = limpar('gabinete');
$numero_telefone = limpar('numero_telefone');
$email           = limpar('email');

// Verificação dos campos obrigatórios

$obrigatorios = [
  'nome' => $nome,
  'cpf' => $cpf,
  'numero_telefone' => $numero_telefone,
  'email' => $email,
  'celula' => $celula
];

if ($cep !== '') {
  $obrigatorios += [
    'rua' => $rua,
    'bairro' => $bairro,
    'cidade' => $cidade,
    'estado' => $estado,
  ];
}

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


// Verificação de formato do e-mail (somente se não estiver vazio)
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'status' => 'error',
        'code' => 4,
        'message' => 'E-mail inválido'
    ]);
    exit;
}

// Se informou que tem filhos, precisa informar quantos (e ser numérico)
if ($tem_filhos === 'sim' && ($quantos === '' || !is_numeric($quantos))) {
    echo json_encode([
        'status' => 'error',
        'code' => 5,
        'message' => 'Informe quantos filhos'
    ]);
    exit;
}

try {
    // Prepara a query SQL
    $sql = "INSERT INTO membros (
        nome, data_nascimento, cpf, genero, cep, rua, bairro, cidade, estado,
        numero, complemento, estado_civil, celula , tem_filhos, quantos, avancai, gabinete, email, numero_telefone
    ) VALUES (
        :nome, :data_nascimento, :cpf, :genero, :cep, :rua, :bairro, :cidade, :estado,
        :numero, :complemento, :estado_civil, :celula , :tem_filhos, :quantos, :avancai, :gabinete, :email, :numero_telefone
    )";

    $stmt = $pdo->prepare($sql);

    // Faz o bind dos parâmetros
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':data_nascimento', $data_nascimento);
    $stmt->bindParam(':cpf', $cpf);
    $stmt->bindParam(':genero', $genero);
    $stmt->bindParam(':cep', $cep);
    $stmt->bindParam(':rua', $rua);
    $stmt->bindParam(':bairro', $bairro);
    $stmt->bindParam(':cidade', $cidade);
    $stmt->bindParam(':estado', $estado);
    $stmt->bindParam(':numero', $numero);
    $stmt->bindParam(':complemento', $complemento);
    $stmt->bindParam(':estado_civil', $estado_civil);
    $stmt->bindParam(':celula', $celula);
    $stmt->bindParam(':tem_filhos', $tem_filhos);
    $stmt->bindParam(':quantos', $quantos);
    $stmt->bindParam(':avancai', $avancai);
    $stmt->bindParam(':gabinete', $gabinete);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':numero_telefone', $numero_telefone);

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
