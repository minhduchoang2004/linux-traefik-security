# Huong dan trien khai he thong V1 (Traefik + PHP/Apache + MariaDB)

Tai lieu huong dan chi tiet danh cho cac thanh vien (TV2, TV3) trien khai dong bo he thong tren may chu Linux (Ubuntu/Kali).

## 1. Kien truc & Dich vu
- traefik (traefik:v3): Reverse Proxy tiep nhan HTTP (127.0.0.1:8080) tu dong chuyen huong sang HTTPS (127.0.0.1:8443).
- web (php:8.3-apache + pdo_mysql): Ung dung web ket noi co so du lieu qua mang noi bo lab_net.
- db (mariadb:11.4): Co so du lieu khoi tao tu dong bang products tu database/init.sql.

## 2. Tao file .env va thiet lap mat khau
Tao ban sao tu .env.example va sinh mat khau ngau nhien cho co so du lieu (khong commit file .env len Git):

    cp .env.example .env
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
    docker-compose config --quiet

## 5. Khoi chay va kiem tra 3 container
Build image ung dung web va khoi chay toan bo dich vu o che do nen:

    docker-compose up -d --build
    docker-compose ps

Ket qua mong doi: Ca 3 container traefik, web, db deu o trang thai Up, rieng db hien thi (healthy).

## 6. Kiem tra chuc nang & Ket noi Database
Chay cac lenh sau de xac minh chuyen huong HTTPS, chung chi TLS va truy van MariaDB:

    # 1. Kiem tra chuyen huong HTTP (8080) -> HTTPS (8443) (TC06)
    curl -I [http://lab.test:8080](http://lab.test:8080)

    # 2. Kiem tra HTTPS voi chung chi tu ky (TC03, TC04)
    curl --cacert traefik/certs/lab.crt -I [https://lab.test:8443](https://lab.test:8443)

    # 3. Kiem tra trang web hien thi du lieu tu MariaDB (TC01, TC02)
    curl --cacert traefik/certs/lab.crt [https://lab.test:8443](https://lab.test:8443)

Ket qua mong doi: Lenh 1 tra ve Location: [https://lab.test:8443/](https://lab.test:8443/); lenh 2 tra ve HTTP/2 200; lenh 3 in ra ma HTML chua Database Status: Connected cung danh sach 3 san pham (Keyboard, Mouse, Monitor).

## 7. Xu ly cac loi thuong gap
- permission denied while trying to connect to the Docker daemon socket: User hien tai chua co quyen chay Docker. Khac phuc bang cach them sudo truoc lenh docker-compose, hoac chay sudo usermod -aG docker $USER roi dang xuat/dang nhap lai.
- Loi 503 Service Unavailable hoac Database Status: Unavailable khi truy cap web: Container db chua khoi tao xong du lieu hoac sai mat khau trong .env. Chay docker-compose logs db de kiem tra; neu can khoi tao lai tu dau, chay docker-compose down -v && docker-compose up -d --build.
- Loi xung dot cong 8080 hoac 8443 (address already in use): Co dich vu khac dang chiem cong tren may host. Kiem tra bang sudo ss -tulpn | grep -E '8080|8443' va tat dich vu xung dot truoc khi chay lai.
- Chuyen huong sai cong (ve [https://lab.test/](https://lab.test/) thay vi :8443): Dam bao ca --entrypoints.web.http.redirections.entrypoint.to=websecure trong compose.yaml va middleware redirect-to-8443 (port: "8443") trong traefik/dynamic/routes.yaml deu da duoc nap.
