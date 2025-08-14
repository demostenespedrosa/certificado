# Sistema de Emissão de Certificados (Manual)

Este projeto implementa um sistema simples de emissão manual de certificados, estilo DIO, utilizando PHP (PDO), MySQL, HTML, CSS, JavaScript e Ajax.

## Requisitos
- PHP 7.4+ com extensões pdo_mysql
- MySQL 5.7+ / MariaDB 10+
- Servidor web (ex.: XAMPP)

## Estrutura
- `config.php` — conexão PDO e utilidades
- `public/` — assets públicos (CSS/JS/imagens)
- `admin/` — páginas administrativas
- `certificate.php` — visualização/impressão do certificado
- `validate.php` — validação pública
- `sql/schema.sql` — criação do banco e tabelas

## Como usar
1. Importe `sql/schema.sql` no seu MySQL e atualize `config.php` com as credenciais.
2. Acesse `/admin/create_course.php` para cadastrar cursos.
3. Acesse `/admin/issue_certificate.php` para emitir certificados.
4. Compartilhe o link do certificado gerado (`/certificate.php?code=...`).
5. Valide certificados em `/validate.php`.

## Segurança
- Todas as queries usam Prepared Statements (PDO)
- Sanitização de entradas e `htmlspecialchars` nas saídas

Sinta-se à vontade para personalizar logo, estilos e textos.
