# Let's Encrypt ACME Deployment

## 1. Objective

Automatically obtain trusted TLS certificates using
Traefik and Let's Encrypt while preserving V2 hardening.

## 2. Environment

- Domain: group3-traefik.duckdns.org
- DNS provider: DuckDNS
- Challenge: DNS-01
- Certificate authority: Let's Encrypt
- HTTP port: 127.0.0.1:8080
- HTTPS port: 127.0.0.1:8443

## 3. Prerequisites

- Docker and Docker Compose
- Internet connectivity
- Control of the configured DuckDNS domain
- Valid DuckDNS API token
- Valid ACME contact email

## 4. Environment Configuration

For a new deployment, create .env from .env.example.

Replace database password placeholders, ACME_EMAIL
and DUCKDNS_TOKEN with valid local values.

Preserve existing database credentials when
updating an existing deployment.

Set .env permissions to 600.

Never commit credentials to Git.

## 5. ACME Storage

Run from the repository root:

    sudo mkdir -p traefik/acme
    sudo touch traefik/acme/acme.json
    sudo chown root:root traefik/acme
    sudo chown root:root traefik/acme/acme.json
    sudo chmod 700 traefik/acme
    sudo chmod 600 traefik/acme/acme.json

The ACME directory is mounted as writable storage.
The Traefik root filesystem remains read-only.

## 6. Start Services

Ensure ports 8080 and 8443 are available.

    docker compose config --quiet
    docker compose up -d --build
    docker compose ps

Allow time for DNS validation and certificate issuance.

## 7. Verification

    curl -I --resolve group3-traefik.duckdns.org:8443:127.0.0.1 https://group3-traefik.duckdns.org:8443/

Expected result: HTTP 200 without -k or --cacert.

## 8. Security Considerations

- Keep DuckDNS tokens and ACME private keys confidential.
- Keep ACME storage persistent.
- Do not expose database ports.
- Preserve container hardening.
- Use staging for initial ACME troubleshooting.
- Avoid repeatedly requesting production certificates.

## 9. Acceptance Results

Test date: December 18, 2026.

- Let's Encrypt Staging issuance: PASS
- Let's Encrypt Production issuance: PASS
- Certificate hostname verification: PASS
- Trusted HTTPS: PASS
- HTTP redirection: PASS
- Database connectivity: PASS
- Security headers: PASS
- ACME storage permissions: PASS

Production certificate issuer: Let's Encrypt YR1.
Certificate validity: December 18, 2026 to March 18, 2027.

Evidence: testing/screenshots/acme/

TC15: PASS.

Automatic renewal is configured through Traefik ACME,
but an actual renewal cycle has not yet been observed.
