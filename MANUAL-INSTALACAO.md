# Instalação — ObraCamada 3D 1.0.3

## Versão GPT Sites

A versão publicada usa a mesma interface do pacote public_html. Acesso privado do proprietário. Não contém a API PHP do PosteGrid: importar/salvar JSON é a ponte entre as instalações.

## Aplicativo para public_html

1. Extraia `ObraCamada3D-1.0.3-public_html.zip` no computador.
2. Envie **o conteúdo de public_html** para a pasta `public_html` da hospedagem. Isso cria `public_html/obracamada3d/index.html` e seus assets.
3. Abra `https://SEU-DOMINIO/obracamada3d/` por HTTPS. Use Chrome/Edge/Firefox atual com aceleração gráfica ativada.
4. Não precisa executar npm, instalar banco ou configurar token de IA. O mapa utiliza as duas pontes PHP incluídas e requer PHP 8.1 ou superior. A pasta contém os arquivos já compilados.
5. Na abertura, clique em **Escolher arquivo** e selecione DXF ou JSON. Para usar o exemplo, escolha **Explorar modelo de exemplo**. Na barra superior, **Salvar** baixa o JSON necessário para continuar depois.

É possível colocar o conteúdo de `obracamada3d/` diretamente na raiz, desde que não sobrescreva seu site atual. A instalação sugerida mantém o app na subpasta.

## Atualização do PosteGrid enviado

O complemento foi preparado sobre o `postegrid.zip` desta conversa. As únicas substituições de arquivos existentes são `mapa/index.php` e `mapa/mapa.js`. Os demais arquivos têm nomes próprios.

1. Faça uma cópia dos arquivos atuais `public_html/mapa/index.php` e `public_html/mapa/mapa.js`. Guarde também um backup do banco conforme seu procedimento usual.
2. Extraia `PosteGrid-ObraCamada3D-1.0.2-Atualizacao.zip`.
3. Envie o conteúdo de **public_html** desse ZIP para a raiz da instalação existente do PosteGrid, preservando os caminhos. Não envie o ZIP dentro de `mapa/`: a pasta `mapa/` do pacote deve coincidir com a já existente.
4. Abra o PosteGrid autenticado, entre no mapa e use Ctrl+F5. Aparecerá **Modelos 3D** no canto superior esquerdo.
5. No ObraCamada, clique em **Salvar projeto** para baixar JSON. No mapa do PosteGrid, abra **Modelos 3D → Importar projeto JSON**.
6. O modelo abre na coordenada guardada no JSON. Se o arquivo ainda não tem coordenadas, ele é colocado no centro atual do mapa.
7. Clique na construção para selecionar; arraste para mover. Use **Rotacionar** ou a alça circular. Ajuste latitude/longitude, escala, rotação e elevação quando necessário; clique em **Aplicar**.
8. Clique em **Salvar** para gravar o modelo na empresa. **Travar posição** salva a trava e impede alterações de implantação até usar **Destravar**. Use a lista para reabrir modelos.

### Banco e permissões

A API `mapa/obracamada-api.php` reaproveita `src/bootstrap.php`, Auth, Database e BillingRepository da instalação existente. Não há credenciais novas no complemento.

A tabela `post_app_construction_models` é criada automaticamente no primeiro acesso se o usuário MySQL puder executar CREATE TABLE. Se a hospedagem não permitir essa operação, execute `database/obracamada3d.sql` pelo phpMyAdmin no banco do PosteGrid. Não há alterações ou exclusões nas tabelas antigas.

- Escopo por empresa ativa do usuário, obtida na sessão do PosteGrid. O cliente não escolhe o company_id no payload.
- Leitura exige login e assinatura com acesso.
- Escrita exige OWNER, ADMIN ou EDITOR (ou superadmin via as permissões existentes).
- POST exige o token CSRF do PosteGrid.
- Gravações usam versão do registro: conflitos retornam 409 e pedem reabertura.
- Trava é conferida no servidor: o modelo travado rejeita mudanças de posição, rotação, escala e elevação. Destravar é uma ação explícita com a mesma permissão de edição.
- Links públicos `?share=` não carregam o complemento e não expõem projetos 3D.
- O JSON fica no banco; não é publicado como arquivo de download em pasta aberta.

A API retorna até 200 modelos da empresa. Esta versão exibe um modelo ativo por vez no mapa. Ao alternar ou importar, salve antes para guardar suas alterações.

### Se o mapa não mostrar o 3D

- Ative a aceleração gráfica no navegador e reinicie-o. O mapa exige WebGL2.
- Use zoom próximo à obra (o botão Enquadrar usa zoom 19), inclinação diferente de zero e a coordenada correta.
- Verifique se a opção Exibir modelo 3D está marcada e se os sistemas do JSON estão visíveis.
- Revise a escala: exporte o DXF na unidade correta; os modelos são gerados em metros.
- Uma fundação abaixo da cota zero pode ficar oculta pelo plano do mapa. Ajuste a elevação para estudo se precisar revelar a base.
- Confira Network/Console: `obracamada-postegrid.js`, CSS e `obracamada-api.php` devem existir no mesmo diretório `mapa/`.
- Erro 401: faça login no PosteGrid. Erro 403: confira o papel na empresa. Erro 419: reabra o mapa para renovar a sessão. Erro 409: reabra o modelo antes de salvar novamente. Erro 500: confira o log PHP e a permissão de criação da tabela.
- Se o PosteGrid foi modificado depois do ZIP enviado, compare `mapa/index.php` e `mapa/mapa.js` antes de sobrescrever. O gancho novo em `mapa.js` é o evento `postegrid:map-ready` disparado no carregamento.

## Reverter o complemento

Restaure as duas cópias de `mapa/index.php` e `mapa/mapa.js`. Os arquivos `obracamada-*` podem permanecer sem serem carregados. A tabela própria pode ser mantida para preservar os modelos salvos. Não é necessário alterar os dados antigos.

## Salvar capturas do mapa — versão 1.0.2

No estúdio, abra Mapa 3D e clique em Salvar captura. No PosteGrid, o botão Salvar captura fica ao lado de Modelos 3D e funciona com ou sem construção carregada. A imagem PNG inclui a base visível e o modelo 3D, mantém os créditos cartográficos e exclui menus, campos, botões e alças de edição. O download usa a pasta de downloads configurada no navegador.

Aguarde o carregamento do mapa antes da captura. Se uma fonte externa impedir a exportação por CORS, o aplicativo informa o problema; confira a ponte e a disponibilidade da fonte hospedada. WebGL2 continua necessário para renderizar o mapa.

As proporções e configurações ficam recolhidas ao abrir. No estúdio, use Configurações na barra superior para mostrar ou ocultar o painel da vista atual. No PosteGrid, abra Modelos 3D e expanda Proporções e configurações quando precisar dos valores numéricos. Os controles de mover, girar e travar permanecem disponíveis.

Instale os pacotes 1.0.2 nos mesmos caminhos da versão anterior e atualize a página com Ctrl+F5.

## Mesma base do PosteGrid — 1.0.2

A configuração publicada foi verificada em `https://postegrid.com.br/mapa/config.js` e coincide com o arquivo enviado. O estúdio agora consulta esse arquivo e usa a mesma fonte PMTiles e o mesmo estilo Protomaps, fontes e símbolos. A origem de dados configurada é `https://mapa.alexandrepicinato.com.br/pmtiles.php`.

Na instalação recomendada `public_html/obracamada3d/`, se `public_html/mapa/config.js` existir, a configuração é lida localmente e as leituras vão direto ao `../mapa/pmtiles-proxy.php` do PosteGrid. Quando o app é instalado em outra hospedagem, `postegrid-map-config.php` e `postegrid-map-proxy.php` consultam os endpoints publicados do PosteGrid. Nesse caso o PHP precisa permitir `file_get_contents` de URLs HTTPS (`allow_url_fopen`) e conexão de saída. Não altere as pontes para aceitar uma URL arbitrária.

A versão GPT Sites usa uma ponte Worker equivalente, sem CORS entre o navegador e o servidor do mapa. Ela acessa apenas os dois endpoints fixos do PosteGrid, sem encaminhar cookies ou tokens. Não requer alteração de permissões públicas no PosteGrid.

O pacote não contém o arquivo PMTiles: os dados continuam no seu servidor. Não é necessário duplicar o mapa. Os dados privados de postes/traçados não são replicados no estúdio; para vê-los junto ao 3D, use o complemento dentro do próprio PosteGrid, com a sessão autenticada.

Durante a verificação de 03/12/2026, o `config.js` respondeu HTTP 200, mas a fonte e o proxy PMTiles retornaram HTTP 503. Se isso persistir, corrija a disponibilidade da fonte/ponte no servidor. O aplicativo não substitui a cartografia por outra fonte ao encontrar esse erro.

## Atualizar o estúdio para 1.0.3

1. Envie o conteúdo de `public_html/obracamada3d/` deste pacote para a mesma pasta do aplicativo.
2. Atualize a página com Ctrl+F5. Os assets têm versão `1.0.3` na URL para renovar o cache.
3. A abertura deve mostrar **Abra seu arquivo para começar**. Escolha DXF ASCII ou JSON. DWG ainda deve ser exportado como DXF no CAD.
4. A área do modelo fica sem barras laterais permanentes. Use **Camadas** e **Configurações** na barra superior para abrir seus painéis. No celular, deslize a barra horizontalmente para acessar todos os comandos.

Os arquivos PHP da fonte do mapa e as bibliotecas existentes são mantidos. Nenhuma migração de banco é necessária para esta atualização do estúdio. O pacote completo inclui o código-fonte; não envie `codigo-fonte/` nem os exemplos para a pasta pública.
