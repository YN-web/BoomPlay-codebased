INEZA Deborah || 24039/2024
# 🚀 BoomPlay Store 1886

An enterprise-grade, containerized full-stack web application designed to emulate modern digital marketplace functionalities. This repository is armed with an automated, industry-standard **Continuous Integration (CI)** pipeline via GitHub Actions to ensure code stability, structural integrity, and deployment readiness.

---

## 🛠️ Tech Stack & Infrastructure
* **Backend Core:** PHP 8.2 Runtime Environment
* **Database Layer:** MySQL 8.0 Relational Database Engine
* **Containerization:** Docker Fabric Architecture
* **Automation Workflow:** GitHub Actions Virtualization Core

---

## 📦 Automated CI/CD Pipeline Architecture
This repository implements an event-driven automation model. Every time a developer pushes code changes or opens a Pull Request targeting the `main` or `master` branches, GitHub automatically wakes up an isolated cloud server to verify application stability.

### The Automated Workflow Lifecycle:
1. **Infrastructure Provisioning:** GitHub Actions spins up an isolated, cloud-hosted virtual runner operating on the latest stable **Ubuntu Linux (`ubuntu-latest`)** environment.
2. **Database Containerization:** A transient **MySQL 8.0** engine is provisioned immediately inside the network space of the runner to emulate database connectivity.
3. **Syntax Validation (Linting):** The runner pulls the source code and scans every PHP file to catch missing semicolons, improper structures, or typos.
4. **Container Build Verification:** The runner executes a standalone build sequence of the project's local `Dockerfile` to confirm compilation integrity.
5. **Status Reporting:** The pipeline returns a definitive success status (Green Checkmark) or error state (Red Flag) directly to the repository management console.

---

## 📄 Pipeline Configuration Blueprint (`deploy.yml`)
The entire workflow logic is fully declared via code within the hidden configuration tree at `.github/workflows/deploy.yml`:

```yaml
name: BoomPlay Store 1886 CI/CD Pipeline

on:
  push:
    branches: [ "main", "master" ]
  pull_request:
    branches: [ "main", "master" ]

jobs:
  build-and-test:
    runs-on: ubuntu-latest

    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_DATABASE: boomplay_db
          MYSQL_ROOT_PASSWORD: root_secure_password
        ports:
          - 3306:3306
        options: --health-cmd="mysqladmin ping" --health-interval=10s --health-timeout=5s --health-retries=3

    steps:
    - name: Checkout Source Code
      uses: actions/checkout@v4

    - name: Set up PHP Runtime Environment
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.2'
        extensions: pdo, pdo_mysql

    - name: Validate PHP Syntax (Lint Code)
      run: |
        find . -type f -name "*.php" -not -path "*/vendor/*" -exec php -l {} \;

    - name: Build Docker Container Test
      run: |
        docker build -t boomplay-web:test .
        echo "Docker image built successfully without compilation errors!"
