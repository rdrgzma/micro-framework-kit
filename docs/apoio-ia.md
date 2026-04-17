# Guia de Apoio para IA no Desenvolvimento

Este documento fornece instruções e contextos que você pode enviar para uma IA (como ChatGPT, Claude ou Gemini) para acelerar o desenvolvimento neste projeto.

## 1. Contexto Estrutural para a IA
Sempre que pedir código para a IA, forneça este contexto inicial:
> "Estou usando um micro-framework PHP personalizado. O roteamento funciona via `?page=nome_da_pagina`, que busca arquivos PHP na pasta `pages/`. Tenho um objeto PDO global chamado `$pdo` definido em `includes/db.php` e os layouts `header.php` e `footer.php` são incluídos automaticamente pelo roteador central `public/index.php`."

## 2. Exemplos de Prompts Úteis

### Criar um CRUD de usuários:
> "Com base no meu micro-framework (contexto acima), crie uma tabela em SQLite para `usuarios` e uma página administrativa em `pages/admin/usuarios.php` que liste esses usuários usando Tailwind CSS para o estilo."

### Adicionar Autenticação:
> "Crie a lógica de processamento de login em PHP para o arquivo `pages/auth/login.php`. Verifique a senha usando `password_verify` e inicie a sessão do usuário salvando o ID."

### Criar Componentes Visuais:
> "Gere um componente de card premium usando Tailwind CSS para exibir estatísticas no dashboard administrativo, seguindo o padrão de design escuro com vidromorfismo (glassmorphism)."

## 3. Melhores Práticas com IA
1. **Peça Explicações**: Sempre pergunte "Por que você escolheu essa abordagem?" para aprender o core do framework.
2. **Refatoração**: Envie um código existente e peça: "Refatore este código para torná-lo mais seguro contra SQL Injection usando Prepared Statements do PDO."
3. **Debug**: Cole o erro do PHP e o arquivo relevante: "Estou recebendo o erro [ERRO] na linha [X]. Como posso corrigir?"
