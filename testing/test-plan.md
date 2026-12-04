# Security Testing Plan

## 1. Project Information

- Project: Linux System with Traefik Reverse Proxy
- Role: Member 3 – Security Testing and Evaluation
- Environment: Ubuntu Server, Docker Compose
- Target: Authorized project laboratory

## 2. Testing Objectives

- Verify system functionality.
- Review the web application's attack surface.
- Validate reverse proxy and HTTPS configurations.
- Verify network segmentation.
- Evaluate container security controls.
- Compare security configurations before and after hardening.

## 3. Testing Scope

Testing is limited to the team's authorized laboratory environment. The assessment focuses on configuration review, normal application behavior, passive evaluation and defensive security validation.

## 4. Test Cases


| ID | Test Case | Expected Result |
|---|---|---|
| TC01 | Web Availability | The website is operational and returns HTTP 200 over HTTPS. |
| TC02 | Database Connection | The web application successfully retrieves and displays Keyboard, Mouse and Monitor from MariaDB. |
| TC03 | Reverse Proxy | Traefik File Provider correctly routes requests to the web service. |
| TC04 | HTTPS | HTTPS works correctly at https://lab.test:8443 with certificate verification enabled. |
| TC05 | TLS Certificate | The certificate matches the hostname, remains within its validity period and is verified within the appropriate trust model. |
| TC06 | HTTP Redirection | HTTP requests on port 8080 redirect to HTTPS on port 8443. |
| TC07 | Network Segmentation | V2 separates services into frontend and backend networks, with backend configured as an internal network. |
| TC08 | Database Protection | MariaDB has no published host ports. |
| TC09 | Security Headers | Required headers are present: X-Frame-Options, X-Content-Type-Options, Content-Security-Policy, Referrer-Policy and Permissions-Policy. |
| TC10 | Container Security | V2 implements No New Privileges, capability restrictions, read-only Traefik filesystem, and CPU, memory and PID limits. |
| TC11 | Secrets Management | Sensitive files are excluded from Git, and access to local credentials and private keys is appropriately restricted. |
| TC12 | Image Security Review | Container image versions and known security findings are documented. |
| TC13 | Web Security Review | Authorized passive web security findings are reviewed and documented. |
| TC14 | System Stability | All three services remain operational, MariaDB is healthy, and the original website functionality is preserved. |
| TC15 | Let's Encrypt Automation | Traefik automatically obtains a valid Let's Encrypt certificate through ACME for an eligible domain. |

## 5. Testing Procedure

1. Obtain the baseline version from Member 1.
2. Record the version and environment information.
3. Perform the baseline assessment.
4. Document findings and supporting evidence.
5. Obtain the hardened version from Member 2.
6. Repeat the assessment using the same criteria.
7. Compare and evaluate the results.

## 6. Deliverables

- Baseline assessment report
- Hardened assessment report
- Before-and-after comparison table
- Screenshots and supporting evidence
- Security recommendations

## 7. Status Definitions

- Pass: Expected result is achieved.
- Fail: Expected result is not achieved.
- Pending: Testing has not started.
- N/A: Test case is not applicable.
- Blocked: Required conditions are unavailable.