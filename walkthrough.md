# Walkthrough: Sistema de Edição via Token JWT (Sem Login)

Implementamos um fluxo completo e seguro para que membros possam atualizar seus dados recebendo um link por e-mail, sem a necessidade de uma conta de usuário/login tradicional. Este sistema foi construído utilizando os princípios da **Arquitetura Limpa (Clean Architecture)**.

## 🏗️ Arquitetura Implementada

Organizamos o código na pasta `src/` para separar as preocupações:

-   **Domínio (`src/Domain`)**: Contém as Entidades (`Membro`, `AcessoToken`) e as Interfaces dos Repositórios. Esta camada é o "coração" do sistema e não depende de nada externo.
-   **Infraestrutura (`src/Infrastructure`)**: Contém a implementação real do banco de dados (`PDOMembroRepository`, `PDOTokenRepository`).
-   **Aplicação (`src/Application`)**: Contém os Casos de Uso que orquestram a lógica (gerar token, validar, atualizar).
-   **Adaptadores (`actions/`)**: Arquivos PHP que recebem as requisições (HTTP/AJAX) e chamam os casos de uso.

## 🔄 Fluxo do Sistema

### 1. Detecção de Duplicidade
Ao tentar cadastrar um CPF que já existe, o sistema detecta a duplicidade e pergunta se o usuário deseja editar.

### 2. Geração e Envio de Token
Se o usuário clicar em **Sim**, o arquivo [gerar_acesso.php](file:///Users/geral/Downloads/projetoComunh%C3%A3oRara/actions/gerar_acesso.php) é acionado:
-   Busca o e-mail cadastrado para aquele CPF.
-   Gera um token **JWT** seguro com validade de 1 hora.
-   Salva o token na tabela `tokens_acesso` como "não usado".
-   Envia um e-mail com um link para a página de edição.

> [!TIP]
> O PHPMailer e o JWT estão integrados via composer (`vendor/autoload.php`).

### 3. Página de Edição por Token
O link no e-mail leva para [editarDadosMembro.php](file:///Users/geral/Downloads/projetoComunh%C3%A3oRara/actions/editarDadosMembro.php). 
-   O sistema valida o token na URL.
-   Se o token for inválido, expirado ou já usado, o acesso é negado.
-   Se for válido, os dados do membro são carregados e o formulário é exibido.

### 4. Salvamento e "Queima" do Token
Ao salvar, o arquivo [salvar_final.php](file:///Users/geral/Downloads/projetoComunh%C3%A3oRara/actions/salvar_final.php):
-   Atualiza as informações no banco de dados.
-   **Invalida o token** (muda `usado` para 1), garantindo que o link do e-mail não funcione uma segunda vez por segurança.

## 🛠️ Alterações nos Arquivos Existentes

-   [cadastroMembros.php](file:///Users/geral/Downloads/projetoComunh%C3%A3oRara/actions/cadastroMembros.php): Adicionado SweetAlert2 para mensagens mais amigáveis.
-   [cadastroMembros.js](file:///Users/geral/Downloads/projetoComunh%C3%A3oRara/js/cadastroMembros.js): Alterada a lógica do botão de confirmação para disparar o processo de e-mail via AJAX.

## ✅ Como Testar

1.  Acesse a página de cadastro.
2.  Insira um CPF que já esteja no banco de dados.
3.  Quando aparecer o aviso de "CPF já cadastrado", clique em **Sim**.
4.  O sistema informará que um e-mail foi enviado.
5.  Acesse o link gerado (pode ser visto no banco de dados ou interceptado no envio local).
6.  Edite os dados e salve. 
7.  Tente acessar o link novamente para confirmar que ele agora está inválido.
