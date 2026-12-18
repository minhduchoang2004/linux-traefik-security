# Linux System with Traefik Reverse Proxy

## Project Overview

A secure containerized web application using Traefik,
PHP/Apache and MariaDB on Linux with Docker Compose.

## Architecture

- Traefik v3 reverse proxy
- PHP 8.3 with Apache
- MariaDB 11.4
- Frontend and isolated backend networks
- Automatic HTTP to HTTPS redirection
- Let's Encrypt TLS through ACME DNS-01

## Security Controls

- Network segmentation
- No published database ports
- Restricted container capabilities
- No New Privileges
- Read-only root filesystems
- CPU, memory and PID limits
- Six HTTP security headers
- Protected credentials and certificate storage

## Project Versions

- v1-baseline: Initial deployment with self-signed TLS.
- v2-hardened: Hardened deployment with self-signed TLS.
- Final deployment: Hardened system with Let's Encrypt.

## Security Assessment

- V1 vulnerability findings: 3377
- V2 vulnerability findings: 1766
- Reduction: 47.71%

The reduction reflects differences in container images
and is not solely attributable to runtime hardening.

## Final HTTPS Endpoint

https://group3-traefik.duckdns.org:8443

The application remains bound to localhost.
DNS-01 allows public certificate issuance without
exposing the application to the Internet.

## Documentation

- [Baseline deployment](docs/deployment.md)
- [Security hardening](docs/hardening.md)
- [ACME deployment](docs/acme.md)
- [Security comparison](testing/comparison.md)

## Limitations

Automatic certificate issuance has been verified.
An actual certificate renewal cycle has not yet
been observed.

This system is intended for an educational laboratory.
