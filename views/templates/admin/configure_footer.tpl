{*
 * Art Coupon - configuration credits and copyright
 *
 * @author    Tecnoacquisti.com
 * @copyright 2009-2026 Arte e Informatica
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 *}

<div class="panel artcoupon-admin-footer">
    <div class="panel-heading">
        <i class="icon icon-code"></i>
        {l s='Credits' mod='artcoupon'}
    </div>
    <div class="artcoupon-admin-footer-body">
        <div class="artcoupon-admin-footer-copy">
            <h4>
                <strong>{l s='We provide customized solutions to help you develop your online business.' mod='artcoupon'}</strong>
            </h4>
            <p>
                {l s='Tecnoacquisti.com® helps businesses sell their products online with modern and reliable systems.' mod='artcoupon'}<br>
                {l s='We are a PrestaShop partner developing modules, services and solutions for your online sales needs.' mod='artcoupon'}
            </p>
            <p class="artcoupon-admin-footer-links">
                <a href="{$artcoupon_modules_url|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer">
                    {l s='PrestaShop Modules' mod='artcoupon'}
                </a>
                <span>|</span>
                <a href="{$artcoupon_assistance_url|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer">
                    {l s='Assistance' mod='artcoupon'}
                </a>
                <span>|</span>
                <a href="{$artcoupon_checkup_url|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer">
                    {l s='Check-UP' mod='artcoupon'}
                </a>
                <span>|</span>
                <a href="{$artcoupon_hosting_url|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer">
                    {l s='Hosting PrestaShop' mod='artcoupon'}
                </a>
            </p>
            <p class="artcoupon-admin-footer-legal">
                {l s='Tecnoacquisti.com® is a registered trademark of Arte e Informatica.' mod='artcoupon'}<br>
                &copy; 2009-{$artcoupon_copyright_year|intval} Arte e Informatica di Loris Modena e C. s.a.s.
            </p>
        </div>
        <a href="{$artcoupon_website_url|escape:'html':'UTF-8'}" class="artcoupon-admin-footer-logo-link"
           target="_blank" rel="noopener noreferrer">
            <img src="{$artcoupon_footer_logo_url|escape:'html':'UTF-8'}"
                 alt="Tecnoacquisti.com" class="artcoupon-admin-footer-logo" width="350">
        </a>
    </div>
</div>
