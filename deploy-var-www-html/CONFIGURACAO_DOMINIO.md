# CONFIGURAÇÃO .HTACCESS - DOMÍNIO vs SUBDIRETÓRIO

## 🎯 DIFERENÇAS IMPORTANTES

### 📁 **Cenário 1: Subdiretório `/esic/`**
**URL:** `rioclaro.rj.gov.br/esic`
**Diretório servidor:** `/var/www/html/esic/`
**Arquivo:** `.htaccess-litespeed` (já atualizado)

```apache
RewriteBase /esic/
```

### 🌐 **Cenário 2: Raiz do domínio**
**URL:** `rioclaro.rj.gov.br`
**Diretório servidor:** `/var/www/html/`
**Arquivo:** `.htaccess-litespeed-raiz`

```apache
RewriteBase /
```

## 🔧 COMO ESCOLHER O ARQUIVO CORRETO

### ✅ **Para rioclaro.rj.gov.br/esic (Subdiretório)**
```bash
# No servidor, usar:
cp .htaccess-litespeed .htaccess
```

### ✅ **Para rioclaro.rj.gov.br (Raiz)**
```bash
# No servidor, usar:
cp .htaccess-litespeed-raiz .htaccess
```

## 📋 CHECKLIST DE CONFIGURAÇÃO

### Antes do Deploy:
- [ ] Confirmar URL final: `rioclaro.rj.gov.br/esic` ou `rioclaro.rj.gov.br`
- [ ] Verificar diretório no servidor: `/var/www/html/esic/` ou `/var/www/html/`
- [ ] Escolher arquivo .htaccess correto

### Durante o Deploy:
- [ ] Upload dos arquivos no diretório correto
- [ ] Copiar .htaccess apropriado
- [ ] Testar URLs de navegação

### Testes Necessários:
- [ ] Página inicial carrega: `https://rioclaro.rj.gov.br/esic`
- [ ] Login funciona: `https://rioclaro.rj.gov.br/esic/login`
- [ ] URLs limpas: `https://rioclaro.rj.gov.br/esic/dashboard`
- [ ] Redirect HTTPS funcionando
- [ ] Arquivos protegidos (teste: `/config/`, `/.env`)

## 🚨 PROBLEMAS COMUNS

### **RewriteBase incorreto:**
```
Erro: URLs quebradas, 404 em navegação
Solução: Verificar se RewriteBase corresponde ao caminho real
```

### **Diretório errado:**
```
Erro: Site não carrega
Solução: Confirmar path no servidor corresponde à URL
```

### **Permissões:**
```
Erro: 403 Forbidden
Solução: chmod 755 no diretório principal
```

## 📝 COMANDOS PARA TESTAR

```bash
# Testar URL principal
curl -I https://rioclaro.rj.gov.br/esic

# Testar redirect HTTPS
curl -I http://rioclaro.rj.gov.br/esic

# Testar página de login
curl -I https://rioclaro.rj.gov.br/esic/login

# Testar proteção de arquivos
curl -I https://rioclaro.rj.gov.br/esic/.env
# Deve retornar: 403 Forbidden
```

## 🎯 CONFIGURAÇÃO CONFIRMADA

Para **rioclaro.rj.gov.br/esic**:
- ✅ Usar: `.htaccess-litespeed`
- ✅ RewriteBase: `/esic/`
- ✅ Diretório: `/var/www/html/esic/`

## 📦 PACOTE ATUALIZADO

O pacote `esic_litespeed_134954.zip` já inclui:
- `.htaccess-litespeed` (para /esic/)
- `.htaccess-litespeed-raiz` (para raiz)
- Guias de configuração

**Use o arquivo correto baseado na URL final!** 🎯
