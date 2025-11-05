#!/bin/bash

# Script de Deploy Automatizado - E-SIC Produção Docker
# Uso: ./deploy-docker.sh [start|stop|restart|update|backup|logs]

set -e

COMPOSE_FILE="docker-compose.prod.yml"
PROJECT_NAME="esic"

# Cores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Funções auxiliares
log_info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

log_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Verificar se Docker está instalado
check_docker() {
    if ! command -v docker &> /dev/null; then
        log_error "Docker não está instalado!"
        exit 1
    fi

    if ! command -v docker compose &> /dev/null; then
        log_error "Docker Compose não está instalado!"
        exit 1
    fi
}

# Verificar arquivo .env
check_env() {
    if [ ! -f .env ]; then
        log_error "Arquivo .env não encontrado!"
        log_info "Copie .env.production.example para .env e configure"
        exit 1
    fi
}

# Iniciar serviços
start() {
    log_info "Iniciando serviços E-SIC..."
    check_docker
    check_env

    docker compose -f $COMPOSE_FILE up -d

    log_info "Aguardando serviços ficarem prontos..."
    sleep 10

    docker compose -f $COMPOSE_FILE ps
    log_info "✅ Serviços iniciados com sucesso!"
    log_info "Acesse: https://esic.rioclaro.rj.gov.br"
}

# Parar serviços
stop() {
    log_info "Parando serviços E-SIC..."
    docker compose -f $COMPOSE_FILE stop
    log_info "✅ Serviços parados!"
}

# Reiniciar serviços
restart() {
    log_info "Reiniciando serviços E-SIC..."
    docker compose -f $COMPOSE_FILE restart
    log_info "✅ Serviços reiniciados!"
}

# Atualizar aplicação
update() {
    log_info "Atualizando E-SIC..."

    # Backup antes de atualizar
    backup

    # Pull do repositório
    log_info "Baixando atualizações..."
    git pull origin main

    # Rebuild
    log_info "Reconstruindo imagens..."
    docker compose -f $COMPOSE_FILE build --no-cache

    # Restart
    log_info "Reiniciando serviços..."
    docker compose -f $COMPOSE_FILE up -d

    # Aplicar migrations
    log_info "Aplicando migrations..."
    docker exec esic-app php /var/www/html/database/apply_migrations.php

    log_info "✅ Atualização concluída!"
}

# Backup do banco de dados
backup() {
    log_info "Realizando backup do banco de dados..."

    BACKUP_DIR="database/backup"
    mkdir -p $BACKUP_DIR

    BACKUP_FILE="esic_backup_$(date +%Y%m%d_%H%M%S).sql"

    docker compose -f $COMPOSE_FILE --profile backup run backup

    log_info "✅ Backup salvo: $BACKUP_DIR/$BACKUP_FILE"
}

# Ver logs
logs() {
    SERVICE=${2:-""}

    if [ -z "$SERVICE" ]; then
        log_info "Exibindo logs de todos os serviços..."
        docker compose -f $COMPOSE_FILE logs -f
    else
        log_info "Exibindo logs do serviço: $SERVICE"
        docker compose -f $COMPOSE_FILE logs -f $SERVICE
    fi
}

# Status dos serviços
status() {
    log_info "Status dos serviços E-SIC:"
    docker compose -f $COMPOSE_FILE ps

    echo ""
    log_info "Uso de recursos:"
    docker stats --no-stream
}

# Healthcheck
healthcheck() {
    log_info "Verificando saúde dos serviços..."

    # Verificar aplicação
    if curl -f -s http://localhost > /dev/null; then
        log_info "✅ Aplicação respondendo"
    else
        log_error "❌ Aplicação não responde"
    fi

    # Verificar banco de dados
    if docker exec esic-db mysqladmin ping -h localhost --silent &> /dev/null; then
        log_info "✅ Banco de dados respondendo"
    else
        log_error "❌ Banco de dados não responde"
    fi
}

# Limpar recursos não utilizados
cleanup() {
    log_warning "Limpando recursos não utilizados do Docker..."
    docker system prune -af --volumes
    log_info "✅ Limpeza concluída!"
}

# Menu de ajuda
help() {
    cat << EOF
🐳 Script de Deploy E-SIC Docker - Comandos disponíveis:

  start        - Iniciar todos os serviços
  stop         - Parar todos os serviços
  restart      - Reiniciar todos os serviços
  update       - Atualizar aplicação (git pull + rebuild)
  backup       - Fazer backup do banco de dados
  logs [serviço] - Ver logs (todos ou serviço específico)
  status       - Ver status e uso de recursos
  healthcheck  - Verificar saúde dos serviços
  cleanup      - Limpar recursos não utilizados do Docker
  help         - Exibir esta ajuda

Exemplos:
  ./deploy-docker.sh start
  ./deploy-docker.sh logs esic-app
  ./deploy-docker.sh update

EOF
}

# Processar comando
case "$1" in
    start)
        start
        ;;
    stop)
        stop
        ;;
    restart)
        restart
        ;;
    update)
        update
        ;;
    backup)
        backup
        ;;
    logs)
        logs "$@"
        ;;
    status)
        status
        ;;
    healthcheck)
        healthcheck
        ;;
    cleanup)
        cleanup
        ;;
    help|--help|-h)
        help
        ;;
    *)
        log_error "Comando inválido: $1"
        echo ""
        help
        exit 1
        ;;
esac
