---
name: silokit-module-gateway
description: Use when an app needs: Ingress routes, safe reload and last-known-good rollback. Not yet built (skeleton).
---

1. Reach this module only through Core: `$kit->extension('gateway')`. Never import its classes.
2. It is a skeleton. Don't call anything beyond the Registry entry until its contracts exist.
3. It does not own: Tenant routing authority (Core).
