# Testing Environment

## 1. General Information

| Item | Description |
|---|---|
| Project | Linux System with Traefik Reverse Proxy |
| Group | Group 3 |
| Responsible Member | Member 3 – Security Testing |
| Hostname | ubuntu26 |
| Virtualization Platform | VirtualBox |
| Network Mode | NAT |
| Architecture | linux/amd64 |
| Assessment Scope | Authorized Local Laboratory |
| Assessment Stage | V1 Baseline Acceptance |
| Recorded Date | 2026-12-17 (Guest System Date) |

## 2. Operating System

| Component | Version |
|---|---|
| Operating System | Ubuntu 26.04.1 LTS |
| Codename | Resolute Raccoon |
| Linux Kernel | 7.0.0-42-generic |
| Architecture | x86_64 |

## 3. Hardware Resources

| Resource | Recorded Value |
|---|---|
| Virtual CPU | 4 |
| Total RAM | 5.2 GiB |
| Used RAM | 1.9 GiB |
| Available RAM | 3.3 GiB |
| Swap | 0 B |
| Root Filesystem Capacity | 12 GB |
| Used Disk Space | 7.6 GB |
| Available Disk Space | 3.1 GB |
| Disk Usage | 71% |

Resource usage values represent a snapshot of the testing environment and may change during subsequent assessments.

## 4. Software and Testing Tools

| Software | Version |
|---|---|
| Docker Engine | 29.10.1 |
| Docker Compose | v5.8.1 |
| Git | 2.53.0 |
| curl | 8.18.0 |
| OpenSSL | 3.5.5 |

## 5. Application Stack

| Component | Version or Configuration |
|---|---|
| Reverse Proxy | Traefik V3 |
| Configuration Provider | File Provider |
| Web Server | Apache 2.4.71 (Debian) |
| PHP | 8.3.37 |
| Database | MariaDB 11.4 image series |
| Database Name | labdb |
| Database Network | lab_net |
| Database Storage | Docker named volume |
| TLS Certificate | Self-signed |

The exact Traefik and MariaDB runtime patch versions have not yet been recorded.

## 6. Source Code Identification

| Item | Value |
|---|---|
| Repository | linux-traefik-security |
| Deployment Branch | feature/deployment |
| Testing Branch | feature/testing |
| Tested Commit | ecec04c |
| Full Commit Hash | ecec04c0655ebec1ea15686439d9901d58d553dc |
| Git Working Tree | Clean at verification |
| Deployment Directory | ~/lab-v1-review |
| Testing Documentation Directory | ~/linux-traefik-security/testing |
| Baseline Tag | Pending integration and acceptance |
| Hardened Tag | Pending V2 implementation |

## 7. Docker Image Identification

| Service | Repository | Tag | Short Image ID |
|---|---|---|---|
| Traefik | traefik | v3 | 941d9c397e4e |
| Database | mariadb | 11.4 | a106fece95d9 |
| Web Application | lab-v1-review-web | latest | fa8381805c77 |

All recorded images use the linux/amd64 platform.

Image tags may change over time. Full image IDs and repository digests should be recorded before the formal V1 and V2 comparison.

## 8. Network and Service Configuration

| Item | Configuration |
|---|---|
| Local Domain | lab.test |
| HTTP URL | http://lab.test:8080 |
| HTTPS URL | https://lab.test:8443 |
| HTTP Host Binding | 127.0.0.1:8080 |
| HTTPS Host Binding | 127.0.0.1:8443 |
| Traefik HTTP Container Port | 80 |
| Traefik HTTPS Container Port | 443 |
| Web Internal Port | 80 |
| Database Internal Port | 3306 |
| Web Published Port | None |
| Database Published Port | None |
| V1 Docker Network | lab_net |
| HTTP Redirection | HTTPS port 8443 |

## 9. TLS Configuration

| Item | Recorded Value |
|---|---|
| Certificate Type | Self-signed |
| Subject | CN=lab.test |
| Issuer | CN=lab.test |
| Subject Alternative Name | DNS:lab.test |
| Valid From | 2026-12-04 04:02:51 UTC |
| Valid Until | 2027-01-03 04:02:51 UTC |
| Verification Method | curl --cacert |
| HTTPS Response | HTTP/2 200 |
| Let's Encrypt | Pending |

Certificate verification succeeded using the local certificate. Independent verification of the system clock remains pending.

## 10. Time Synchronization

| Item | Recorded Value |
|---|---|
| Local System Time | 2026-12-17 03:41:32 +07 |
| Universal Time | 2026-12-16 20:41:32 UTC |
| RTC Time | 2026-12-16 20:19:10 |
| Time Zone | Asia/Ho_Chi_Minh |
| NTP Service | Active |
| System Clock Synchronized | No |
| RTC in Local Time Zone | No |

### Known Limitation

The guest system clock previously caused TLS certificate verification failures when downloading Docker images.

Docker image retrieval and functional testing subsequently succeeded. However, NTP synchronization has not yet been confirmed.

Time-sensitive assessments must be performed after the guest clock has been verified against a reliable time source.

## 11. Evidence References

| Evidence ID | Description | Evidence File |
|---|---|---|
| E01 | Container status | [V1-01-container-status.png](screenshots/baseline/V1-01-container-status.png) |
| E02 | HTTP and HTTPS responses | [V1-02-http-https.png](screenshots/baseline/V1-02-http-https.png) |
| E03 | TLS certificate information | [V1-03-tls-certificate.png](screenshots/baseline/V1-03-tls-certificate.png) |
| E04 | Database connectivity | [V1-04-database-connected.png](screenshots/baseline/V1-04-database-connected.png) |
| E05 | Environment and image information | [V1-05-environment.png](screenshots/baseline/V1-05-environment.png) |

## 12. Environment Consistency Requirements

To ensure a fair comparison between V1 Baseline and V2 Hardened:

- Use the same testing virtual machine whenever possible.
- Maintain equivalent CPU and memory resources.
- Use the same application functionality and sample database records.
- Use the same testing tools and assessment methodology.
- Record the exact Git commit and image identifiers for each assessment.
- Document any changes in software versions or environment configuration.
- Preserve the baseline evidence before applying hardening.
- Keep the local TLS testing conditions equivalent when comparing V1 and V2.
- Evaluate Let's Encrypt automation separately when it becomes available.

## 13. Current Limitations

- System clock synchronization remains unconfirmed.
- Available root filesystem space is approximately 3.1 GB.
- Let's Encrypt automation has not yet been implemented.
- V2 Hardening assessment has not yet been performed.
- Formal security assessment results are pending.
- Full image identifiers and repository digests remain to be recorded.

## 14. Environment Status

The environment has successfully reproduced the V1 deployment independently on Member 3's Ubuntu virtual machine.

Basic functional verification has succeeded. The environment is suitable for internal baseline acceptance, subject to the documented limitations.

Formal security testing will be recorded separately in the baseline and hardened assessment documents.
