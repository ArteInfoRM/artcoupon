# Changelog

## [1.2.0] - 2026-12-04

- Support PrestaShop 1.7.8.x / 8.x / 9.x. Replace schedules targeting the retired artcoupon-coupon.php script with the controller URL shown in the module configuration.
- Make the cron code parameter optional and keep existing schedules using code=none compatible.
- Configure installation-wide coupon matching for back-office saves and scheduled runs. Choose disabled, a comma-separated prefix list, or all coupons.
- Route scheduled maintenance through a native module front controller. Apply the standard restrictions after back-office coupon creation and updates.
- Apply the MIT license to the publisher's module code and add security, dependency and operating documentation.
- Replace the truncated legacy cron credential with a stable full-length HMAC, accept a Bearer header, and reject malformed prefixes before accessing cart rule data. Existing schedules need the new credential.
- Group restriction and combination updates in one database transaction. Report database failures and return maintenance results as plain text.
- Remove the legacy voucher activation switch and its save handler. Show the automatic matching criteria and scheduler details in the back office.
- Add a copy button for the cron URL and provide nine back-office languages.
- Validate configuration form submissions using the native token manager on PrestaShop 9.

## 1.1.2

Historical source version. Its release date was not verified.
