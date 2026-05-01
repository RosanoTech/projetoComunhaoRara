<?php
//inclui a conexap com o banco
include_once __DIR__.'/config/conexao.php';

//Comando SQL: Deleta tokens que já expiraram
//'INTERVAL 1 DAY' garante que guardamos um histórico de 1 dia antes de apagar
$sql = "DELETE FROM tokens_acesso WHERE expira_em < (NOW() - INTERVAL 1 DAY)";

try {
    $stmt = $pdo->prepare($sql);
    $stmt-> execute();

    //Log de sucesso (opcional)
     echo "[" . date('Y-m-d H:i:s') ."] Faxina concluída: Tokens antigos removidos.\n";

}catch(Exception $e){
    echo "Erro na faxina".$e->getMessage();
}
?>