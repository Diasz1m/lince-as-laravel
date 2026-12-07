# Exercício: licenças ambientais em Laravel

Estes arquivos são uma implementação para integrar a um **projeto Laravel novo**, não uma instalação completa do framework. O exercício usa Eloquent, migrations, validação, autenticação Sanctum e teste de integração com PHPUnit. A associação é simplificada: cada usuário pertence a uma empresa.

## Preparação

Instale PHP e Composer conforme os requisitos da versão do Laravel escolhida, incluindo as extensões SQLite e PDO SQLite. Depois, em um terminal, crie um projeto novo e instale as rotas de API e o Sanctum:

```bash
composer create-project laravel/laravel estudo-licencas
cd estudo-licencas
php artisan install:api
```

Copie os arquivos das pastas `app`, `database/migrations`, `routes` e `tests` deste exercício para os caminhos correspondentes do projeto criado. O arquivo `routes/api.php` do exercício substitui o arquivo gerado; faça isso somente em um projeto novo. No `app/Models/User.php`, adicione `use Laravel\Sanctum\HasApiTokens;` junto aos imports e inclua `HasApiTokens` nos traits da classe `User` (por exemplo, `use HasApiTokens, HasFactory, Notifiable;`).

Configure SQLite no `.env`, crie o arquivo do banco se necessário e execute:

```bash
php artisan migrate
php artisan test --filter=LicencaTest
php artisan serve
```

Para testar manualmente é preciso criar uma empresa, associar um usuário a ela e emitir um token Sanctum para esse usuário, por exemplo usando `php artisan tinker` **apenas no ambiente local**:

```php
$empresa = \App\Models\Empresa::create(['nome' => 'Empresa A']);
$usuario = \App\Models\User::factory()->create();
$usuario->forceFill(['empresa_id' => $empresa->id])->save();
$token = $usuario->createToken('estudo')->plainTextToken;
$token;
```

Copie o token exibido para `TOKEN` no terminal e faça requisições:

```bash
curl -X POST http://127.0.0.1:8000/api/licencas \
  -H "Authorization: Bearer $TOKEN" -H 'Accept: application/json' -H 'Content-Type: application/json' \
  -d '{"numero":"LP-01","orgao":"IBAMA","validade":"2027-12-31"}'
curl http://127.0.0.1:8000/api/licencas -H "Authorization: Bearer $TOKEN" -H 'Accept: application/json'
curl -X PUT http://127.0.0.1:8000/api/licencas/1 \
  -H "Authorization: Bearer $TOKEN" -H 'Accept: application/json' -H 'Content-Type: application/json' \
  -d '{"numero":"LP-01","orgao":"Órgão estadual","validade":"2028-12-31"}'
```

`PUT` exige os três campos. O número é único por empresa. A coluna `empresa_id` do usuário é anulável para não quebrar a migration padrão de usuários; um usuário sem empresa recebe 404 ao acessar licenças.

## Isolamento no SaaS

O middleware autentica o usuário; o controller obtém sua empresa no servidor e usa a relação `licencas()` para listar, criar e localizar registros para atualização. Enviar `empresa_id` é proibido. Buscar a licença dentro da relação retorna 404 também para licenças de outra empresa. A chave estrangeira e o índice único composto reforçam a integridade no banco. A validação de unicidade pode sofrer uma corrida entre requisições simultâneas: o índice protege os dados, mas um sistema de produção deve traduzir a violação de banco em uma resposta de conflito adequada.

O teste cobre fluxo, validação, usuário não autenticado e tentativa de acesso entre empresas. `actingAs` simula a autenticação e não testa a emissão nem a validação de tokens Sanctum. Para produção, implemente cadastro seguro, verificação de vínculo e permissões por usuário, gerenciamento e revogação de tokens, HTTPS e cobertura de isolamento em todas as operações; considere segurança por linha no banco como proteção adicional.

## Roteiro de 1h30

1. **20 min:** desenhe os relacionamentos `User → Empresa → Licença` e examine as migrations.
2. **30 min:** implemente criação e listagem, passando pela validação e pelas relações Eloquent.
3. **20 min:** implemente atualização e explique por que a busca parte da empresa autenticada.
4. **20 min:** rode o teste e acrescente um caso para um usuário sem empresa.

Referências: [Laravel — autenticação Sanctum](https://laravel.com/docs/13.x/sanctum), [testes de banco](https://laravel.com/docs/13.x/database-testing).
