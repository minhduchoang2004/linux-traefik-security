# Huong dan trien khai he thong V1 (Traefik + PHP/Apache + MariaDB)

Tai lieu huong dan chi tiet danh cho cac thanh vien (TV2, TV3) trien khai dong bo he thong tren may chu Linux (Ubuntu/Kali).

## 1. Kien truc & Dich vu
- traefik (traefik:v3): Reverse Proxy tiep nhan HTTP (127.0.0.1:8080) tu dong chuyen huong sang HTTPS (127.0.0.1:8443).
- web (php:8.3-apache + pdo_mysql): Ung dung web ket noi co so du lieu qua mang noi bo lab_net.
- db (mariadb:11.4): Co so du lieu khoi tao tu dong bang products tu database/init.sql.

## 2. Tao file .env va thiet lap mat khau
Tao ban sao tu .env.example va sinh mat khau ngau nhien cho co so du lieu (khong commit file .env len Git). Chi tao file .env va mat khau khi trien khai lan dau. Neu Database da hoat dong, giu nguyen file .env hien tai. Khong ghi de mat khau cu.:

    cp .env.example .env
    chmod 600 .env
    stat -c '%a %n' .env
    sed -i "s/CHANGE_ME_ROOT/$(openssl rand -hex 16)/" .env
    sed -i "s/CHANGE_ME/$(openssl rand -hex 16)/" .env

## 3. Tao chung chi TLS tu ky cho lab.test
Tao thu muc chua chung chi (neu chua co) va sinh cap khoa RSA 2048-bit co hieu luc 30 ngay:

    mkdir -p traefik/certs
    openssl req -x509 -nodes -newkey rsa:2048 \
      -keyout traefik/certs/lab.key \
      -out traefik/certs/lab.crt \
      -days 30 \
      -subj "/CN=lab.test" \
      -addext "subjectAltName=DNS:lab.test"
    chmod 600 traefik/certs/lab.key

## 4. Khai bao ten mien noi bo & Kiem tra cau hinh Compose
Them anh xa ten mien vao /etc/hosts va kiem tra cu phap file compose.yaml:

    grep -qxF "127.0.0.1 lab.test" /etc/hosts || echo "127.0.0.1 lab.test" | sudo tee -a /etc/hosts
    docker compose config --quiet

## 5. Khoi chay va kiem tra 3 container
Build image ung dung web va khoi chay toan bo dich vu o che do nen:

    docker compose up -d --build
    docker compose ps

Ket qua mong doi: Ca 3 container traefik, web, db deu o trang thai Up, rieng db hien thi (healthy).

## 6. Kiem tra chuc nang & Ket noi Database
Chay cac lenh sau de xac minh chuyen huong HTTPS, chung chi TLS va truy van MariaDB:

    # 1. Kiem tra chuyen huong HTTP (8080) -> HTTPS (8443) (TC06)
    curl -I http://lab.test:8080

    # 2. Kiem tra HTTPS voi chung chi tu ky (TC03, TC04)
    curl --cacert traefik/certs/lab.crt -I https://lab.test:8443

    # 3. Kiem tra trang web hien thi du lieu tu MariaDB (TC01, TC02)
    curl --cacert traefik/certs/lab.crt https://lab.test:8443

Ket qua mong doi: Lenh 1 tra ve Location: [https://lab.test:8443/](https://lab.test:8443/); lenh 2 tra ve HTTP/2 200; lenh 3 in ra ma HTML chua Database Status: Connected cung danh sach 3 san pham (Keyboard, Mouse, Monitor).

## 7. Xu ly cac loi thuong gap
- permission denied while trying to connect to the Docker daemon socket: User hien tai chua co quyen chay Docker. Khac phuc bang cach them sudo truoc lenh docker compose, hoac chay sudo usermod -aG docker $USER roi dang xuat/dang nhap lai.
- Loi 503 Service Unavailable hoac Database Status: Unavailable khi truy cap web: Container db chua khoi tao xong du lieu hoac sai mat khau trong .env. Chay docker compose logs db de kiem tra; neu can khoi tao lai tu dau.
- Loi xung dot cong 8080 hoac 8443 (address already in use): Co dich vu khac dang chiem cong tren may host. Kiem tra bang sudo ss -tulpn | grep -E '8080|8443' va tat dich vu xung dot truoc khi chay lai.
- Chuyen huong sai cong (ve [https://lab.test/](https://lab.test/) thay vi :8443): Dam bao entrypoint.to=:8443 trong compose.yaml trong traefik/dynamic/routes.yaml deu da duoc nap.

### Warning: Docker Volume Data Loss

The MariaDB database uses a Docker named volume to persist database data.

To stop and remove containers without deleting database data, run:

    docker compose down

To restart the database service, run:

    docker compose restart db

**Important:**

Avoid using:

    docker compose down -v

The `-v` option removes named volumes associated with the Compose project. This can permanently delete the database data, including the sample products stored in MariaDB.

Only use this command when intentionally resetting the lab environment and after confirming that the existing database data is no longer needed.

If database data must be preserved, create a backup before performing any destructive operation.

### HTTP Redirect Troubleshooting

If HTTP requests are not redirected to HTTPS correctly, follow these steps.

**Step 1: Check container status**

    docker compose ps

Ensure that the Traefik container is running.

**Step 2: Check Traefik logs**

    docker compose logs --tail=50 traefik

Look for configuration errors, entrypoint errors, or dynamic configuration loading errors.

**Step 3: Verify domain resolution**

    getent hosts lab.test

The domain should resolve to 127.0.0.1 for the local lab environment.

If it does not, check the `/etc/hosts` configuration.

**Step 4: Verify port mapping**

    docker compose port traefik 80

    docker compose port traefik 443

Ensure that the host ports are mapped to the expected HTTP and HTTPS ports.

**Step 5: Test HTTP redirection**

    curl -I http://lab.test:8080

Expected result:

    HTTP/1.1 301 Moved Permanently

    Location: https://lab.test:8443/

A 308 Permanent Redirect is also acceptable if configured by Traefik.

**Step 6: Verify HTTPS access**

    curl --cacert traefik/certs/lab.crt -I https://lab.test:8443

Expected result: HTTP 200 OK.

**Step 7: Check Traefik configuration**

Review the entrypoint configuration in `compose.yaml` and the router configuration in `traefik/dynamic/routes.yaml`.

Ensure that HTTP redirection is configured only once and that the HTTPS router uses the correct `websecure` entrypoint.

After correcting the configuration, validate and restart the services:

    docker compose config --quiet

    docker compose up -d

Retest HTTP redirection and HTTPS access.
## 8. Current Limitations

- V1 Baseline uses a self-signed TLS certificate for the local domain lab.test.
- Let's Encrypt and automatic certificate renewal will be implemented in a later stage.
- Network segmentation, container hardening and security headers will be implemented by Member 2.
- Member 3 will perform independent baseline and hardened system assessments.