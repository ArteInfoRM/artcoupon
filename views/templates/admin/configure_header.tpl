{*
 * Art Coupon - configuration header
 *
 * @author    Tecnoacquisti.com
 * @copyright 2009-2026 Arte e Informatica
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 *}

<link rel="stylesheet" href="{$artcoupon_css_url|escape:'html':'UTF-8'}">
<div class="panel artcoupon-admin-header">
    <div class="artcoupon-admin-header-main">
        <img src="{$artcoupon_module_logo_url|escape:'html':'UTF-8'}"
             alt="{$artcoupon_module_display_name|escape:'html':'UTF-8'}"
             class="artcoupon-admin-logo" width="72">
        <div class="artcoupon-admin-title">
            <h2>{$artcoupon_module_display_name|escape:'html':'UTF-8'}</h2>
            <p>{$artcoupon_module_description|escape:'html':'UTF-8'}</p>
            <span class="label label-default">v{$artcoupon_module_version|escape:'html':'UTF-8'}</span>
        </div>
    </div>
    <div class="artcoupon-admin-header-actions">
        <a href="{$artcoupon_readme_url|escape:'html':'UTF-8'}" class="btn btn-default"
           target="_blank" rel="noopener noreferrer">
            <i class="icon icon-book"></i>
            {l s='Open README' mod='artcoupon'}
        </a>
        <a href="{$artcoupon_changelog_url|escape:'html':'UTF-8'}" class="btn btn-default"
           target="_blank" rel="noopener noreferrer">
            <i class="icon icon-list"></i>
            {l s='Open changelog' mod='artcoupon'}
        </a>
    </div>
</div>
