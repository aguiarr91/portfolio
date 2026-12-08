# Regras de Workflow — site.aguiarr (aguiarr.com)

## Deploy Contínuo (Vercel + GitHub)

Ao concluir **qualquer** tarefa de desenvolvimento, ajuste visual, atualização de conteúdo ou refatoração neste repositório, o agente deve executar obrigatoriamente o ciclo completo abaixo antes de encerrar a resposta:

1. **Validar o build de produção:**
   ```bash
   npm run build
   ```
   Confirmar que não há erros de compilação, tipagem ou rotas quebradas no Astro antes de versionar qualquer alteração.

2. **Versionar e publicar na branch principal (`main`):**
   ```bash
   git status
   git add .
   git commit -m "<tipo>: <mensagem descritiva em português seguindo Conventional Commits>"
   git push
   ```
   - Utilize prefixos do padrão **Conventional Commits** (`feat:`, `fix:`, `style:`, `refactor:`, `content:`, `chore:`, `docs:`).
   - O `git push` para a branch `main` dispara automaticamente o deploy de produção na **Vercel** (`https://aguiarr.com`).
   - Nunca versionar credenciais locais (ex.: `public/api/config.php`, `.env`).
