# Manual de Atualização do Sistema E-SIC
# Data: 21/10/2025

## SITUAÇÃO ATUAL
- Sistema local atualizado e funcionando
- Pacote criado: esic_completo_20251021_105957.zip (3.51 MB)
- Script de instalação: instalar.sh

## PASSO 1: TRANSFERIR ARQUIVOS
Execute os comandos abaixo um por vez, digitando a senha "123456789" quando solicitado:

```bash
scp instalar.sh dalmo@rioclaro.rj.gov.br:/tmp/
scp esic_completo_20251021_105957.zip dalmo@rioclaro.rj.gov.br:/tmp/
```

## PASSO 2: CONECTAR AO SERVIDOR
```bash
ssh dalmo@rioclaro.rj.gov.br
```
Senha: 123456789

## PASSO 3: EXECUTAR INSTALAÇÃO NO SERVIDOR
```bash
# Verificar se os arquivos foram transferidos
ls -la /tmp/instalar.sh
ls -la /tmp/esic_completo_20251021_105957.zip

# Dar permissão de execução ao script
chmod +x /tmp/instalar.sh

# Executar a instalação
bash /tmp/instalar.sh
```

## PASSO 4: VERIFICAR FUNCIONAMENTO
Após a instalação, teste o sistema em:
https://rioclaro.rj.gov.br/esic

## O QUE O SCRIPT FAZ:
1. Cria backup do sistema atual em /tmp/esic-backup-[timestamp]
2. Preserva arquivos importantes (.env, uploads)
3. Para o serviço LiteSpeed
4. Remove sistema antigo
5. Instala novo sistema
6. Restaura configurações preservadas
7. Ajusta permissões
8. Reinicia LiteSpeed
9. Remove arquivos temporários

## EM CASO DE PROBLEMAS:
```bash
# Verificar status do LiteSpeed
sudo systemctl status litespeed

# Ver logs
sudo tail -f /var/log/litespeed/error.log

# Restaurar backup (se necessário)
BACKUP_DIR=$(ls -td /tmp/esic-backup-* | head -1)
sudo cp -r $BACKUP_DIR/* /var/www/html/esic/
sudo systemctl restart litespeed
```

## ARQUIVOS IMPORTANTES:
- /var/www/html/esic/ - Diretório principal do sistema
- /tmp/esic-backup-* - Backups automáticos
- /var/log/litespeed/ - Logs do servidor web

## CONTATO:
Em caso de dúvidas ou problemas, documente o erro e o contexto.
