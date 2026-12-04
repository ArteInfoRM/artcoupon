# Security policy

Report suspected vulnerabilities in Art Coupon privately to Tecnoacquisti.com® at [helpdesk@tecnoacquisti.com](mailto:helpdesk@tecnoacquisti.com). Include the module, PrestaShop and PHP versions, the expected scope, observed impact and steps with synthetic data. Keep unpatched reports private. Exclude credentials, coupon exports and personal data. When access is necessary, use the [secure credential transfer instructions](https://www.tecnoacquisti.com/it/content/19-come-inviare-le-tue-password).

## Deployment

Give access to the configuration and scheduler only to administrators trusted across all shops sharing this database. Use transactional tables such as InnoDB. Use HTTPS and protect the bearer credential and scheduler logs. A key placed in a URL can be recorded by access logs, proxies and browser history. The credential depends on the installation secret. Contact support if it is exposed; changing a shop-wide secret requires platform-wide impact assessment. Revoking the job's network access can contain an exposure while it is investigated.

## Updates

The local review covers the 1.2.0 source described in README.md. For release-specific fixes, affected versions, update instructions and current support terms, contact the [help center](https://help.tecnoacquisti.com). A security support end date for this historical line has not been published here. Security reports and applicable updates are handled separately from commercial assistance.
