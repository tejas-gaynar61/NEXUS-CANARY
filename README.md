kk
# 🚀 NEXUS CANARY
### Kubernetes Progressive Delivery Platform using Istio Service Mesh

![Kubernetes](https://img.shields.io/badge/Kubernetes-K3s-326CE5?logo=kubernetes&logoColor=white)
![Istio](https://img.shields.io/badge/Service_Mesh-Istio-466BB0?logo=istio&logoColor=white)
![Docker](https://img.shields.io/badge/Container-Docker-2496ED?logo=docker&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![AWS](https://img.shields.io/badge/Cloud-AWS_EC2-FF9900?logo=amazonaws&logoColor=white)

NEXUS CANARY is a Kubernetes-based progressive delivery platform that demonstrates how to deploy application updates safely using Istio traffic management.

The platform runs two application versions simultaneously:

- **Stable V1:** Current production version.
- **Canary V2:** New application version under testing.

Istio VirtualService distributes incoming traffic between both versions using weighted routing. This allows controlled releases, canary validation, promotion, and rollback without taking the application offline.

---

## 📌 Project Overview

The main objective is to implement a real-world progressive delivery strategy on Kubernetes.

Instead of immediately replacing the existing application, NEXUS CANARY gradually introduces a new release by routing a percentage of traffic to it.

### Key Highlights

- Deployed Kubernetes cluster using K3s on AWS EC2.
- Installed Istio Service Mesh.
- Configured Istio Ingress Gateway.
- Deployed Stable V1 and Canary V2 simultaneously.
- Implemented 80/20 weighted traffic routing.
- Verified traffic distribution using 100 HTTP requests.
- Configured 100% canary promotion.
- Configured 100% stable rollback.
- Containerized a PHP website using Docker.

---

## 🏗️ System Architecture

NEXUS CANARY implements Kubernetes-based progressive delivery using Istio Service Mesh.

Incoming application traffic passes through the Istio Ingress Gateway and VirtualService, which distributes requests between stable and canary application versions.

### Architecture Diagram

```mermaid
flowchart TD
    A["🌐 Client / Browser"] --> B["Istio Ingress Gateway"]
    B --> C["Istio VirtualService"]

    C -->|"80% Traffic"| D["Stable V1 Subset"]
    C -->|"20% Traffic"| E["Canary V2 Subset"]

    D --> F["Stable Deployment"]
    E --> G["Canary Deployment"]

    F --> H["PHP Website - 2 Replicas"]
    G --> I["PHP Website - 1 Replica"]

    H --> J["NGINX + PHP-FPM"]
    I --> K["NGINX + PHP-FPM"]

    style A fill:#172554,stroke:#38bdf8,color:#fff
    style B fill:#164e63,stroke:#22d3ee,color:#fff
    style C fill:#312e81,stroke:#818cf8,color:#fff
    style D fill:#14532d,stroke:#4ade80,color:#fff
    style E fill:#1e3a8a,stroke:#60a5fa,color:#fff
    style F fill:#166534,stroke:#4ade80,color:#fff
    style G fill:#1d4ed8,stroke:#60a5fa,color:#fff
```

### Traffic Management

| Release | Traffic Weight | Replicas |
|---|---:|---:|
| Stable V1 | 80% | 2 |
| Canary V2 | 20% | 1 |

*The 80/20 split represents the initial routing configuration.*

---

## 🔄 Progressive Delivery Workflow

### 1. Initial Deployment

Deploy both Stable V1 and Canary V2 into the Kubernetes namespace.

### 2. Canary Traffic Routing

Istio VirtualService distributes traffic:

- Stable V1 receives 80%.
- Canary V2 receives 20%.

### 3. Traffic Validation

Send 100 HTTP requests through the Istio Ingress Gateway.

**Actual test result:**

| Application Version | Requests | Actual Distribution |
|---|---:|---:|
| Stable V1 | 76 | 76% |
| Canary V2 | 24 | 24% |
| **Total** | **100** | **100%** |

The observed result is close to the configured 80/20 weighted distribution. Actual counts can vary because traffic routing is probabilistic.

### 4. Canary Promotion

When the new release is validated, increase Canary V2 traffic to 100%.

```bash
kubectl apply -f k8s/virtual-service-promote.yaml
```

### 5. Rollback

If the new release has problems, route all traffic back to Stable V1.

```bash
kubectl apply -f k8s/virtual-service-rollback.yaml
```

### 6. Restore Initial Traffic Split

To restore the original 80/20 configuration:

```bash
kubectl apply -f k8s/virtual-service.yaml
```

---

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| AWS EC2 | Cloud infrastructure |
| Ubuntu | Operating system |
| Kubernetes (K3s) | Container orchestration |
| Istio | Service mesh and traffic management |
| Docker | Application containerization |
| Docker Hub | Container image registry |
| PHP 8.3 | Backend and dynamic website |
| NGINX | Web server |
| PHP-FPM | PHP processing |
| Tailwind CSS | Website styling |
| Git & GitHub | Source code management |

---

## 📂 Project Structure

```text
nexus-canary/
│
├── app/
│   ├── index.php
│   ├── dashboard.php
│   ├── about.php
│   ├── contact.php
│   └── assets/
│       ├── css/
│       └── js/
│
├── docker/
│   ├── Dockerfile
│   └── nginx.conf
│
├── k8s/
│   ├── stable-deployment.yaml
│   ├── canary-deployment.yaml
│   ├── service.yaml
│   ├── destination-rule.yaml
│   ├── gateway.yaml
│   ├── virtual-service.yaml
│   ├── virtual-service-promote.yaml
│   └── virtual-service-rollback.yaml
│
└── README.md
```

---

## ☸️ Kubernetes Deployment

### Check Cluster

```bash
kubectl get nodes
```

### Check Istio Components

```bash
kubectl get pods -n istio-system
```

### Check Application Deployments

```bash
kubectl get deployments -n canary-app
```

### Check Application Pods

```bash
kubectl get pods -n canary-app
```

### Check Services

```bash
kubectl get services -n canary-app
```

### Check Istio VirtualService

```bash
kubectl get virtualservice -n canary-app
```

### Check DestinationRule

```bash
kubectl get destinationrule -n canary-app
```

---

## 🧪 Testing Traffic Distribution

Run the following command to send 100 requests through the Istio Ingress Gateway:

```bash
for i in $(seq 1 100); do
  curl -s http://127.0.0.1:31295 \
  | grep -oE 'STABLE VERSION V1|CANARY VERSION V2' \
  | head -1
done | sort | uniq -c
```

Example verified output:

```text
24 CANARY VERSION V2
76 STABLE VERSION V1
```

This validates that both application versions receive traffic through Istio.

---

## 🌐 Application Access

The application is exposed through the Istio Ingress Gateway NodePort.

```text
http://EC2-PUBLIC-IP:31295
```

Replace `EC2-PUBLIC-IP` with your EC2 public IPv4 address.

Ensure that the EC2 Security Group allows inbound TCP traffic on port `31295` before accessing the application externally.

---

## 🔐 Key DevOps Concepts Demonstrated

- Kubernetes Deployments and Services
- Containerization using Docker
- Kubernetes namespaces
- Istio Ingress Gateway
- Istio VirtualService
- Istio DestinationRule
- Subset-based routing
- Weighted traffic distribution
- Canary deployment strategy
- Progressive delivery
- Application promotion
- Application rollback
- HTTP-based deployment validation

---

## 🎯 Project Outcome

Successfully implemented a Kubernetes progressive delivery platform using K3s and Istio.

The platform demonstrates controlled application releases by routing traffic between stable and canary versions, validating traffic distribution, and supporting promotion and rollback through Istio VirtualService configurations.

This project demonstrates practical DevOps skills in container orchestration, service mesh configuration, cloud infrastructure, and progressive application delivery.

---

## 👨‍💻 Author

**Tejas Gaynar**

GitHub: [@tejas-gaynar61](https://github.com/tejas-gaynar61)

Project Repository: [NEXUS-CANARY](https://github.com/tejas-gaynar61/NEXUS-CANARY)

---

⭐ If you find this project useful, consider giving the repository a star!

