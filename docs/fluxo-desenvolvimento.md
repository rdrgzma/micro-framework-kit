# Fluxo de Desenvolvimento do Micro-Framework

Este micro-framework foi desenhado para ser simples, rápido e modular. Segue abaixo o fluxo recomendado para criar novas funcionalidades.

## 1. Estrutura de Arquivos
- **`/public`**: Contém o `index.php` (roteador) e assets estáticos (CSS/JS).
- **`/includes`**: Lógica core (BD, Autenticação, Funções globais).
- **`/pages`**: Onde as telas reais residem. Separadas por contexto:
    - `site/`: Páginas públicas (home, sobre, contato).
    - `admin/`: Painel administrativo.
    - `auth/`: Login e Recuperação de senha.

## 2. Criando uma Nova Página
Para criar uma nova página (ex: "Serviços"):
1. Crie o arquivo `pages/site/servicos.php`.
2. Acesse via URL: `?page=servicos` (ou apenas `/servicos` se o `.htaccess` estiver ativo).
3. O roteador incluirá automaticamente o `header.php` e `footer.php` se `$layout = true`.

## 3. Roteamento Administrativo
Para páginas administrativas:
1. Crie o arquivo em `pages/admin/dashboard.php`.
2. Acesse via `?page=admin/dashboard`.
3. Certifique-se de adicionar a verificação de permissão no topo do arquivo ou no roteador central.

## 4. Banco de Dados
- Utilize a variável `$pdo` definida em `includes/db.php`.
- O framework já vem configurado para usar **SQLite** por padrão, facilitando o início rápido sem necessidade de configurar um servidor MySQL/PostgreSQL imediatamente.

## 5. Upload de Arquivos
O framework possui uma helper de upload seguro em `includes/functions.php`.
- **Destino**: Todos os arquivos são salvos em `public/uploads/`.
- **Segurança**: 
    - Os arquivos são renomeados para nomes únicos.
    - Validação de extensões e Mime-Types.
    - O diretório possui um `.htaccess` que bloqueia a execução de scripts PHP e outros arquivos perigosos.
- **Uso**: 
    `$nome_final = uploadFile($_FILES['campo'], 'subpasta/');`

## 6. CSS e UI
O kit utiliza **Tailwind CSS** via CDN para prototipação instantânea.
Estilos customizados devem ser adicionados em `public/assets/css/style.css` ou na tag `<style>` do `header.php`.
