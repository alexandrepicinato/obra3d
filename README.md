# ObraCamada 3D 1.0.3

Estúdio web para gerar volumes 3D a partir de DXF ASCII e separar sistemas construtivos: fundações, pré-moldados, alvenaria, reboco, revestimentos, esquadrias, lajes e cobertura.

## Entregas

- **GPT Sites:** interface publicada com acesso privado e ponte Worker para acessar a mesma fonte do PosteGrid. Não depende de PHP ou banco. Projetos são guardados por exportação/importação JSON.
- **public_html:** mesma interface estática, pronta, sem Node no servidor. Publique a pasta `obracamada3d` dentro de `public_html`.
- **Complemento PosteGrid:** atualização de `mapa/index.php` e `mapa/mapa.js`, bundle 3D e API PHP próprios. Usa o MapLibre e o PMTiles já existentes. Projetos e posições são persistidos por empresa no banco do PosteGrid.

## Usar

1. Ao abrir, a tela solicita um arquivo DXF ASCII ou projeto JSON. O modelo de exemplo só é carregado se você escolher essa opção.
2. Use **Escolher arquivo** na tela inicial ou **Importar CAD** na barra superior. Abra um DXF ASCII. DWG deve ser salvo/exportado em DXF ASCII no seu CAD.
3. Confira unidade (m, cm, mm, pol.), altura e espessura; classifique os layers.
4. Use linhas como eixos. Polilinhas fechadas são extrudadas como volumes maciços; não use um contorno externo fechado para representar paredes ocas. Furos e vãos não são deduzidos.
5. Gere o 3D. Para alvenaria definida por linhas, a opção de acabamentos cria reboco e revestimento separados nas duas faces.
6. Use o olho para ocultar sistemas, selecione uma camada para isolar e ajuste a opacidade. A cobertura começa oculta no exemplo para revelar o interior.
7. Abra **Mapa 3D**, informe latitude/longitude, rotação, escala e elevação. Clique na malha para selecionar, arraste para mover. Em **Rotacionar**, o arraste gira o modelo; a alça circular também gira. **Travar posição** bloqueia translação, rotação e escala.
8. **Salvar** exporta JSON com geometria, visibilidade e implantação. Importe esse JSON para reabrir, inclusive no PosteGrid.

## Exportações

| Formato | Uso | Unidade / camadas |
|---|---|---|
| GLB | Visualização e intercâmbio 3D | Metros; todos os sistemas em grupos nomeados, inclusive os ocultos na tela |
| STL completo | Malhas da montagem | Milímetros; não tem materiais, georreferenciamento nem camadas |
| STL da camada | Sistema selecionado | Milímetros; um arquivo por camada escolhida |
| JSON | Reabrir e editar no aplicativo / PosteGrid | Metros; guarda geometria, camadas, coordenadas e trava |
| CSV | Quantitativos geométricos | Volume em m³; todas as camadas, sem abatimentos ou perdas |
| PNG | Imagem da vista atual: estúdio ou mapa com o modelo 3D | Mapa e modelo 3D sem menus, com créditos da base |

STL é unitless por definição; as coordenadas são multiplicadas por 1000 para uso em milímetros. Ao abrir em um fatiador, escolha mm. Peles finas, encontros e sólidos sobrepostos exigem revisão da malha antes de impressão. Não há união booleana nem garantia de peça estanque única.

## Mapa 3D

MapLibre GL JS 5.24 + Three.js em uma custom layer com `renderingMode: 3d`. O modelo é composto por malhas reais; compartilha câmera e profundidade do mapa. Georreferenciamento WGS84 (lat/lon), transformação local em metros por Mercator. Rotação em graus, escala uniforme e elevação manual. Sem relevo/DEM automático, sem transformação de coordenadas topográficas/SIRGAS/UTM e sem reconhecimento da posição a partir do CAD.

O estúdio usa a mesma fonte PMTiles e as bibliotecas PMTiles.js e Protomaps do PosteGrid enviado. A configuração atual é lida de `https://postegrid.com.br/mapa/config.js`; quando instalado ao lado do PosteGrid, lê diretamente `../mapa/config.js` e consulta a API autenticada da instalação. A fonte identificada é `https://mapa.alexandrepicinato.com.br/pmtiles.php`. O acesso remoto usa a ponte já existente `https://postegrid.com.br/mapa/pmtiles-proxy.php` por offset/length.

Não há troca automática por outra cartografia. Se o servidor do mapa falhar, a tela informa a falha. No GPT Sites, uma ponte de servidor mantém os pedidos na mesma origem do aplicativo; no public_html, a ponte é PHP. As credenciais do usuário não são enviadas às requisições remotas. Os postes e traçados privados permanecem no PosteGrid; a atualização do complemento continua renderizando o 3D sobre o mapa já existente e seus dados autenticados.

## Limites

- DXF ASCII: LINE, LWPOLYLINE e POLYLINE retas de modelspace. Desenhos em blocos devem ser explodidos antes de exportar.
- Ignora cotas, textos, INSERT, arcos, círculos, splines, polilinhas com bulge, sólidos 3D, malhas e paperspace. A etapa de importação informa entidades ignoradas.
- Limites: DXF 15 MB, até 8.000 entidades e 25.000 volumes; JSON no PosteGrid 8 MB.
- Alturas e materiais não são inferidos por IA. O modelo é uma extrusão configurável de estudo e não substitui validação BIM ou projeto técnico.
- Quantitativos são geométricos, sem desconto de sobreposições, perdas, furos ou encontros.
- WebGL2 e aceleração gráfica são necessários para mapa 3D e corte. Se WebGL2 falhar, o estúdio oferece uma prévia vetorial 3D para modelos pequenos; a qualidade/performance pode ser inferior.
- O estúdio não faz salvamento automático em servidor. Guarde o JSON. No PosteGrid, use **Salvar**; trava/destrava salva automaticamente.

## Desenvolvimento

Node.js 22+. `npm ci`, `npm run build`, `npm test`. Bibliotecas empacotadas localmente; não requer CDN de código. Consulte `MANUAL-INSTALACAO.md` e `VALIDACAO.md`.

## Atualização 1.0.2

- Salvar captura do mapa em PNG, incluindo base cartográfica e construção 3D.
- Captura disponível no estúdio e no mapa do PosteGrid, inclusive sem modelo ativo.
- Créditos do provedor preservados na imagem; menus e alças de edição ficam fora da captura.
- Painéis de proporções e configurações começam ocultos. No estúdio, use Configurações para abrir o painel da vista atual. No PosteGrid, expanda Proporções e configurações apenas quando precisar.
- Mover, Rotacionar, Travar e Salvar captura continuam acessíveis sem abrir os parâmetros numéricos.

## Mapa do servidor — versão 1.0.2

Base, estilo, símbolos e fontes do PosteGrid. Nenhuma dependência de raster Esri/OSM alternativo. A URL de PMTiles é mantida na configuração original. A captura PNG e os controles de implantação permanecem disponíveis.

## Atualização 1.0.3 — barra única e abertura por arquivo

- Uma única barra superior reúne camadas, quantitativos, perspectivas, enquadramento, zoom, captura, redefinição, configurações, salvamento, exportação, importação e ajuda.
- Camadas e configurações abrem em painéis flutuantes sob a barra; a visualização ocupa toda a área restante. Clique fora ou pressione Esc para recolher os painéis.
- Na vista Mapa 3D, os comandos Mover, Rotacionar, Travar posição e Salvar captura ficam na mesma barra. A navegação nativa do mapa também é apresentada nela quando o mapa inicia.
- Toda abertura/reabertura da página pede um DXF ASCII ou JSON. Nenhum modelo é carregado automaticamente. Fechar a tela mantém a área vazia; Importar CAD abre novamente a seleção.
- Escolher arquivo funciona com teclado e seleção de arquivo; arrastar para a área de importação permanece disponível. O exemplo é uma opção explícita na tela inicial ou no painel Camadas.
- Em telas estreitas, a barra mantém uma linha com rolagem horizontal; os painéis respeitam a largura da tela.
- A primeira leitura inicia o visualizador, mantendo os controles de exportação/modelagem indisponíveis até existir projeto. Não houve mudança no formato dos projetos salvos.
