# FP Silva Instalações Elétricas

Site institucional em Laravel para a FP Silva Instalações Elétricas, com páginas públicas editáveis e painel administrativo simples.

## Requisitos

- PHP 8.2 ou superior
- Composer
- MySQL em produção ou SQLite para desenvolvimento
- Extensões PHP comuns do Laravel habilitadas

## Estrutura

- `app/Models`: models do CMS (`CompanySetting`, `PageContent`, `Service`, `GalleryImage`, `Banner`, `BudgetRequest`)
- `app/Http/Controllers`: controllers públicos, login e painel administrativo
- `resources/views/site`: páginas públicas em Blade
- `resources/views/admin`: telas do painel
- `public/assets`: CSS e JavaScript sem framework pesado
- `storage/app/public`: uploads e imagens usadas pelo site
- `legacy`: exportação antiga preservada

## Instalação local

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Acesse:

```text
http://localhost:8000
http://localhost:8000/admin
```

## Configuração `.env`

Para SQLite local:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/caminho/absoluto/para/database/database.sqlite
```

Para MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fpsilva
DB_USERNAME=usuario
DB_PASSWORD=senha
```

Há um arquivo de referência para produção:

```bash
cp .env.production.example .env
php artisan key:generate
```

Em produção, preencha `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` com os dados do MySQL da hospedagem antes de rodar as migrations.

## Admin inicial

O seeder cria o usuário:

```text
E-mail: admin@fpsilvaeletrica.com.br
Senha: password
```

Altere a senha imediatamente em produção.

## Conteúdo inicial

O seeder cadastra dados da empresa, textos, serviços, banner e galeria. As imagens úteis do legado são copiadas para `storage/app/public/site` ao rodar:

```bash
php artisan db:seed
```

## Deploy em hospedagem compartilhada/HostGator

1. Envie os arquivos do projeto para uma pasta fora de `public_html`, quando possível.
2. Aponte o domínio para a pasta `public` do Laravel. Em hospedagens que não permitem isso, coloque o conteúdo de `public` em `public_html` e ajuste os caminhos de `../vendor/autoload.php` e `../bootstrap/app.php` no `index.php`.
3. Configure o `.env` com dados de produção e banco MySQL.
4. Rode ou solicite execução dos comandos:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

5. Garanta permissão de escrita em `storage` e `bootstrap/cache`.
6. Altere a senha do administrador inicial.

### Observações para MySQL/HostGator

- Crie o banco MySQL pelo cPanel.
- Crie um usuário MySQL e associe ao banco com todas as permissões.
- Use no `.env` o nome completo gerado pela hospedagem, normalmente no formato `usuario_banco` e `usuario_user`.
- Se o banco estiver no mesmo servidor, `DB_HOST=localhost` ou `127.0.0.1` costuma funcionar; use o host informado pelo provedor caso seja diferente.
- Rode `php artisan migrate --seed` apenas depois que o `.env` apontar para o MySQL correto.

## SEO

O site possui meta tags dinâmicas por página, Open Graph, Twitter Card, `robots.txt` e `sitemap.xml`.

## Tecnologias

- Laravel 12
- Blade
- CSS moderno puro
- SQLite em desenvolvimento
- MySQL recomendado em produção

## Créditos

Desenvolvimento e manutenção: Systex.
