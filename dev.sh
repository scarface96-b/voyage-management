#!/bin/bash

# Colors for output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Function to display help
show_help() {
    echo -e "${YELLOW}Voyage Management Development Helper${NC}"
    echo
    echo "Usage: ./dev.sh [command]"
    echo
    echo "Available commands:"
    echo "  setup       - Initial setup (build containers, install dependencies)"
    echo "  start       - Start all containers"
    echo "  stop        - Stop all containers"
    echo "  restart     - Restart all containers"
    echo "  logs        - Show container logs"
    echo "  migrate     - Run database migrations"
    echo "  seed        - Run database seeders"
    echo "  fresh       - Reset database and run migrations"
    echo "  test        - Run tests"
    echo "  shell       - Open shell in app container"
    echo "  composer    - Run composer commands"
    echo "  artisan     - Run artisan commands"
    echo "  npm         - Run npm commands"
    echo "  status      - Show container status"
    echo "  help        - Show this help message"
}

# Function to check if Docker is running
check_docker() {
    if ! docker info > /dev/null 2>&1; then
        echo -e "${RED}Error: Docker is not running${NC}"
        exit 1
    fi
}

# Initial setup
setup() {
    echo -e "${GREEN}Setting up development environment...${NC}"
    check_docker
    
    # Copy environment file if it doesn't exist
    if [ ! -f .env ]; then
        cp .env.example .env
        echo -e "${GREEN}Created .env file${NC}"
    fi
    
    # Build and start containers
    docker-compose up -d --build
    
    # Install dependencies
    docker-compose exec app composer install
    docker-compose exec app npm install
    
    # Generate application key
    docker-compose exec app php artisan key:generate
    
    # Run migrations and seeders
    docker-compose exec app php artisan migrate:fresh --seed
    
    # Create storage link
    docker-compose exec app php artisan storage:link
    
    echo -e "${GREEN}Setup complete!${NC}"
}

# Start containers
start() {
    echo -e "${GREEN}Starting containers...${NC}"
    check_docker
    docker-compose up -d
}

# Stop containers
stop() {
    echo -e "${YELLOW}Stopping containers...${NC}"
    check_docker
    docker-compose down
}

# Restart containers
restart() {
    echo -e "${YELLOW}Restarting containers...${NC}"
    check_docker
    docker-compose restart
}

# Show logs
logs() {
    check_docker
    docker-compose logs -f "$@"
}

# Run migrations
migrate() {
    echo -e "${GREEN}Running migrations...${NC}"
    check_docker
    docker-compose exec app php artisan migrate "$@"
}

# Run seeders
seed() {
    echo -e "${GREEN}Running seeders...${NC}"
    check_docker
    docker-compose exec app php artisan db:seed "$@"
}

# Reset database
fresh() {
    echo -e "${YELLOW}Resetting database...${NC}"
    check_docker
    docker-compose exec app php artisan migrate:fresh --seed
}

# Run tests
test() {
    echo -e "${GREEN}Running tests...${NC}"
    check_docker
    docker-compose exec app php artisan test "$@"
}

# Open shell
shell() {
    check_docker
    docker-compose exec app sh
}

# Run composer commands
composer() {
    check_docker
    docker-compose exec app composer "$@"
}

# Run artisan commands
artisan() {
    check_docker
    docker-compose exec app php artisan "$@"
}

# Run npm commands
npm() {
    check_docker
    docker-compose exec app npm "$@"
}

# Show container status
status() {
    check_docker
    docker-compose ps
}

# Main script logic
case "$1" in
    setup)
        setup
        ;;
    start)
        start
        ;;
    stop)
        stop
        ;;
    restart)
        restart
        ;;
    logs)
        shift
        logs "$@"
        ;;
    migrate)
        shift
        migrate "$@"
        ;;
    seed)
        shift
        seed "$@"
        ;;
    fresh)
        fresh
        ;;
    test)
        shift
        test "$@"
        ;;
    shell)
        shell
        ;;
    composer)
        shift
        composer "$@"
        ;;
    artisan)
        shift
        artisan "$@"
        ;;
    npm)
        shift
        npm "$@"
        ;;
    status)
        status
        ;;
    help)
        show_help
        ;;
    *)
        show_help
        exit 1
        ;;
esac

exit 0
