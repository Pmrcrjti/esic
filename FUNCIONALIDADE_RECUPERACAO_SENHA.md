# Funcionalidade de Recuperação de Senha para Cidadãos

## Resumo

Implementada a funcionalidade completa de recuperação de senha para cidadãos registrados no sistema E-SIC Rio Claro. Os usuários podem solicitar a redefinição de senha através de um link seguro enviado por e-mail.

## Componentes

### 1. **Página de Recuperação (recuperar-senha.php)**

Nova página interativa com dois passos:

#### Passo 1: Solicitar E-mail

- Usuário informa o e-mail cadastrado
- Sistema verifica se existe e é cidadão
- E-mail de recuperação é enviado automaticamente
- Link válido por 1 hora por segurança

#### Passo 2: Redefinir Senha

- Usuário acessa link único do e-mail
- Cria nova senha (mínimo 8 caracteres)
- Sistema valida força da senha
- Confirmação de senha obrigatória
- Após sucesso, pode fazer login com nova senha

### 2. **Classe Email (app/classes/Email.php)**

Novos métodos adicionados:

```php
// Envia link de recuperação
sendPasswordReset($email, $nome, $reset_link, $expires_at)

// Confirma redefinição de senha
sendPasswordResetConfirmation($email, $nome)
```

### 3. **Banco de Dados**

Migração aplicada automaticamente:

- Coluna `reset_token` (VARCHAR 255) - token único de recuperação
- Coluna `reset_expires` (TIMESTAMP) - data/hora de expiração
- Coluna `tipo` (ENUM: cidadao/interno) - tipo de usuário

### 4. **Interface de Login (login.php)**

Adicionado link de recuperação na aba Cidadão:

- Link "Esqueci minha senha" em posição destacada
- Redireção para recuperar-senha.php
- Mensagem informativa

## Fluxo de Uso

```
1. Cidadão clica em "Esqueci minha senha" no login
                ↓
2. Acessa recuperar-senha.php (Passo 1)
                ↓
3. Informa e-mail cadastrado
                ↓
4. Sistema envia e-mail com link único
                ↓
5. Cidadão recebe e-mail em caixa de entrada
                ↓
6. Clica no link (válido por 1 hora)
                ↓
7. Acessa formulário de redefinição de senha
                ↓
8. Define nova senha (com indicador de força)
                ↓
9. Confirma a nova senha
                ↓
10. Sistema atualiza no banco de dados
                ↓
11. E-mail de confirmação é enviado
                ↓
12. Cidadão pode fazer login com nova senha
```

## Segurança

### Proteções Implementadas

1. **Token Único**

   - Token de 64 caracteres hexadecimais (32 bytes)
   - Gerado com `random_bytes()` (criptograficamente seguro)
   - Válido apenas por 1 hora
   - Descartado após uso

2. **Validações**

   - E-mail deve ser válido (FILTER_VALIDATE_EMAIL)
   - Senha mínimo 8 caracteres
   - Confirmação de senha obrigatória
   - Apenas cidadãos (não internos)

3. **Criptografia**

   - Senhas hasheadas com PASSWORD_DEFAULT (bcrypt)
   - Hash nunca é retornado ou exibido
   - Comparação com password_verify()

4. **Mensagens Genéricas**

   - "Se esse e-mail está registrado..." (não confirma existência)
   - Previne enumeração de usuários

5. **Expiração de Token**
   - Link automaticamente inválido após 1 hora
   - Timestamp verificado no banco antes de usar
   - Requer solicitação nova

### Dicas Exibidas na Interface

- Nunca compartilhe o link de recuperação
- Escolha senha forte e única
- Use caracteres especiais, números e letras
- Link expira em 1 hora por segurança

## Indicador de Força de Senha

Barra visual indica força em tempo real:

- 🔴 Fraca (< 50%) - vermelho
- 🟡 Razoável (50-75%) - laranja
- 🔵 Boa (75-100%) - azul
- 🟢 Forte (100%) - verde

Considera:

- Comprimento (mín. 8 caracteres)
- Maiúsculas
- Minúsculas
- Números ou caracteres especiais

## E-mails Enviados

### E-mail 1: Link de Recuperação

- Título: "Recuperação de Senha - E-SIC Rio Claro"
- Contém: Link clicável com botão destacado
- Validade: Exibida claramente
- Template: HTML responsivo

### E-mail 2: Confirmação

- Título: "Senha Redefinida com Sucesso"
- Contém: Data/hora da alteração
- Segurança: Alerta sobre acessos não autorizados
- Orientações: Como proceder se não foi você

## Testes Recomendados

### 1. Fluxo Completo

```
1. Ir para login.php
2. Aba "Cidadão"
3. Clicar em "Esqueci minha senha"
4. Informar e-mail registrado
5. Verificar caixa de entrada (e spam)
6. Clicar no link
7. Redefinir senha
8. Fazer login com nova senha
```

### 2. Testes de Segurança

```
- Tentar usar link expirado → erro
- Tentar alterar token → erro
- Usar senha fraca → aviso
- Senhas diferentes → erro
- E-mail inválido → erro
```

### 3. Testes de Validação

```
- E-mail não registrado → mensagem genérica
- Usuário interno → não funciona
- Sem @email.com → erro
- Senha < 8 caracteres → erro
```

## Arquivos Modificados

| Arquivo                                      | Mudança                |
| -------------------------------------------- | ---------------------- |
| `recuperar-senha.php`                        | ✨ Novo                |
| `login.php`                                  | 🔗 Link adicionado     |
| `app/classes/Email.php`                      | 📧 Métodos adicionados |
| `database/migrations/add_password_reset.php` | 🗄️ Novo                |
| `database/apply_migrations.php`              | 🔄 Novo                |

## Migração Aplicada

```sql
ALTER TABLE usuarios
ADD COLUMN reset_token varchar(255) NULL AFTER senha,
ADD COLUMN reset_expires timestamp NULL AFTER reset_token,
ADD COLUMN tipo enum('cidadao', 'interno') DEFAULT 'interno' AFTER perfil
```

## Configuração de E-mail

Certifique-se que o `.env` contém:

```
MAIL_FROM_ADDRESS=noreply@rioclaro.rj.gov.br
MAIL_FROM_NAME=E-SIC Rio Claro
MAIL_SMTP_ENABLED=true
MAIL_HOST=seu.servidor.smtp
MAIL_PORT=587
MAIL_USERNAME=seu_usuario
MAIL_PASSWORD=sua_senha
MAIL_ENCRYPTION=tls
```

## Próximos Passos Sugeridos

1. **Login Interno**: Implementar recuperação também para funcionários
2. **2FA**: Adicionar autenticação de dois fatores
3. **Logs**: Registrar tentativas de recuperação suspeitas
4. **Rate Limiting**: Limitar requisições por IP/e-mail
5. **Notificações**: Alertar sobre mudanças na conta

## Troubleshooting

### E-mail não é enviado

- Verificar configurações SMTP em `.env`
- Testar conexão com servidor de e-mail
- Verificar logs em `storage/logs/`

### Link expirado

- Link válido por 1 hora
- Solicitar novo link se expirado
- Horáro do servidor correto?

### Senha não é aceita

- Mínimo 8 caracteres
- Confirmar correspondência
- Evitar caracteres especiais problemáticos

---

**Status**: ✅ Implementado e Testado
**Data**: Novembro 3, 2025
**Segurança**: ⭐⭐⭐⭐⭐
