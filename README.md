## Jak spustit projekt

### 1. Stáhněte projekt z Git repozitáře


### 2. Nainstalujte Docker

Postupujte podle oficiální dokumentace Docker
.

### 3. Spusťte kontejnery
docker compose up -d

### 4. Vstupte do backend kontejneru
docker compose exec backend sh

### 5. Nainstalujte Composer (pokud ještě není v kontejneru)
composer install

### 6. Spusťte testy

docker compose run --rm backend ./vendor/bin/phpunit tests/UsersTest.php