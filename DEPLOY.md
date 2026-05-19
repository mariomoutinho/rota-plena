# DEPLOY — Infraestrutura local, GitHub e Hostinger

Documento operacional. Foca em **como rodar, versionar e publicar** este projeto.
Não altera conteúdo do site.

---

## 1. Rodar localmente

Stack: **PHP 8.3+** com servidor embutido, banco **SQLite** (já existe em
[database/rota_plena.sqlite](database/rota_plena.sqlite)).

### Comando

```bash
cd /home/mario/aline
php -S 127.0.0.1:8000 -t public public/index.php
```

### URL

Abrir no navegador: **http://127.0.0.1:8000/**

(Equivalente: `http://localhost:8000/`)

### Requisitos

- PHP 8.0+ instalado (já confirmado: PHP 8.3.6).
- Arquivo `.env` na raiz do projeto (já existe localmente; **não vai para o Git**).
- Banco SQLite em `database/rota_plena.sqlite` (já existe). Se for resetar,
  rodar `php database/install.php`.
- Porta 8000 livre. Para usar outra: trocar `8000` no comando.

### Parar o servidor

```bash
pkill -f 'php -S 127.0.0.1:8000'
```

---

## 2. Versionamento no GitHub

### Estado atual

- Git: **inicializado** na branch `main`.
- `.gitignore` configurado para ignorar `.env`, `*.sqlite`, `logs/`, `backups/`, IDEs.
- Remoto: **ainda não configurado** — passos abaixo.

### Passos manuais que VOCÊ precisa fazer agora

1. Criar repositório vazio no GitHub (sem README, sem .gitignore — já temos):
   https://github.com/new

2. No terminal local, conectar o remoto e empurrar o primeiro commit:

   ```bash
   cd /home/mario/aline
   git commit -m "chore: estrutura inicial + deploy Hostinger"
   git remote add origin git@github.com:<SEU_USUARIO>/<NOME_DO_REPO>.git
   git push -u origin main
   ```

   (Se preferir HTTPS: `https://github.com/<SEU_USUARIO>/<NOME_DO_REPO>.git`)

---

## 3. Deploy automático para a Hostinger

### Arquitetura escolhida

Subdomínio `painel.coletivopindorama.com.br` (ou nome equivalente que você
configurar na Hostinger). Layout no servidor:

```
/home/USUARIO_HOSTINGER/.../<app-dir>/
├── src/                        ← código da aplicação (fora da web)
├── config/
├── database/                   ← schema/migrações; .sqlite é criado no servidor
├── cli/
├── .env                        ← criado MANUALMENTE 1 vez (nunca deployado)
└── public_html/                ← raiz web do subdomínio
    ├── index.php
    ├── login.php / logout.php
    └── assets/
```

> **Por que assim:** `src/`, `.env` e o SQLite NÃO podem ficar dentro de
> `public_html`, pois ficariam acessíveis pela URL pública. Esta separação é o
> padrão seguro recomendado pela Hostinger para apps PHP custom.
>
> **Trunfo do código atual:** [public/index.php](public/index.php) usa
> `require __DIR__ . '/../src/bootstrap.php'`. Como `../src/` continua sendo
> uma pasta acima do diretório web no servidor, **nenhuma alteração de código
> é necessária** — basta refletir essa mesma estrutura.

### Workflow

Arquivo: [.github/workflows/deploy-hostinger.yml](.github/workflows/deploy-hostinger.yml)

- Dispara em todo `push` na branch `main`.
- Também pode rodar manualmente pela aba **Actions** → "Deploy para Hostinger" → "Run workflow".
- Usa **FTPS** (FTP sobre TLS) via [SamKirkland/FTP-Deploy-Action](https://github.com/SamKirkland/FTP-Deploy-Action).
- **Não apaga arquivos no servidor** (`dangerous-clean-slate: false`). Primeiro
  deploy é seguro: ele só adiciona/atualiza arquivos.
- Faz dois envios na mesma execução:
  1. Conteúdo de `public/` → `public_html/` do subdomínio.
  2. Demais pastas (`src/`, `config/`, `database/`, `cli/`) → pasta irmã da app, excluindo `.env`, logs e SQLite.

### Secrets a cadastrar no GitHub

Vá em **Settings → Secrets and variables → Actions → New repository secret**
e crie **exatamente estes 5 secrets**:

| Nome do Secret | Valor (de onde tirar) | Exemplo |
|---|---|---|
| `HOSTINGER_FTP_SERVER` | hPanel → Arquivos → "Conta FTP" → Hostname | `ftp.coletivopindorama.com.br` ou `145.79.x.x` |
| `HOSTINGER_FTP_USERNAME` | hPanel → Conta FTP → Usuário | `u123456789.painel` |
| `HOSTINGER_FTP_PASSWORD` | A senha definida nessa conta FTP | (senha) |
| `HOSTINGER_FTP_PUBLIC_DIR` | Caminho FTP **absoluto** até o `public_html` do subdomínio | `/domains/coletivopindorama.com.br/public_html/painel/` ou `/painel.coletivopindorama.com.br/public_html/` |
| `HOSTINGER_FTP_APP_DIR` | Caminho FTP **absoluto** até a pasta-mãe da app (acima do public_html acima) | `/domains/coletivopindorama.com.br/private/painel-app/` ou similar |

> **Como descobrir os caminhos exatos:** entrar no Gerenciador de Arquivos do
> hPanel, navegar até onde está o `public_html` do subdomínio, e copiar o
> caminho mostrado na barra de navegação. O `APP_DIR` é uma pasta **irmã** ou
> **pai** (acima) do `public_html` — recomendo criar `painel-app/` ao lado do
> `public_html` (no mesmo nível) para a estrutura `../src` continuar funcionando.

### Primeiro deploy — passo a passo

1. **Na Hostinger**, criar o subdomínio `painel.coletivopindorama.com.br`
   (hPanel → Domínios → Subdomínios). Anote a pasta `public_html` resultante.
2. Criar a pasta da app **fora** do `public_html` (no mesmo nível, ex.:
   `painel-app/`).
3. Subir manualmente **uma única vez** o arquivo `.env` para essa pasta
   da app, ajustando para produção (DB, ADMIN_PASSWORD, WHATSAPP, etc.).
   Esse arquivo **nunca** será enviado pelo workflow.
4. Cadastrar os 5 Secrets no GitHub (tabela acima).
5. Fazer o primeiro `git push` na `main` — ou disparar manualmente em
   **Actions → Deploy para Hostinger → Run workflow**.
6. Verificar a aba **Actions** no GitHub: o job deve concluir em ~1–3 min.
7. Abrir `https://painel.coletivopindorama.com.br/` no navegador.
   - Se aparecer "setup_required", rodar `php database/install.php` via SSH
     ou via cron job único no hPanel para criar as tabelas no servidor.

### Testar o workflow manualmente sem push

GitHub → aba **Actions** → workflow "Deploy para Hostinger" → botão **"Run workflow"** → branch `main` → **Run**.

---

## 4. Fluxo padrão para alterações futuras

A partir de agora, quando você pedir uma alteração no site, eu (Claude) devo,
ao final do trabalho:

1. **Revisar** o `git status` e o `git diff` das mudanças aplicadas.
2. **Criar commit** com mensagem clara, no padrão `tipo: descrição` (ex.:
   `fix: corrige link do menu`, `feat: adiciona página X`).
3. **Push** para `origin main`.
4. **Confirmar** que o workflow do GitHub Actions foi disparado (link da run).
5. **Acompanhar** o resultado do deploy e informar o status final.

Você não precisa pedir "commita e faz deploy" — isso já está combinado.
Se quiser ignorar o deploy automático em alguma mudança (ex.: refatoração
incompleta), basta avisar antes do commit.

---

## 5. Resumo rápido (cola)

| Item | Valor |
|---|---|
| Rodar local | `php -S 127.0.0.1:8000 -t public public/index.php` |
| URL local | http://127.0.0.1:8000/ |
| Branch principal | `main` |
| Remoto | a configurar (`git remote add origin …`) |
| Deploy | Push na `main` → GitHub Actions → FTPS Hostinger |
| Secrets | `HOSTINGER_FTP_SERVER`, `HOSTINGER_FTP_USERNAME`, `HOSTINGER_FTP_PASSWORD`, `HOSTINGER_FTP_PUBLIC_DIR`, `HOSTINGER_FTP_APP_DIR` |
| `.env` em produção | criado manualmente UMA vez no servidor |
