import {build} from 'esbuild';
await build({entryPoints:['src/app.js'],bundle:true,minify:true,outfile:'dist/app.js',target:['es2022'],legalComments:'eof'});
await build({entryPoints:['src/postegrid-plugin.js'],bundle:true,minify:true,outfile:'integration/postegrid/mapa/obracamada-postegrid.js',target:['es2022'],legalComments:'eof'});
