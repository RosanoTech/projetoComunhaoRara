<?php
header('Character-Encoding: utf-8');
// Conexão com o banco (ajuste conforme seu ambiente)

include_once '../config/conexao.php';

if(!isset($pdo)){
    die(json_encode(['status' => 'error', 'message' => 'Erro: Conexão com o banco de dados não estabelecida.']));

}

$sql = 'SELECT * FROM membros';
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
      
        $result = $stmt->fetchAll();
        
    if (count($result)) {
        foreach($result as $row) {
            //print_r($row);
            $rows[] = $row;
        }
        
        $json = json_encode($rows,  JSON_UNESCAPED_UNICODE, JSON_FORCE_OBJECT); 
        echo $json;
       // echo json_encode($rows,  JSON_UNESCAPED_UNICODE, JSON_FORCE_OBJECT); 
    } else {
        $rows =
'';
        echo json_encode($rows); 
    } 
//} else {
 //   echo '4'; // Método não permitido
//}

?>

