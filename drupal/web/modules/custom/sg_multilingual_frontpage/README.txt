Operação: após `drush cim`, a capa por idioma fica em **Configuração regional e de idioma → Front page by language**. Caminhos vazios usam `system.site:page.front`. O checkbox de sincronização grava o caminho do idioma padrão em `page.front` ao salvar.

Migração: chaves antigas `page.front_*` em `system.site` (convenção do módulo contrib removido) são importadas na primeira instalação do módulo ou pelo update `11001`.
