# Baseline and Hardened System Comparison

## 1. Project Information

- Project: Linux System with Traefik Reverse Proxy
- Group: 3
- Responsible Member: Member 3
- Baseline Version: v1-baseline
- Hardened Version: v2-hardened

## 2. Experimental Information

| Information | V1 | V2 |
|---|---|---|
| Git Tag | v1-baseline | v2-hardened |
| Commit Hash | 8326998 | b8e3849 |
| Testing Date | December 17–18, 2026 | December 18, 2026 |
| Docker Version | 29.10.1 | 29.10.1 |
| Docker Compose | 5.8.1 | 5.8.1 |
| TLS Certificate Type | Self-signed | Self-signed |
| Traefik | 3.8.2 | 3.8.2 |
| PHP | 8.3.37 | 8.3.38 |
| Apache | 2.4.71 | 2.4.72 |
| MariaDB Image | 11.4 | 11.4 |

### Image Identification

| Service | V1 Image ID (short) | V2 Image ID (short) |
|---|---|---|
| Traefik | 941d9c397e4e | 941d9c397e4e |
| Web | fa8381805c77 | de7d281a6c3b |
| MariaDB | a106fece95d9 | a106fece95d9 |

Full image identifiers are recorded in the corresponding image identification screenshots.

The independently tested V2 source commit was 68cc4b1. Its tracked source tree was identical to the merged release commit b8e3849.

## 3. Test Results

| ID | Test Case | V1 | V2 | Evidence / Notes |
|---|---|---|---|---|
| TC01 | Web Availability | Pass | Pass | HTTPS returned HTTP 200 |
| TC02 | Database Connection | Pass | Pass | Three products retrieved |
| TC03 | Reverse Proxy | Pass | Pass | Traefik routing operational |
| TC04 | HTTPS | Pass | Pass | Certificate verification enabled |
| TC05 | TLS Certificate | Pass | Pass | V1-03, V2-03 |
| TC06 | HTTP Redirection | Pass | Pass | V1-02, V2-02 |
| TC07 | Network Segmentation | N/A | Pass | V1-08, V2-05 |
| TC08 | Database Protection | Pass | Pass | V1-09, V2-06 |
| TC09 | Security Headers | Fail | Pass | V1-10, V2-02 |
| TC10 | Container Security | N/A | Pass | V1-11, V2-07, V2-13 |
| TC11 | Secrets Management | Pass | Pass | V1-12, V2-08 |
| TC12 | Image Security Review | Pass | Pass | Trivy reports |
| TC13 | Web Security Review | Pass | Pass | Passive header assessment |
| TC14 | System Stability | Pass | Pass | V1-01, V2-12 |
| TC15 | Let's Encrypt Automation | Pending | Pending | Public ACME certificate not yet validated |



TC07 and TC10 are V2-specific hardening requirements. V1 observations were retained for comparison.

TC12 and TC13 assess the completion of security reviews rather than the absence of vulnerabilities.

## 4. Security Control Comparison

| Security Control | V1 | V2 |
|---|---|---|
| Network Segmentation | Single shared network | Frontend and backend networks |
| Internal Backend Network | No | Yes |
| Database Port Protection | No published port | No published port |
| Security Headers | Required headers absent | Six headers configured |
| No New Privileges | Not explicitly configured | Enabled |
| Capability Restrictions | Default Docker capabilities | Restricted for Traefik and Web |
| Read-only Traefik Filesystem | No | Yes |
| CPU Limits | Not configured | Configured |
| Memory Limits | Not configured | Configured |
| PID Limits | Not configured | Configured |
| Sensitive File Protection | Git exclusions and restricted secret files | Git exclusions and restricted secret files |
| Docker Socket Isolation | Socket not mounted | Socket not mounted |

### 4.1. Container Resource Limits

| Service | CPU | Memory | PID Limit |
|---|---:|---:|---:|
| Traefik | 0.5 | 128 MiB | 50 |
| Web | 1.0 | 256 MiB | 100 |
| MariaDB | 1.0 | 512 MiB | 100 |

### 4.2. Image Vulnerability Assessment

Scanner: Trivy 0.77.0.

Both versions were assessed using the same vulnerability database snapshot dated December 18, 2026.

| Image | V1 Findings | V2 Findings | Reduction |
|---|---:|---:|---:|
| Traefik | 14 | 14 | 0% |
| Web | 3211 | 1600 | 50.17% |
| MariaDB | 152 | 152 | 0% |
| Total | 3377 | 1766 | 47.71% |

### 4.3. Findings by Severity

| Severity | V1 | V2 |
|---|---:|---:|
| Critical | 8 | 3 |
| High | 379 | 144 |
| Medium | 1794 | 668 |
| Low | 1170 | 925 |
| Unknown | 26 | 26 |
| Total | 3377 | 1766 |

The total number of reported findings decreased by 1611.

Traefik and MariaDB retained identical image IDs, so their baseline scan results were reused. The final V2 Web image was scanned separately.

The Web image changed during the V2 deployment. Its software versions also differed from V1. Therefore, the reduction in vulnerability findings cannot be attributed directly to configuration hardening.

Finding counts do not represent unique CVEs or confirmed exploitability.

### 4.4. Evidence Locations

- V1 screenshots: screenshots/baseline/
- V2 screenshots: screenshots/hardened/
- V1 scan reports: reports/baseline/
- V2 Web scan report: reports/hardened/web.txt

## 5. Assessment Summary

| Status | V1 | V2 |
|---|---:|---:|
| Total Test Cases | 15 | 15 |
| Pass | 11 | 14 |
| Fail | 1 | 0 |
| Pending | 1 | 1 |
| Blocked | 0 | 0 |
| N/A | 2 | 0 |

## 6. Key Improvements

- Separation of frontend and backend network traffic.
- Internal backend network for database isolation.
- Reduced container privileges and restricted capabilities.
- Read-only root filesystems.
- Explicit CPU, memory and PID limits.
- Six HTTP security response headers, including Content Security Policy.
- Preservation of HTTPS routing and database functionality.
- Fewer reported vulnerability findings in the final Web image.

## 7. Remaining Limitations

- The laboratory environment uses self-signed TLS certificates.
- Let's Encrypt automation has not yet been independently validated.
- MariaDB retains default capabilities because stricter restrictions interfered with its startup.
- Apache and PHP version information remains visible in HTTP response headers.
- CSP permits inline CSS for application compatibility.
- Critical and High vulnerability findings remain.
- Web security assessment was limited to passive inspection.
- System stability assessment did not include load or long-duration testing.
- Container image tags are not fully pinned to immutable registry digests.

### Deployment Observations

During V2 deployment, Traefik could not access TLS files owned by the host's regular user because its Linux capabilities were restricted.

For the tested rootful Docker environment, the issue was resolved using root ownership, directory permission 755, public certificate permission 644 and private key permission 600.

The hardening configuration was not weakened.

The Web container was recreated using an available local image after its previous image ID could no longer be inspected. HTTPS functionality and database connectivity were verified again, and the final image was scanned.

## 8. Security Recommendations

- Complete and validate Let's Encrypt certificate automation.
- Maintain regular image updates and vulnerability reviews.
- Pin container images to immutable digests for reproducibility.
- Reduce unnecessary server version disclosure.
- Maintain restrictive private-key permissions.
- Review remaining Critical and High findings before production deployment.

## 9. Conclusion

The V2 hardened deployment introduces network isolation, container security restrictions, resource limits and HTTP security headers while preserving the original application functionality.

The final image assessment recorded a reduction from 3377 to 1766 vulnerability findings across the three services, equivalent to 47.71%.

This reduction reflects differences in the assessed images and should be distinguished from the benefits of runtime configuration hardening.

V2 demonstrates improved security controls within the defined laboratory scope. Public certificate automation and remaining security limitations must be considered before production use.
## 10. Final ACME Deployment

Following the V2 assessment, Let's Encrypt automation
was implemented using Traefik ACME and DuckDNS DNS-01.

| Test | Final Result |
|---|---|
| TC15 - Let's Encrypt Automation | Pass |
| Production certificate issuance | Pass |
| Trusted HTTPS | Pass |
| HTTP to HTTPS redirection | Pass |
| Database connectivity | Pass |
| Security headers | Pass |
| ACME storage protection | Pass |

Domain: group3-traefik.duckdns.org.

Certificate issuer: Let's Encrypt YR1.

Certificate validity: December 18, 2026 to March 18, 2027.

Evidence:

- screenshots/acme/ACME-01-production-certificate.png
- screenshots/acme/ACME-02-trusted-https.png
- screenshots/acme/ACME-03-final-system-status.png

The final deployment preserves V2 hardening while
introducing publicly trusted TLS certificates.

TC15 was completed in the final deployment.
The historical V1 and V2 results remain unchanged.

Automatic renewal is configured but has not yet been
observed through an actual renewal cycle.
