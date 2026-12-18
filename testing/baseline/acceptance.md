# V1 Baseline Acceptance Report

## 1. General Information

| Item | Description |
|---|---|
| Project | Linux System with Traefik Reverse Proxy |
| Group | Group 3 |
| Developer | Member 1 – System Deployment |
| Reviewer | Member 3 – Security Testing |
| Deployment Branch | feature/deployment |
| Tested Commit | ecec04c0655ebec1ea15686439d9901d58d553dc |
| Assessment Type | Independent Functional Verification |
| Assessment Date | 2026-12-17 (Guest System Date) |
| Environment | Authorized Local Laboratory |
| Acceptance Scope | Internal V1 Baseline |

Environment details are documented in [Testing Environment](../environment.md).

## 2. Acceptance Objectives

- Verify that Member 1's deployment can be reproduced independently.
- Verify that all three Docker services operate correctly.
- Verify web application availability and database connectivity.
- Verify Traefik reverse proxy functionality.
- Verify HTTP-to-HTTPS redirection.
- Verify local TLS certificate configuration.
- Confirm readiness for internal baseline integration and handover.

## 3. Source Code Review

| File | Review Result |
|---|---|
| compose.yaml | PASS |
| app/Dockerfile | PASS |
| app/index.php | PASS |
| database/init.sql | PASS |
| traefik/dynamic/routes.yaml | PASS |
| .env.example | PASS |
| .gitignore | PASS |
| README.md | PASS |
| docs/deployment.md | PASS |

The reviewed deployment uses PHP 8.3, Apache, MariaDB 11.4 and Traefik V3 with the File Provider.

No additional source code changes were required during the independent functional verification.

## 4. Deployment Verification

The system was deployed independently on Member 3's Ubuntu virtual machine using the reviewed source code.

| Service | Image | Observed Status | Result |
|---|---|---|---|
| traefik | traefik:v3 | Up | PASS |
| web | lab-v1-review-web | Up | PASS |
| db | mariadb:11.4 | Up (healthy) | PASS |

Evidence: [E01 – Container Status](../screenshots/baseline/V1-01-container-status.png)

## 5. Functional Verification Results

### TC01 – Web Availability

**Expected Result:** The web application is accessible and returns HTTP 200.

**Actual Result:** HTTP/2 200 was returned successfully through the HTTPS endpoint.

**Status:** PASS

**Evidence:** [E02](../screenshots/baseline/V1-02-http-https.png)

### TC02 – Database Connection

**Expected Result:** The web application connects to MariaDB and displays the sample product records.

**Actual Result:** The application displayed Database Status: Connected and returned all three sample products.

| ID | Product | Price (VND) |
|---|---|---:|
| 1 | Keyboard | 350,000 |
| 2 | Mouse | 200,000 |
| 3 | Monitor | 2,500,000 |

**Status:** PASS

**Evidence:** [E04](../screenshots/baseline/V1-04-database-connected.png)

The product records were additionally confirmed from the HTML response collected during functional testing.

### TC03 – Reverse Proxy

**Expected Result:** Traefik forwards HTTPS requests to the internal web service.

**Actual Result:** HTTPS requests returned a successful response from the Apache/PHP application. The web container did not publish a direct host port.

**Status:** PASS

**Evidence:** [E01](../screenshots/baseline/V1-01-container-status.png), [E02](../screenshots/baseline/V1-02-http-https.png)

### TC04 – HTTPS

**Expected Result:** The HTTPS endpoint is accessible using the configured local TLS certificate.

**Actual Result:** curl successfully verified the supplied certificate and returned HTTP/2 200.

**Status:** PASS

**Evidence:** [E02](../screenshots/baseline/V1-02-http-https.png)

### TC05 – TLS Certificate

**Expected Result:** The certificate matches the local domain and is accepted during HTTPS verification.

**Actual Result:**

| Attribute | Observed Value |
|---|---|
| Subject | CN=lab.test |
| Issuer | CN=lab.test |
| Subject Alternative Name | DNS:lab.test |
| Valid From | 2026-12-04 04:02:51 UTC |
| Valid Until | 2027-01-03 04:02:51 UTC |
| Certificate Type | Self-signed |
| Verification | Successful using curl --cacert |

**Status:** PASS for local TLS verification.

**Limitation:** System clock synchronization remains unconfirmed. Certificate time validity should be rechecked after clock synchronization.

**Evidence:** [E03](../screenshots/baseline/V1-03-tls-certificate.png)

### TC06 – HTTP Redirect

**Expected Result:** HTTP requests redirect to HTTPS on port 8443.

**Actual Result:**

    HTTP/1.1 308 Permanent Redirect
    Location: https://lab.test:8443/

**Status:** PASS

**Evidence:** [E02](../screenshots/baseline/V1-02-http-https.png)

## 6. Preliminary Security Observations

The following observations were recorded during functional acceptance:

- Only Traefik publishes host ports.
- The published Traefik ports are bound to localhost.
- The web and database services do not publish direct host ports.
- The HTTPS response exposes Apache and PHP version information.
- The local .env file is excluded from Git and has permission 600.
- The system currently uses a self-signed TLS certificate.

These observations will be evaluated further during the formal V1 and V2 security assessments.

## 7. Test Case Summary

| ID | Test Case | Acceptance Status |
|---|---|---|
| TC01 | Web Availability | PASS |
| TC02 | Database Connection | PASS |
| TC03 | Reverse Proxy | PASS |
| TC04 | HTTPS | PASS |
| TC05 | TLS Certificate | PASS – Local TLS |
| TC06 | HTTP Redirect | PASS |
| TC07 | Network Segmentation | Pending |
| TC08 | Database Protection | Preliminary verification completed |
| TC09 | Security Headers | Pending |
| TC10 | Container Security | Pending |
| TC11 | Secrets Management | Pending |
| TC12 | Image Security Review | Pending |
| TC13 | Passive Web Security Review | Pending |
| TC14 | Stability | Pending |
| TC15 | Let's Encrypt Automation | Pending |

Functional acceptance does not represent completion of the full security assessment.

## 8. Evidence Index

| Evidence ID | File |
|---|---|
| E01 | [Container Status](../screenshots/baseline/V1-01-container-status.png) |
| E02 | [HTTP and HTTPS Responses](../screenshots/baseline/V1-02-http-https.png) |
| E03 | [TLS Certificate](../screenshots/baseline/V1-03-tls-certificate.png) |
| E04 | [Database Connection](../screenshots/baseline/V1-04-database-connected.png) |
| E05 | [Testing Environment](../screenshots/baseline/V1-05-environment.png) |

## 9. Remaining Tasks and Limitations

- Complete system clock synchronization.
- Monitor available disk space on the testing virtual machine.
- Record full Docker image identifiers and repository digests.
- Implement Let's Encrypt and automatic certificate renewal.
- Complete the formal V1 security assessment.
- Implement and evaluate V2 Hardening.
- Verify the integrated develop revision before creating the baseline tag.

## 10. Acceptance Conclusion

The reviewed V1 deployment at commit ecec04c0655ebec1ea15686439d9901d58d553dc has been successfully reproduced and functionally verified on Member 3's Ubuntu virtual machine.

All six functional test cases have satisfied their local baseline acceptance criteria, subject to the documented system clock limitation.

**Functional Acceptance Result: PASS**

**Recommendation: Proceed with Pull Request review and internal baseline integration.**

Final integration approval, baseline tagging and handover remain pending.

Let's Encrypt automation and the formal security assessment remain outstanding requirements.

Reviewer: Member 3 – Security Testing.
