# DESIGN SYSTEM — aguiarr.com (Brand Book v4.0)

## 1. Direção Visual & Superfícies (Sistema Híbrido)
- **Header & Âncoras:** Grafite Carvão (`#18181B`) com texto claro (`#FAFAFA`).
- **Área de Leitura (Canvas):** Papel Quente (`#FAF9F6`) com texto principal (`#18181B`) e secundário (`#52525B`).
- **Cards & Blocos Elevados:** Branco Puro (`#FFFFFF`) com borda sólida `1px solid #E4E4E7` (sem sombras pesadas).
- **Largura Máxima:** `960px` para páginas de hub/currículo e `680px` para leitura de artigos no blog.

## 2. Tema Neutro & Os 3 Pilares Cromáticos (Dinâmico via `data-theme`)
Cada seção aplica sua cor de destaque no segundo **`r`** do logotipo (`aguiar` + `r` destacado + `.` branco), nos indicadores de navegação ativa, links ativos, bordas de destaque e badges:
0. **Neutro (`neutro` — Home `/` e listagem geral do Blog `/blog/`):**
   - Claro (sobre `#FAF9F6`): `#18181B` (Grafite Carvão)
   - Escuro (sobre `#18181B`): `#FAFAFA` (Branco Gelo)
   - Badge Soft: `#E4E4E7`
1. **Profissional (`profissional` — Currículo `/cv/` e posts profissionais):**
   - Claro (sobre `#FAF9F6`): `#D97706` (Âmbar Queimado)
   - Escuro (sobre `#18181B`): `#F59E0B` (Âmbar Luminoso)
   - Badge Soft: `#FEF3C7`
2. **Acadêmico (`academico` — `/academico/` e posts acadêmicos):**
   - Claro (sobre `#FAF9F6`): `#0D9488` (Verde Petróleo)
   - Escuro (sobre `#18181B`): `#2DD4BF` (Ciano Claro)
   - Badge Soft: `#CCFBF1`
3. **Hobbies (`hobbies` — `/hobbies/` e posts de hobbies):**
   - Claro (sobre `#FAF9F6`): `#DB2777` (Magenta Elétrico)
   - Escuro (sobre `#18181B`): `#EC4899` (Pink Neon)
   - Badge Soft: `#FCE7F3`

## 3. Tipografia & Wordmark (Google Fonts)
- **Títulos (H1–H3):** `Plus Jakarta Sans` (600, 700)
- **Corpo de Texto:** `Inter` (400, 500, 600)
- **Logotipo, Datas, Tags e Código:** `JetBrains Mono` (400, 500, 700)
- **Wordmark (Opção B):** `aguiarr.` em `JetBrains Mono Bold` em texto puro (`<span>aguiar</span><span style="color: var(--accent-dark);">r</span><span>.</span>`), onde `aguiar` e o `.` final ficam sempre em `#FAFAFA` e apenas o segundo **`r`** recebe `var(--accent-dark)` (ficando branco na Home neutra).
- **Favicon (`public/favicon.svg`):** Fundo `#18181B`, borda `#27272A` e monograma `r.` em `JetBrains Mono Bold` (`r` em `#F59E0B` e `.` em `#FAFAFA`).

## 4. Regras de Infraestrutura (HostGator Static)
- `astro.config.mjs` deve usar `output: 'static'`, `site: 'https://aguiarr.com'` e `trailingSlash: 'always'`.
- Incluir `public/.htaccess` para redirecionamento HTTPS e suporte a rotas estáticas no Apache.
