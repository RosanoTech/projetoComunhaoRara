<?php
// SolicitarEdicaoMembro - Caso de Uso para gerar token e enviar e-mail.

use Firebase\JWT\JWT;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class SolicitarEdicaoMembro
{
    private MembroRepositoryInterface $membroRepo;
    private TokenRepositoryInterface $tokenRepo;
    private string $chaveSecreta;

    public function __construct(
        MembroRepositoryInterface $membroRepo,
        TokenRepositoryInterface $tokenRepo,
        string $chaveSecreta
    ) {
        $this->membroRepo = $membroRepo;
        $this->tokenRepo = $tokenRepo;
        $this->chaveSecreta = $chaveSecreta;
    }

    public function executar(string $cpf): array
    {
        // 1. Verificar se o membro existe
        $membro = $this->membroRepo->findByCpf($cpf);
        if (!$membro) {
            return ['status' => 'error', 'message' => 'Membro não encontrado com este CPF.'];
        }

        // 2. Gerar Token JWT (validade de 1 hora)
        $payload = [
            "iat" => time(),
            "exp" => time() + 3600,
            "cpf" => $membro->cpf
        ];
        $jwt = JWT::encode($payload, $this->chaveSecreta, 'HS256');

        // 3. Salvar no banco
        $expira = new DateTime();
        $expira->modify('+1 hour');
        $tokenEntity = new AcessoToken($membro->cpf, $jwt, $expira);

        if (!$this->tokenRepo->save($tokenEntity)) {
            return ['status' => 'error', 'message' => 'Erro ao salvar token no banco de dados.'];
        }

        // 4. Enviar E-mail
        return $this->enviarEmail($membro, $jwt);
    }

    private function enviarEmail(Membro $membro, string $jwt): array
    {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'mail.raravgp.com.br';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'admin@raravgp.com.br';
            $mail->Password   = 'R@ra_2026!igrejaVgp'; // Senha de exemplo, deve vir de config segura
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom('admin@raravgp.com.br', 'Contato - Comunhão Rara');
            $mail->addAddress($membro->email, $membro->nome);

            //$link = "http://localhost/projetoComunhãoRara/actions/editarDadosMembro.php?token=" . $jwt;
            // 1. Verifica se o protocolo é HTTP ou HTTPS
                $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

            // 2. Pega o domínio atual (ex: localhost ou www.seusite.com.br)
                $dominio = $_SERVER['HTTP_HOST'];

            // 3. Define o caminho do script
            $caminho = "/projetoComunhaoRara/actions/editarDadosMembro.php";

            // 4. Concatena tudo com o JWT
            $link = $protocolo . $dominio . $caminho . "?token=" . $jwt;

            $mail->isHTML(true);
            $mail->Subject = 'Acesso para Atualização de Cadastro - Comunhão Rara';
            $mail->Body    = "
                <p>Olá, <b>{$membro->nome}</b>!</p>
                <p>Recebemos uma solicitação de atualização de dados para o CPF informado.</p>
                <p>Para prosseguir, clique no botão abaixo (válido por 1 hora):</p>
                <p><a href='$link' style='background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>ATUALIZAR MEUS DADOS</a></p>
                <p>Caso não tenha solicitado, ignore este e-mail.</p>
            ";

            $mail->send();
            return ['status' => 'success', 'message' => 'E-mail enviado com sucesso para ' . $membro->email];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => "Erro no envio do e-mail: {$mail->ErrorInfo}"];
        }
    }
}
