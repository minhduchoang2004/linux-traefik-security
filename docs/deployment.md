# Linux System with Traefik Reverse Proxy (V1 Baseline)
- Services: traefik (8080/8443), web (PHP 8.3 + Apache), db (MariaDB 11.4)
- URL: https://lab.test:8443
- Run: cp .env.example .env -> generate TLS certs -> add 127.0.0.1 lab.test to /etc/hosts -> docker-compose up -d --build
