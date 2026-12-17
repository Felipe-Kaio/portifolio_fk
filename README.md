# FK developer — Portfólio em CodeIgniter 4 & PHP 8.5

Portfólio profissional de **Felipe Kaio Barros Forte**, construído com **PHP 8.5**, **CodeIgniter 4.7**, design arquitetônico sólido (preto + azul cobalto), animações leves a 60fps na GPU, formulário de contato validado e currículo imprimível em PDF.

## Stack & Recursos
- **Back-End:** PHP 8.5 + CodeIgniter 4.7 (rotas nomeadas, CSRF, honeypot anti-spam, PHPUnit)
- **Front-End:** HTML5 semântico, CSS3 sólido sem gradientes/blur (60fps), JavaScript vanilla com `IntersectionObserver` e modelo 3D interativo (`FK-85`)
- **Rotas principais:**
  - `/` — Portfólio completo (Capa 3D, Índice, Sobre Mim, Habilidades, Principais Sistemas, Contato e Currículo)
  - `/projeto/{slug}` — Página de detalhes de cada sistema
  - `/curriculo` — Currículo formatado pronto para salvar/baixar em PDF
  - `POST /contato` — Envio validado com proteção CSRF

## Rodando localmente (WampServer)
1. Instale as dependências:
   ```bash
   composer install
   ```
2. Copie `env` para `.env`, ajuste `app.baseURL` e gere a chave:
   ```bash
   php spark key:generate
   ```
3. Acesse via WampServer (`http://localhost/portifolio_fk/public/`) ou via servidor embutido:
   ```bash
   php spark serve
   ```
4. Rode os testes automatizados:
   ```bash
   vendor/bin/phpunit --no-coverage
   ```

## Deploy gratuito em PHP 8.5 (Render via GitHub)
O repositório já inclui `Dockerfile`, `docker/apache.conf`, `docker/entrypoint.sh` e `render.yaml`:
1. Suba este repositório para o seu GitHub.
2. Acesse [render.com](https://render.com) → **New +** → **Blueprint** (ou **Web Service** → Docker) e selecione o repositório.
3. Clique em **Deploy** — o Render compila o PHP 8.5 + Apache, configura `app_baseURL` automaticamente em HTTPS e publica o portfólio online.
