# Genaker_SecuritySave

Observes model save and config save to check for suspicious content (XSS, eval injection patterns).

## Monitored models

- **cms_block** — `content`
- **cms_page** — `content`, `title`
- **core_config_data** — `value` (config save via admin)

## Patterns

Same patterns as Hammer IntegrityCheck: eval_atob, eval_fromCharCode, javascript_url, onerror_eval, unescape, etc.

## Pattern whitelist

Stores > Configuration > Genaker > Security Save: comma-separated pattern names to ignore (e.g. `eval_atob`, `javascript_url`). Whitelisted patterns are not logged.

## Incident log

Admin: System > Security Save > Incident Log — Lists detected incidents with mass delete and per-row delete.

## Enable

```bash
bin/magento module:enable Genaker_SecuritySave
bin/magento setup:upgrade
bin/magento cache:flush
```

## Events

- `model_save_after` — catches CMS block/page save and config save (Config\Value → core_config_data). Incidents logged to `genaker_securitysave_incident_log`.
