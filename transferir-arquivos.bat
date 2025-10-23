@echo off
echo === TRANSFERENCIA DE ARQUIVOS PARA SERVIDOR ===
echo.
echo IMPORTANTE: Quando solicitado, digite a senha: 123456789
echo.

echo 1. Transferindo script de instalacao...
scp -o StrictHostKeyChecking=no instalar.sh dalmo@rioclaro.rj.gov.br:/tmp/

echo.
echo 2. Transferindo pacote do sistema...
scp -o StrictHostKeyChecking=no esic_completo_20251021_105957.zip dalmo@rioclaro.rj.gov.br:/tmp/

echo.
echo === PROXIMOS PASSOS ===
echo 1. Conecte-se ao servidor:
echo    ssh dalmo@rioclaro.rj.gov.br
echo.
echo 2. Execute o script de instalacao:
echo    chmod +x /tmp/instalar.sh
echo    bash /tmp/instalar.sh
echo.
echo 3. Teste o sistema:
echo    https://rioclaro.rj.gov.br/esic
echo.
pause
