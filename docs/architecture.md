# Arquitetura alvo

## Responsabilidades

- **React:** interface de chat. Não armazena chaves de API nem tokens administrativos.
- **PHP AI Agent Host:** recebe mensagens, mantém contexto, chama o LLM, coordena o MCP Client e aplica políticas.
- **LLM:** interpreta a intenção e propõe chamadas de ferramentas; não acessa Magento diretamente.
- **MCP Client:** conecta ao MCP Server, descobre ferramentas e solicita sua execução.
- **MCP Server:** expõe ferramentas MCP de domínio e faz a ponte autenticada para a API REST do Magento.
- **Magento Open Source:** fonte de verdade para catálogo, estoque e pedidos.

## Fluxo de consulta

1. Usuário pergunta no React.
2. React envia a mensagem ao AI Agent Host.
3. Host envia contexto e definições de ferramentas ao LLM.
4. LLM solicita uma ferramenta.
5. Host valida a política e encaminha a chamada via MCP Client.
6. MCP Server valida os argumentos e consulta a API Magento com credencial de privilégio mínimo.
7. Resultado retorna ao Host.
8. Host envia o resultado ao LLM para formular a resposta.
9. React apresenta a resposta.

## Fronteiras de segurança

- Segredos apenas no backend.
- Token Magento com ACL mínima e inicialmente somente leitura.
- Validar SKU, paginação e limites no servidor.
- Não permitir que o modelo escolha URLs arbitrárias.
- Não expor ferramentas de alteração sem autorização e confirmação explícita.
- Redigir dados pessoais e segredos dos logs.
