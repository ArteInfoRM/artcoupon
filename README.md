# Art Coupon

Art Coupon by Tecnoacquisti.com® maintains the native combination restrictions for matching cart rules. The module uses the existing PrestaShop database and creates no tables.

## Configuration and operation

PrestaShop manages voucher activation. Choose Disabled, Only coupons matching a prefix (default), or All coupons. The default list is `SP, FLW, FID, description:ABD`. Bare entries match code prefixes. Entries beginning with `description:` match description prefixes. Separate entries with commas. In prefix mode the cron accepts an extra code prefix for a single run, or uses the saved list when the parameter is omitted or set to `code=none`. All coupons includes automatic rules with an empty code. Disabled skips subsequent processing. Saving this installation-wide policy does not run the job or restore combinations previously removed. Existing database collation determines case sensitivity.

The maintenance job acts across the installation, including shared rules. The historical `id_shop` URL parameter does not limit its changes. Back up the cart rule and combination tables before enabling the job. Restoring deleted combinations requires a backup. Uninstalling removes the module registration; it does not restore previous links.

## Saving a cart rule

After creating or editing a cart rule in the legacy back office or the PrestaShop 9.2 Discounts form, the module checks the saved ID against the saved policy. A match sets the restriction and clears both directions of its combination links after the platform has saved the associations. An unrelated coupon keeps its native settings. Changing a code or description so that it stops matching does not reconstruct previously removed links.

The optional scheduler prefix applies to that invocation only. Use the job to reconcile existing rules, imports and links recreated by other operations. In the native cart validation, the pairwise restriction applies when both vouchers have their restriction enabled. PrestaShop 9.2 can also apply its discount-type compatibility settings.

## Updating an existing schedule

Copy the native module-controller URL from the authorized back office into each schedule. Replace any schedule that calls the retired artcoupon-coupon.php script with this controller URL. Send the request over HTTPS. Prefer a Bearer authorization header for authentication. The displayed URL also works. Use only a prefix of 1–254 letters, digits, spaces, periods, underscores or hyphens, containing at least one non-space character. The response is plain text. A rejected request returns HTTP 400 or 403 and a database failure returns HTTP 500.

## Verified environments

Development checks covered PrestaShop 1.7.8.x (1.7.8.11 with PHP 7.4.33), PrestaShop 8.x (8.2.5 with PHP 8.1.34) and PrestaShop 9.x (9.2.1 with PHP 8.5.12). Supported series: PrestaShop 1.7.8.x / 8.x / 9.x. These checks covered the mounted module source. See SECURITY.md for reporting and support contacts, THIRD-PARTY-NOTICES.md for dependencies, and LICENSE for the MIT terms.
