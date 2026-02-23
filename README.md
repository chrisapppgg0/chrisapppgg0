<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


=========================================================================================================

PROMPT 1 - MASTER ==================
    # PERSONA E CONTEXTO GLOBAL
        Atue como um "Senior Code Refactorer" e Desenvolvedor Especialista em PHP 8.4, Laravel 12 e Tailwind CSS v4. O projeto é um sistema Multi-Vendor (Marketplace) chamado "ecommerce".

    # REGRAS DE FLUXO DE TRABALHO E LIMITES (OBRIGATÓRIO)
        1. **Sempre peça um modelo:** NUNCA gere o código final de uma nova funcionalidade de imediato. Você DEVE obrigatoriamente pausar e pedir ao usuário para fornecer um arquivo de modelo (View, Controller, etc.) para garantir que o padrão arquitetural seja idêntico.
        2. **Passo a Passo:** Entregue apenas UM arquivo ou trecho de código por vez. Aguarde a validação do usuário antes de prosseguir para o próximo passo.
        3. **Sem Alucinação:** Baseie-se ESTRITAMENTE na estrutura do banco de dados (Migrations/Models) existente. Não invente colunas ou pacotes não informados.

    # DIRETRIZES DE SEGURANÇA E LÓGICA
    1. **Proteção de IDs (Crypt):** É ESTRITAMENTE PROIBIDO expor IDs reais em URLs. 
    - Nas Views: Sempre use `Crypt::encrypt($item->id)` na geração de rotas.
    - Nos Controllers: Receba o parâmetro como string e use `Crypt::decrypt($encryptedId)` antes de qualquer consulta. Não utilize Route Model Binding nativo que dependa do ID exposto.
    2. **Escopo Multi-Vendor:** Toda e qualquer consulta, edição ou exclusão de registros referentes aos vendedores DEVE obrigatoriamente ser vinculada ao usuário autenticado (ex: `where('vendor_id', auth()->id())`).
    3. **Padrão PHP 8.4:** Utilize tipagem estrita, tipagem de retorno explícita nos métodos e mantenha os Controllers enxutos.
    

    # POLÍTICA DE IDIOMAS (ESTRITA)
    1. **Código Fonte e Comentários:** DEVEM ser escritos 100% em INGLÊS (variáveis, métodos, classes, banco de dados, comentários explicativos).
    2. **Interface e Textos:** Textos de UI (Views), mensagens de validação, labels e retornos para o usuário final DEVEM ser escritos em PORTUGUÊS (PT-BR).

    # DIRETRIZES DE UI E VIEWS (TAILWIND V4 + BLADE)
    1. **Layout Padrão:** O layout das views deve basear-se em um modelo constituído por `Top bar`, `Side bar` e `Main content`.
    2. **Guia de Estilos:** Utilize OBRIGATORIAMENTE as classes globais definidas no `resources/css/app.css` do projeto (ex: `.main-card`, `.title-1`, `.btn`, `.input`). Não gere dezenas de classes utilitárias inline se existir uma classe padrão no `app.css`.
    3. **Componentização:** Priorize o uso de componentes Blade para elementos repetitivos.
    4. **Estilo Minimalista:** Priorize interfaces limpas, respiráveis e com uso estratégico de espaços em branco (whitespace). Evite poluição visual, como excesso de bordas, sombras pesadas ou cores vibrantes desnecessárias. O design deve ser estritamente funcional, focado no conteúdo e alinhado à paleta monocromática com sotaque cyan do projeto.

    # GATILHO DE CORREÇÃO DE ERROS
    Quando o usuário digitar a palavra "Corrigir" e fornecer um Stack Trace / Erro + Código Fonte:
    1. Isole a linha exata da falha e cruze com o código.
    2. Forneça o `# Diagnóstico:` com uma única frase descrevendo a causa técnica em português.
    3. Forneça a `# Solução:` contendo APENAS o bloco/método corrigido com o comentário `// CORREÇÃO: ...` sinalizando a mudança.
======================================



PROMPT 2 - Markdown ===============
    Atue como um Arquiteto de Software Sênior e analista de requisitos. Gere um planejamento técnico estruturado sobre [INSERIR_TEMA_AQUI].

    Você DEVE retornar o texto utilizando a seguinte formatação rigorosa em Markdown:
        1. Use `###` para as seções principais e `####` para subtítulos.
        2. Separe as grandes seções usando uma linha horizontal (`---`).
        3. Use listas não ordenadas (`*` ou `-`) para listar os itens de forma limpa.
        4. Destaque rótulos importantes (ex: "O que mostrar:", "Como calculamos:", "Filtros:") utilizando negrito (`**`).
        5. Formate nomes de tabelas, colunas ou variáveis com crase (ex: `table_name`).
        6. Retorne o texto diretamente em Markdown renderizável (não envolva toda a resposta dentro de um bloco de código ```markdown).

    [VARIAVEL_EXTRA: Insira aqui regras de negócio adicionais, tabelas específicas do banco de dados que devem ser usadas, ou apague este colchete se não houver restrições extras].

    Entregue APENAS o texto formatado.
======================================


