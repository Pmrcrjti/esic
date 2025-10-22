@echo off
REM Script de teste para a API de autenticação JWT
REM Uso: testar-jwt-api.bat

echo ========================================
echo Teste da API de Autenticacao JWT
echo ========================================
echo.

REM Configuracao
set API_URL=http://localhost/esic/api/auth.php
set EMAIL=admin@esic.local
set SENHA=admin123

echo [1/4] Testando endpoint de LOGIN...
echo.

curl -X POST "%API_URL%?action=login" ^
  -H "Content-Type: application/json" ^
  -d "{\"email\": \"%EMAIL%\", \"senha\": \"%SENHA%\"}" ^
  -s -w "\n\nHTTP Status: %%{http_code}\n\n"

echo.
echo ========================================
echo.
echo [2/4] Para testar VERIFY, copie o access_token acima e execute:
echo curl -X POST "%API_URL%?action=verify" -H "Authorization: Bearer SEU_TOKEN_AQUI"
echo.

echo [3/4] Para testar REFRESH, copie o refresh_token e execute:
echo curl -X POST "%API_URL%?action=refresh" -H "Content-Type: application/json" -d "{\"refresh_token\": \"SEU_REFRESH_TOKEN_AQUI\"}"
echo.

echo [4/4] Para testar LOGOUT, execute:
echo curl -X POST "%API_URL%?action=logout" -H "Authorization: Bearer SEU_TOKEN_AQUI"
echo.

pause
