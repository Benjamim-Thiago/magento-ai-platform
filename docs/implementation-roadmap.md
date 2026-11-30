# Roteiro de implementação

## Fase 1 — Ambiente
- [ ] Validar Docker Engine e Compose.
- [ ] Construir imagem PHP 8.5.
- [ ] Subir MariaDB, OpenSearch, RabbitMQ e Valkey.
- [ ] Instalar Magento Open Source 2.4.9.
- [ ] Validar Admin, storefront e REST API.

## Fase 2 — Magento
- [ ] Criar módulo `Vendor_AI`.
- [ ] Configurar ACL e configuração administrativa.
- [ ] Criar serviços de aplicação para consultas de catálogo e estoque.
- [ ] Testar APIs e permissões.

## Fase 3 — MCP
- [ ] Fixar versão do SDK MCP PHP.
- [ ] Implementar servidor STDIO e validar com MCP Inspector.
- [ ] Expor `get_product_by_sku`.
- [ ] Expor `get_product_stock`.
- [ ] Expor `search_products` com paginação limitada.
- [ ] Implementar tratamento de erros e logs em STDERR.

## Fase 4 — Agent Host
- [ ] Implementar cliente LLM no backend.
- [ ] Implementar MCP Client.
- [ ] Implementar ciclo de tool calling.
- [ ] Implementar limites, timeout e política de autorização.

## Fase 5 — React
- [ ] Construir chat.
- [ ] Exibir estados de execução.
- [ ] Tratar erros e histórico de conversa.
- [ ] Integrar endpoint do Agent Host.

## Fase 6 — RAG e qualidade
- [ ] Definir fontes documentais.
- [ ] Pipeline de ingestão, chunking e embeddings.
- [ ] Recuperação e citações.
- [ ] Dataset de avaliação e testes de regressão.
- [ ] Avaliar necessidade real de fine-tuning.

## Fase 7 — Hardening
- [ ] Autenticação do usuário.
- [ ] Autorização por perfil.
- [ ] Auditoria.
- [ ] Rate limiting.
- [ ] Gestão e rotação de segredos.
- [ ] Testes de segurança e integração.
