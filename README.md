
# NEXUS CANARY
### Kubernetes Progressive Delivery Platform

NEXUS CANARY is a Kubernetes progressive delivery project that demonstrates canary deployments using K3s and Istio.

## Project Overview

The platform deploys two application versions:

- Stable v1: production application
- Canary v2: new application release

Istio manages traffic distribution between both versions without requiring application downtime.

## Technology Stack

- AWS EC2
- Ubuntu
- Kubernetes K3s
- Istio Service Mesh
- Docker
- NGINX
- YAML

## Architecture

Client Traffic
      |
      v
Kubernetes Service
      |
      v
Istio VirtualService
      |
      |--- 80% ---> Stable Application v1
      |
      |--- 20% ---> Canary Application v2

## Features

- Kubernetes deployments with multiple replicas
- Istio automatic sidecar injection
- Version-based traffic routing
- Weighted traffic splitting
- Canary promotion to 100%
- Rollback to stable version
- HTTP traffic testing

## Traffic Testing Results

Initial 50-request test:

- Stable v1: 44 requests
- Canary v2: 6 requests

500-request test:

- Stable v1: 406 requests (81.2%)
- Canary v2: 94 requests (18.8%)

Promotion test:

- Canary v2: 50/50 requests

Rollback test:

- Stable v1: 50/50 requests

## Kubernetes Manifests

| File | Purpose |
|---|---|
| stable-deployment.yaml | Stable v1 deployment |
| canary-deployment.yaml | Canary v2 deployment |
| service.yaml | Kubernetes Service |
| destination-rule.yaml | Istio subsets |
| virtual-service.yaml | 80/20 traffic routing |
| virtual-service-promote.yaml | Promote v2 |
| virtual-service-rollback.yaml | Rollback to v1 |

## Deployment Commands

Apply the application resources:

```bash
kubectl apply -f k8s/stable-deployment.yaml
kubectl apply -f k8s/canary-deployment.yaml
kubectl apply -f k8s/service.yaml
```

Apply Istio routing:

```bash
kubectl apply -f k8s/destination-rule.yaml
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

DevOps / Cloud / Kubernetes Project
