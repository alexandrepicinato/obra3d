# ObraCamada 3D 1.0.3

## Instalar a atualização

1. Extraia o ZIP.
2. Envie o conteúdo de public_html para a pasta public_html da hospedagem, mantendo o caminho obracamada3d/.
3. Substitua os arquivos solicitados e atualize com Ctrl+F5.

Se o aplicativo foi instalado em outro caminho, envie app.js, style.css e index.html para a pasta que contém a versão atual.

## O que mudou

- Todos os comandos principais em uma barra superior.
- Camadas e configurações abrem sob a barra, sem ocupar uma lateral permanente.
- A tela inicial pede DXF ASCII ou JSON; o modelo de exemplo é opcional.
- Comandos do mapa, mover, girar, travar e captura mantidos na barra.
- No celular, deslize a barra horizontalmente.

Os controles do modelo ficam disponíveis após abrir o arquivo. DWG precisa ser exportado como DXF no CAD. Não é necessária migração de banco.

Validação: build e 14 testes aprovados; importação DXF, geração de 42 volumes e download JSON conferidos no navegador. A renderização do mapa depende de WebGL2 e não pôde ser conferida no navegador de teste.
