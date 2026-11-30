# Magento AI Platform — ambiente de desenvolvimento

Base inicial para construir, passo a passo, uma solução com:

- Magento Open Source 2.4.9
- PHP 8.5
- Docker Compose
- MCP Server em PHP
- PHP AI Agent Host (LLM + MCP Client)
- React + Vite

> Este pacote é um scaffold de desenvolvimento, não uma instalação pronta do Magento.
> O código-fonte do Magento será criado na etapa de instalação via Composer. Para baixar
> pacotes do repositório oficial `repo.magento.com`, você precisará das chaves de acesso
> (Public Key e Private Key) da Adobe Commerce Marketplace.

## 1. Requisitos no Ubuntu

- Docker Engine
- Docker Compose Plugin (`docker compose`)
- Git
- Pelo menos 12 GB de RAM disponíveis para Docker (16 GB ou mais recomendado)
- Espaço em disco para imagens, banco e índice de busca

Verifique:
```bash
docker --version
docker compose version
git --version
```

## 2. Preparar variáveis

```bash
cp .env.example .env
```

Edite `.env` e informe:
- `MAGENTO_PUBLIC_KEY`
- `MAGENTO_PRIVATE_KEY`
- `MAGENTO_BASE_URL`

Não compartilhe o `.env`, tokens ou chaves em repositórios públicos.

## 3. Subir os serviços de infraestrutura

```bash
docker compose up -d mariadb opensearch rabbitmq valkey
docker compose ps
```

A primeira inicialização do OpenSearch pode demorar alguns minutos.

## 4. Criar o projeto Magento

O serviço `php` contém PHP 8.5 e extensões comuns necessárias ao Magento. Entre nele:

```bash
docker compose run --rm php bash
```

Dentro do container, execute:
```bash
composer create-project --repository-url=https://repo.magento.com/ \
  magento/project-community-edition=2.4.9 magento
```

Quando solicitado, informe:
- Username: sua Public Key
- Password: sua Private Key

Depois:
```bash
exit
```

O diretório `./magento` será criado no host. Configure as permissões se necessário.

## 5. Instalar o Magento

Com o projeto baixado, suba PHP-FPM e nginx:
```bash
docker compose up -d php nginx
```

Instale a aplicação dentro do container:
```bash
docker compose exec php bash
cd /var/www/html/magento

bin/magento setup:install \
  --base-url=http://localhost:8080/ \
  --db-host=mariadb \
  --db-name=magento \
  --db-user=magento \
  --db-password=magento \
  --search-engine=opensearch \
  --opensearch-host=opensearch \
  --opensearch-port=9200 \
  --opensearch-index-prefix=magento \
  --opensearch-timeout=15 \
  --backend-frontname=admin \
  --admin-firstname=Store \
  --admin-lastname=Admin \
  --admin-email=admin@example.com \
  --admin-user=admin \
  --admin-password='ChangeMe123!ChangeMe' \
  --language=pt_BR \
  --currency=BRL \
  --timezone=America/Sao_Paulo \
  --use-rewrites=1
```

> A senha acima é apenas demonstrativa. Troque-a antes de executar e use uma senha
> forte. Confirme os parâmetros de instalação nas notas/requisitos oficiais da versão
> antes de uma instalação real. Não exponha o ambiente de desenvolvimento à internet.

A loja ficará em `http://localhost:8080`.

## 6. MCP Server e AI Agent

Os diretórios `mcp-server/` e `ai-agent/` são aplicações PHP independentes.
A separação permite manter o servidor MCP isolado do runtime interno do Magento.

Instalar dependências do MCP Server:
```bash
docker compose run --rm mcp-server composer install
```

O SDK PHP MCP está em evolução; valide a versão instalada e a documentação correspondente
antes de tratar o servidor como pronto para produção.

## 7. React

```bash
docker compose run --rm frontend npm install
docker compose up -d frontend
```

Frontend: `http://localhost:5173`.

## Serviços e portas

| Serviço | Porta no host |
|---|---:|
| Magento / nginx | 8080 |
| React / Vite | 5173 |
| MariaDB | 3307 |
| OpenSearch | 9200 |
| RabbitMQ AMQP | 5672 |
| RabbitMQ Management | 15672 |
| Valkey | 6379 |

As portas do banco e dos serviços auxiliares estão publicadas apenas para facilitar
o desenvolvimento local. Remova essas publicações em ambientes compartilhados.

## Próximas etapas

1. Validar o Docker e subir os serviços.
2. Instalar o Magento e conferir Admin, catálogo e REST API.
3. Criar o módulo `Vendor_AI` dentro do Magento.
4. Implementar ferramentas MCP somente de leitura.
5. Construir o MCP Client e o ciclo de Function Calling do agente.
6. Integrar React ao backend do agente.
7. Adicionar RAG, avaliação e, se houver justificativa, fine-tuning.
