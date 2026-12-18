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

## 5. HTTP Security Headers and Content Security Policy

A Traefik Headers middleware named security-headers is configured in
traefik/dynamic/routes.yaml and attached to web-router.

The middleware applies six HTTP response security headers:

| Header | Configured value | Purpose |
|---|---|---|
| Content-Security-Policy | default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self' | Restricts permitted content sources and browser capabilities |
| X-Content-Type-Options | nosniff | Prevents MIME type sniffing |
| X-Frame-Options | SAMEORIGIN | Restricts framing to the same origin |
| Referrer-Policy | strict-origin-when-cross-origin | Limits referrer information |
| Permissions-Policy | camera=(), microphone=(), geolocation=() | Disables selected browser features |
| Strict-Transport-Security | max-age=31536000 | Requests HTTPS for one year |

### Content Security Policy details

The CSP policy:
- Restricts default resources to the same origin.
- Allows JavaScript only from the same origin.
- Allows inline CSS because the existing application uses a style block.
- Restricts images, fonts and connections to approved sources.
- Blocks object and plugin content.
- Restricts base URLs and form submission destinations.
- Allows framing only by the same origin.

The 'unsafe-inline' exception applies to CSS only, not JavaScript.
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

All six security response headers were verified:

- Content-Security-Policy: PASS
- X-Content-Type-Options: PASS
- X-Frame-Options: PASS
- Referrer-Policy: PASS
- Permissions-Policy: PASS
- Strict-Transport-Security: PASS

The certificate is self-signed. The -k option skips certificate trust
verification and is used only for this laboratory HTTPS test.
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
network isolation, resource limits, TLS configuration and six HTTP
security response headers, including Content-Security-Policy.

The HTTPS endpoint returned HTTP/2 200. All six security headers
were verified in the actual HTTPS response.

The CSP policy was configured to support the application's existing
inline CSS while restricting inline JavaScript and other unapproved
content sources.
