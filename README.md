
# Sistema de Gestão - Comunhão Rara

Sistema administrativo da Igreja Comunhão Rara desenvolvido por Gustavo Rosano.

## Funcionalidades Principais

- Login e autenticação de administradores
- Cadastro público de novos membros
- Edição de cadastro (geral ou por CPF)
- Exclusão de membros
- Verificação de CPF duplicado
- Busca de CEP automática (ViaCEP)
- Máscaras de CPF, telefone e data
- Listagem completa dos membros com DataTable
- Versículos bíblicos rotativos + efeito de fogo
- Modais personalizados de sucesso/erro

---

## 📁 Explicação de Todos os Arquivos

### 1. Configuração e Banco de Dados
| Arquivo                | O que faz |
|------------------------|-----------|
| **conexao.php**        | Conexão com o banco de dados MySQL (`db-rara`). Todos os arquivos PHP incluem este. |
| **README.md**          | Este arquivo (documentação do projeto). |

### 2. Páginas Principais (HTML/PHP)
| Arquivo                     | O que faz |
|-----------------------------|-----------|
| **index.php**               | Página inicial pública (vídeo de fogo, versículos e botão de cadastro). |
| **login.php**               | Tela de login dos administradores. |
| **cadastroMembros.php**     | Formulário público de cadastro de membros. |
| **editarMembro.php**        | Formulário de edição (versão que carrega dados via PHP). |
| **index2.php**              | Redireciona automaticamente para o cadastro. |

### 3. Processamento no Servidor (PHP)
| Arquivo                        | O que faz |
|--------------------------------|-----------|
| **cadMembros.php**             | Salva novo cadastro no banco (INSERT) com todas as validações. |
| **editarMembroCpf.php**        | Atualiza os dados do membro (UPDATE) – versão principal atual. |
| **editar.php**                 | Versão antiga de edição (ainda existe). |
| **carregaDadosCpf.php**        | Carrega dados de um membro pelo CPF. |
| **loadMembros.php**            | Busca membro por CPF via AJAX e retorna JSON. |
| **dadosMembros.php**           | Retorna **todos** os membros em JSON (usado na tabela admin). |
| **excluir.php**                | Deleta membro do banco pelo ID. |
| **sair.php**                   | Faz logout do administrador. |
| **setpwd.php**                 | Troca de senha do administrador (em desenvolvimento). |
| **pwd.php**                    | Arquivo de teste para hash de senha. |

### 4. JavaScript (Comportamento)
| Arquivo                    | O que faz |
|----------------------------|-----------|
| **cadastroMembros.js**     | Máscaras, busca de CEP, validações, modais e salvamento do cadastro. |
| **adm.js**                 | Gerencia a área administrativa, tabela de membros e ações de editar/excluir. |
| **editarMembroCpf.js**     | Carrega dados na tela de edição por CPF. |
| **editarMembro.js**        | Versão antiga de edição (pode ser removida). |
| **excluir.js**             | Confirmação de exclusão com Alertify. |
| **versiculos.js**          | Versículos rotativos + partículas de fogo no canvas. |

### 5. Estilos
| Arquivo                    | O que faz |
|----------------------------|-----------|
| **cadastromembros.css**    | Estilos do formulário de cadastro e edição + modais. |
| **style.css**              | Estilos gerais do site (header, hero, animações). |

---

## Fluxo Principal do Sistema

1. Visitante entra em `index.php` → clica em cadastrar → `cadastroMembros.php`
2. Administrador faz login em `login.php` → acessa área administrativa
3. Edição → busca por CPF → carrega dados → salva em `editarMembroCpf.php`
4. Exclusão → confirmação → `excluir.php`

---

## Observações Importantes

- Nunca suba o arquivo `conexao.php` com senha real para repositório público!
- Projeto ainda em desenvolvimento.
- Sugestão futura: organizar em pastas (`/config/`, `/actions/`, `/admin/`, etc.).

**Desenvolvido com amor para a Casa de Deus**

© 2025 Comunhão Rara - Todos os direitos reservados.

Desenvolvido por **Gustavo Rosano**