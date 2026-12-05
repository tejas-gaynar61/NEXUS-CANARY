# NEXUS CANARY
### Kubernetes Progressive Delivery Platform

A cloud-native progressive delivery platform built using Kubernetes (K3s), Istio Service Mesh, Docker, and AWS EC2.

NEXUS CANARY demonstrates how production applications can safely release new versions using canary deployments, weighted traffic routing, promotion, and rollback.

## Architecture

```text
                 BROWSER / CLIENT
                        |
                        v
               AWS EC2 PUBLIC IP
                   Port 31295
                        |
                        v
              ISTIO INGRESS GATEWAY
                        |
                        v
                ISTIO VIRTUALSERVICE
                        |
                WEIGHTED ROUTING
                   /         \
                  /           \
              80%               20%
               |                 |
               v                 v
        STABLE APP V1      CANARY APP V2
        (Production)       (New Release)
               |                 |
               v                 v
          Kubernetes        Kubernetes
           Deployment        Deployment
```

## Project Overview

The platform deploys two versions of an NGINX application:

- Stable v1: Existing production version.
- Canary v2: New application release.

Istio controls incoming traffic and distributes requests between both versions using weighted routing.

The canary release can be promoted to 100% or rolled back to the stable version.

## Technology Stack

- AWS EC2
- Ubuntu
- Kubernetes K3s
- Istio Service Mesh
- Docker
- NGINX
- Kubernetes YAML
- Git and GitHub

## Key Features

- Kubernetes application deployments
- Istio automatic sidecar injection
- Istio Ingress Gateway
- External HTTP traffic routing
- Weighted traffic distribution
- 80/20 canary deployment
- 100% canary promotion
- 100% stable rollback
- Request distribution testing

## Traffic Testing Results

### Initial 80/20 Traffic Split

500 HTTP requests:

| Application | Requests | Percentage |
|---|---:|---:|
| Stable v1 | 406 | 81.2% |
| Canary v2 | 94 | 18.8% |

### Canary Promotion

50 requests:

- Canary v2: 50 requests
- Traffic: 100%

### Rollback

50 requests:

- Stable v1: 50 requests
- Traffic: 100%

## Kubernetes Manifests

| File | Purpose |
|---|---|
| stable-deployment.yaml | Stable v1 deployment |
| canary-deployment.yaml | Canary v2 deployment |
| service.yaml | Kubernetes Service |
| destination-rule.yaml | Istio version subsets |
| virtual-service.yaml | 80/20 traffic routing |
| virtual-service-promote.yaml | Promote canary |
| virtual-service-rollback.yaml | Roll back to stable |
| gateway.yaml | Istio Ingress Gateway configuration |

## Deployment Commands

Deploy application resources:

```bash
kubectl apply -f k8s/stable-deployment.yaml
kubectl apply -f k8s/canary-deployment.yaml
kubectl apply -f k8s/service.yaml
```

Configure Istio routing:

```bash
kubectl apply -f k8s/destination-rule.yaml
kubectl apply -f k8s/gateway.yaml
kubectl apply -f k8s/virtual-service.yaml
```

Promote canary:

```bash
kubectl apply -f k8s/virtual-service-promote.yaml
```

Rollback:

```bash
kubectl apply -f k8s/virtual-service-rollback.yaml
```

## Author

DevOps | Cloud | Kubernetes | Progressive Delivery

GitHub: https://github.com/tejas-gaynar61
