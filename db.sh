#!/bin/bash

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Load environment variables from .env file
if [ -f .env ]; then
    echo -e "${YELLOW}Loading environment variables from .env file...${NC}"
    # Export all variables from .env file
    export $(grep -v '^#' .env | xargs)
else
    echo -e "${RED}.env file not found!${NC}"
    exit 1
fi

# Database connection details from .env
DB_HOST="${DB_HOST:-mysql}"
DB_PORT="${DB_PORT:-3306}"
DB_USER="${DB_USER:-root}"
DB_PASS="${DB_PASS:-secret}"
DB_NAME="${DB_NAME:-thtest}"

# Function to run SQL files
run_sql_files() {
    local directory=$1
    local file_type=$2

    if [ -d "$directory" ]; then
        echo -e "${YELLOW}Running $file_type from: $directory${NC}"

        # Find all .sql files and sort by filename (cross-platform)
        local files=$(find "$directory" -name "*.sql" | sort)

        if [ -z "$files" ]; then
            echo -e "${YELLOW}No SQL files found in $directory${NC}"
            return
        fi

        for file in $files; do
            echo -e "${GREEN}Executing: $file${NC}"
            if mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < "$file"; then
                echo -e "${GREEN}✓ Success: $file${NC}"
            else
                echo -e "${RED}✗ Failed: $file${NC}"
                exit 1
            fi
        done
    else
        echo -e "${RED}Directory not found: $directory${NC}"
        exit 1
    fi
}

# Main execution
echo -e "${YELLOW}Starting database migrations...${NC}"
echo -e "${YELLOW}Using database: ${DB_HOST}:${DB_PORT}/${DB_NAME}${NC}"

# Run migrations first
run_sql_files "database/migrations" "migrations"

# Run seeders after migrations
run_sql_files "database/seeders" "seeders"

echo -e "${GREEN}✓ All migrations and seeders completed successfully!${NC}"
