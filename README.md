# silokit/module-gateway: Gateway

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `gateway` (`$kit->extension('gateway')`) |
| **Composer** | `silokit/module-gateway` |
| **Platform** | Infrastructure Platform |
| **Scheduled** | Gate 4 ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-gateway`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.2; this module approved by the BDFL on 3 Dec 2026 ([D37](https://github.com/Silokit/docs/blob/main/decisions.md#d37)) |

## 1. Purpose

Provide gateway and ingress abstractions for application and tenant traffic, with safe reloads and automatic rollback to the last known good configuration.

## 2. What this module must achieve

- Route and upstream configuration contracts
- Gateway policy integration
- Configuration generation and validation
- Safe publication and reload
- Health checks and last-known-good rollback
- Route and gateway observability

## 3. Scope and ownership

Ingress route definitions and gateway configuration versions.

## 4. Non-responsibilities

- Tenant routing authority, which stays with Core
- Provider-specific configuration (adapters)

## 5. Consumers

`module-deploy` (rollout), `module-domain` (domain connections), `module-frontend`. Applications never import this module's classes: they reach it through Core
(`$kit->extension('gateway')`), and `silokit module install gateway` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- `module-observability` for health
- Gateway adapters (for example Nginx)

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `gateway.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `GatewayExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Proposed: `gateway.config_published`, `gateway.rolled_back`. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

A route never decides which Silo a request belongs to; the `X-Silo-Id` header stays a request, not a trust.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Configuration versions in the Hub. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

Invalid configuration never goes live; a failed reload rolls back.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/Gateway/GatewayExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §10.2.
2. Define route and upstream contracts
3. Build validation and last-known-good rollback with a test adapter
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- First gateway product to support
- Every interface below is proposed until it is approved in `Silokit/contracts`.
