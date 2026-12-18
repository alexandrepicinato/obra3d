# Validação — 03/12/2026

## Executado

- Build dos bundles do estúdio e do complemento PosteGrid com esbuild.
- 7 testes automatizados passaram: leitura de DXF ASCII real, classificação e geração de acabamentos; escala e volume; validação de JSON e coordenadas; picking sobre a malha real; STL binário com 12 triângulos no sólido de referência e dimensões em mm; GLB binário v2 com grupos nomeados; simulação de arraste/rotação e bloqueio pela trava.
- Sintaxe dos dois arquivos PHP validada por parser compatível com PHP 8.1. O executor não possui PHP CLI.
- Inspeção da interface em navegador: modelo demonstrativo em fallback vetorial, isolamento de pré-moldados, menus e formatos GLB/STL, abertura do painel de mapa.
- MapLibre mantido na linha 5.24 usada pelo PosteGrid enviado. Integração por custom layer com profundidade 3D e transformação Mercator em metros.

## Limitações de verificação

O navegador remoto de teste informa GPU/WebGL desativado. Por isso a inspeção visual de renderização WebGL, corte e a manipulação do modelo sobre o mapa não puderam ser executadas nesse navegador. Picking, arraste, rotação e trava foram exercitados por testes de código, sem GPU. A aplicação oferece fallback vetorial para o estúdio e avisa quando o mapa 3D não pode iniciar.

Não houve conexão ao servidor, banco ou PMTiles de produção do PosteGrid. A API PHP teve validação de sintaxe e revisão de integração; persistência, isolamento de empresa e concorrência precisam de conferência na instalação real após upload. Não foi realizada instalação remota na hospedagem.

O arquivo original contém outros módulos que não foram alterados. O complemento não inclui configurações, segredos, dados de clientes ou arquivos de produção do pacote enviado.

## Verificação da atualização 1.0.2

- Três testes adicionais passaram: captura apenas após evento render e limpeza de listeners; espera por idle durante carregamento; mensagens para CORS, PNG vazio e timeout.
- Total: 10 testes de código aprovados.
- No navegador, conferidos painéis ocultos na abertura, botão Configurações nas duas vistas, manutenção de Mover/Rotacionar/Travar e o botão Salvar captura.
- O mapa não pode renderizar no navegador remoto sem WebGL2; a captura PNG com tiles e malha 3D precisa de conferência em navegador com GPU. Não foi gerada uma captura real de mapa nesse ambiente.

## Atualização do mapa do servidor — 1.0.2

- Lida a configuração pública atual em https://postegrid.com.br/mapa/config.js: HTTP 200 e bytes idênticos aos do ZIP enviado.
- Mesmo PMTiles, mesmas regras de estilo Protomaps e bibliotecas originais PMTiles.js/basemaps.js.
- Fonte PMTiles e proxy do PosteGrid retornaram HTTP 503 na verificação; nenhuma substituição de mapa foi implementada.
- Quatro testes adicionais cobrem estilo da fonte, relay fixo sem repasse de credenciais, limites de bytes, erros 503 e configuração publicada. Total: 14 testes.
- Ponte PHP conferida por parser PHP 8.1; execução na hospedagem ainda precisa ser verificada.
- A renderização real continua pendente em navegador com WebGL2 e com a fonte PMTiles disponível.

## Atualização 1.0.3 — 07/12/2026

- Build dos bundles do estúdio, complemento e Worker concluído.
- Os 14 testes existentes de DXF, geometria, exportação, implantação, captura e fonte do PosteGrid passaram.
- HTML conferido quanto à unicidade de identificadores. Interface compilada igual à versão entregue em public_html.
- No navegador: tela inicial aberta automaticamente, foco em Escolher arquivo, exemplo carregado somente por escolha explícita, painéis Camadas/Configurações abrem sob a barra e se recolhem ao trocar de painel.
- Importado o DXF de exemplo pelo seletor real: 14 entidades, 3 layers, 42 volumes gerados. Salvamento JSON acionado e download concluído.
- Na resolução de teste (1363 × 936), a barra ocupa 68 px; o visualizador ocupa toda a largura e os 868 px restantes, sem rolagem horizontal da página. Controles principais conferidos como descendentes da mesma barra.
- Na vista Mapa 3D, os comandos Mover/Rotacionar/Travar/Salvar captura aparecem na mesma barra e o painel de coordenadas abre pelo botão Configurações. Retorno à perspectiva e reabertura da página conferidos: a solicitação de arquivo reaparece.
- O navegador de teste não disponibiliza WebGL2. A inspeção do modelo usou o fallback vetorial existente. Renderização do mapa com tiles, sua navegação nativa na barra e captura real do mapa não puderam ser verificadas nesse navegador.
- O comportamento responsivo foi implementado com rolagem horizontal apenas na barra e limites de largura/altura dos painéis; não foi feita inspeção de navegador em outras resoluções nesta atualização.
- Não foi realizada instalação remota na hospedagem.
