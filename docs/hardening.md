# Security Hardening Report

## 1. Project Overview

This document records the security hardening measures implemented and tested
for the Linux System with Traefik Reverse Proxy project.

Technology stack:
- Traefik v3
- Docker Compose
- PHP 8.3 with Apache
- MariaDB 11.4
- HTTPS with a self-signed TLS certificate

## 2. Container Security

The Docker Compose configuration applies the following controls:

### Traefik
- Read-only root filesystem.
- no-new-privileges enabled.
- All Linux capabilities dropped except NET_BIND_SERVICE.
- Temporary filesystem for writable temporary data.
- Memory limit: 128 MB.
- CPU limit: 0.5 CPU.
- Process limit: 50.

### Web
- Read-only root filesystem.
- no-new-privileges enabled.
- All Linux capabilities dropped.
- Temporary filesystems for Apache runtime, lock and log directories.
- Memory limit: 256 MB.
- CPU limit: 1 CPU.
- Process limit: 100.

### MariaDB
- Read-only root filesystem.
- no-new-privileges enabled.
- Temporary filesystems for /tmp and /run/mysqld.
- Memory limit: 512 MB.
- CPU limit: 1 CPU.
- Process limit: 100.

MariaDB does not drop all Linux capabilities because testing showed
that doing so interfered with its entrypoint's database-directory access.

## 3. Network Isolation

The deployment uses two Docker networks:

- frontend: connects Traefik and the web service.
- backend: internal network connecting web and MariaDB.

Network access:
- Traefik connects to frontend.
- Web connects to frontend and backend.
- MariaDB connects only to backend.
- MariaDB has no published host port.
- The backend network is configured with internal: true.

Traefik host ports are bound to 127.0.0.1.

## 4. TLS Configuration

HTTPS is provided by Traefik using a self-signed certificate.

Certificate details:
- Common Name: lab.test
- Issuer: lab.test
- Format: PEM
- Validity: 17 December 2026 to 16 January 2027

The certificate was successfully inspected using OpenSSL.

Note: The certificate is self-signed and is intended for this lab environment.
It is not automatically trusted by browsers.

## 5. HTTP Security Headers

A Traefik Headers middleware named security-headers was added to
traefik/dynamic/routes.yaml and attached to web-router.

The following five response headers are configured:

| Header | Configured value | Purpose |
|---|---|---|
| X-Content-Type-Options | nosniff | Prevents MIME type sniffing |
| X-Frame-Options | SAMEORIGIN | Restricts framing to the same origin |
| Referrer-Policy | strict-origin-when-cross-origin | Limits referrer information |
| Permissions-Policy | camera=(), microphone=(), geolocation=() | Disables selected browser features |
| Strict-Transport-Security | max-age=31536000 | Requests HTTPS for one year |

## 6. Verification Results

### Docker Compose
Command:
docker compose config -q

Result:
Exit code: 0

### Traefik Container
Command:
docker compose ps traefik

Result:
Container status: Up

### TLS Certificate
Command:
openssl x509 -in traefik/certs/lab.crt -noout -subject -issuer -dates

Result:
Certificate successfully parsed.
Subject: CN=lab.test
Issuer: CN=lab.test

### HTTPS and Security Headers
Command:
curl -k -sSI --resolve lab.test:8443:127.0.0.1 https://lab.test:8443/

Observed result:
HTTP/2 200

All five configured security headers were present in the response.

## 7. Security Limitations

- The TLS certificate is self-signed and intended for laboratory testing.
- curl -k skips certificate trust verification; it does not prove public
  certificate trust.
- MariaDB retains its required Linux capabilities because dropping all
  capabilities caused startup/access problems during testing.
- X-Frame-Options SAMEORIGIN permits framing by the same origin.
- HSTS is configured for one year without includeSubDomains or preload.
- Resource limits were verified through Docker inspection; this does not
  constitute a performance or stress test.
- This configuration is a laboratory hardening exercise and should not
  automatically be considered production-ready.

## 8. Conclusion

The deployment has been hardened through container security controls,
network isolation, resource limits, TLS configuration and five HTTP security
response headers.

The HTTPS endpoint returned HTTP/2 200, and all five security headers were
verified in the actual response.
