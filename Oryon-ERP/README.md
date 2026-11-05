# Oryon ERP

Pacote inicial do projeto Oryon ERP. Atualmente, o conteúdo implementado é a tela de login do frontend, feita em HTML, CSS e JavaScript puro.

## Estrutura

- `frontend/login/` — tela de login e imagens/favicon da marca; o HTML e o JavaScript originais foram preservados.
- `frontend/styles/` — variáveis e estilos base reutilizáveis para páginas futuras.
- `backend/` — reservado para API e autenticação futuras; ainda não há código de servidor.
- `database/` — reservado para modelo e migrações; ainda não há schema nem banco configurado.
- `documentation/` — orientação para instalação, evolução e GitHub.
- `tests/` — reservado para testes; nenhum teste automatizado foi fornecido.

Cada área tem um arquivo `README.txt` explicando seu conteúdo e estado atual.

O CSS do login usa `frontend/login/styles.css` como ponto de entrada. Esse arquivo carrega a base compartilhada e `frontend/login/login.css`, que mantém os seletores isolados na tela de login. A antiga pasta `frontend/cadastros/` foi removida. O HTML original do login ainda contém o link de criação de conta que apontava para a página removida.

## Abrir a tela de login

1. Extraia o ZIP para uma pasta no computador.
2. Abra `frontend/login/index.html` com dois cliques, ou abra essa pasta no VS Code e use uma extensão como Live Server.
3. A tela valida campos no navegador. Ela não autentica usuários, não envia credenciais a um servidor e não consulta banco de dados.

Não há instalação de dependências para esta etapa estática.

## Próximas etapas sugeridas

Backend, autenticação segura, banco de dados, recuperação de senha e testes ainda precisam ser implementados. Antes de usar dados reais, implemente e revise essas partes e configure segredos fora do código.

## Git e GitHub para iniciantes

1. Instale o Git e crie um repositório vazio no GitHub.
2. Extraia o ZIP e abra a pasta `Oryon-ERP` no terminal.
3. Execute `git init` para iniciar o histórico local.
4. Execute `git add .` e `git commit -m "Projeto inicial Oryon ERP"`.
5. Copie do GitHub a URL do repositório e execute `git remote add origin URL_DO_REPOSITORIO`.
6. Execute `git branch -M main` e `git push -u origin main`.

Revise o que será enviado antes de cada publicação. O `.gitignore` exclui arquivos locais e sensíveis comuns, mas não substitui essa revisão. Nunca inclua senhas, tokens, chaves privadas, arquivos `.env` ou dados reais de clientes.

## Configurações

Este pacote não contém credenciais. SMTP e banco de dados não estão configurados; não existe backend nesta etapa.
