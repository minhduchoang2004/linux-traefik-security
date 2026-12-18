# Security Assessment Methodology

## 1. Project Information

- Project: Linux System with Traefik Reverse Proxy
- Group: 3
- Responsible Member: Member 3
- Role: Repository Management, Security Testing and Evaluation

## 2. Assessment Objectives

The assessment aims to:

- Verify the functionality of the deployed system.
- Review the security configuration of the baseline system.
- Evaluate the effectiveness of network segmentation.
- Verify container hardening measures.
- Review HTTPS and HTTP security headers.
- Compare the baseline and hardened versions.
- Identify remaining limitations and recommendations.

## 3. Assessment Scope

The assessment is limited to the authorized local laboratory environment of Group 3.

The assessment focuses on normal application behavior, configuration review, passive security evaluation and defensive security validation.

## 4. Testing Environment

| Component | Configuration |
|---|---|
| Operating System | Ubuntu 26.04.1 LTS |
| Container Platform | Docker Engine |
| Orchestration | Docker Compose |
| Reverse Proxy | Traefik V3 |
| Provider | File Provider |
| Web Application | PHP + Apache |
| Database | MariaDB 11.4 |
| Database Name | labdb |
| HTTP URL | http://lab.test:8080 |
| HTTPS URL | https://lab.test:8443 |
| Baseline Version | v1-baseline |
| Hardened Version | v2-hardened |

## 5. Assessment Tools

| Tool | Purpose |
|---|---|
| Docker CLI | Container status and configuration review |
| Docker Compose | System deployment and service management |
| curl | HTTP and HTTPS response verification |
| OpenSSL | TLS certificate verification |
| Git | Version identification and evidence management |
| Trivy | Optional container image security review |
| OWASP ZAP Baseline | Optional authorized passive web security assessment |

## 6. Assessment Phases

### 6.1. Baseline Assessment

Obtain the v1-baseline version from Member 1.

Record the system configuration, software versions, functional results and existing security controls.

Store the assessment results in:

testing/baseline/

### 6.2. Hardened Assessment

Obtain the v2-hardened version from Member 2.

Repeat the assessment using the same test criteria and equivalent experimental conditions.

Verify the implemented security improvements.

Store the assessment results in:

testing/hardened/

### 6.3. Comparative Evaluation

Compare the results of V1 and V2.

Identify improved security controls, unchanged functionality and remaining limitations.

Store the comparison in:

testing/comparison.md

## 7. Assessment Criteria

The assessment follows the 15 test cases defined in test-plan.md.

The main assessment categories include:

- Web functionality and database connectivity.
- Reverse proxy and HTTPS.
- Network segmentation.
- Database protection.
- HTTP security headers.
- Container security.
- Secrets management.
- Image and web security review.
- System stability.
- Let's Encrypt automation.

## 8. Experimental Consistency

Both versions should be assessed using:

- Equivalent hardware and operating system.
- The same application functionality.
- The same sample database records.
- The same assessment criteria.
- Comparable software and image versions.

Record Git commit hashes, image digests, assessment dates and any environmental differences.

## 9. Evidence Collection

Assessment evidence may include:

- Terminal output.
- Configuration review results.
- Container status information.
- TLS verification results.
- HTTP response information.
- Screenshots.
- Security review reports.

Sensitive information, including passwords, access tokens and private keys, must not be included in published evidence.

## 10. Result Classification

| Status | Description |
|---|---|
| Pass | The expected requirement is satisfied. |
| Fail | The expected requirement is not satisfied. |
| Pending | The assessment has not been performed. |
| Blocked | Required assessment conditions are unavailable. |
| N/A | The requirement is not applicable. |

## 11. Limitations

The laboratory environment initially uses self-signed TLS certificates.

Let's Encrypt automation requires an eligible domain and successful ACME validation.

Security configuration improvements do not guarantee the absence of all vulnerabilities.

All conclusions must be based on actual assessment evidence.

## 12. Deliverables

- Security Testing Plan.
- Baseline Assessment Report.
- Hardened Assessment Report.
- Before-and-After Comparison.
- Supporting Screenshots.
- Security Recommendations.