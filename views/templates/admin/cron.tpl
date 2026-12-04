{*
 * @author    Tecnoacquisti.com <helpdesk@tecnoacquisti.com>
 * @copyright 2009-2026 Arte e Informatica
 * @license   https://opensource.org/license/mit/ MIT License
 *}
<div class="panel">
  <h3>{l s='Coupon combination rules' mod='artcoupon'}</h3>
  <form method="post">
    <input type="hidden" name="artcoupon_token" value="{$artcoupon_token|escape:'html':'UTF-8'}">
    <div class="form-group">
      <label for="artcoupon-mode">{l s='Apply combination restrictions' mod='artcoupon'}</label>
      <select id="artcoupon-mode" name="artcoupon_mode" class="form-control">
        <option value="disabled"{if $artcoupon_settings.mode == 'disabled'} selected{/if}>{l s='Disabled' mod='artcoupon'}</option>
        <option value="prefix"{if $artcoupon_settings.mode == 'prefix'} selected{/if}>{l s='Only coupons matching a prefix' mod='artcoupon'}</option>
        <option value="all"{if $artcoupon_settings.mode == 'all'} selected{/if}>{l s='All coupons' mod='artcoupon'}</option>
      </select>
    </div>
    <div class="form-group">
      <label for="artcoupon-prefixes">{l s='Prefixes' mod='artcoupon'}</label>
      <textarea id="artcoupon-prefixes" name="artcoupon_prefixes" rows="2" maxlength="2048" aria-describedby="artcoupon-prefix-help">{$artcoupon_settings.prefixes|escape:'html':'UTF-8'}</textarea>
      <p class="help-block" id="artcoupon-prefix-help">{l s='Separate code prefixes with commas. Use description:ABD to match descriptions starting with ABD. Prefixes are used in prefix mode only.' mod='artcoupon'}</p>
    </div>
    <p>{l s='This setting applies to all shops. Saving settings affects future coupon saves and scheduled runs. All coupons includes automatic cart rules without a code.' mod='artcoupon'}</p>
    <div class="artcoupon-save-actions">
      <button type="submit" class="btn btn-primary" name="artcoupon_save" value="1">{l s='Save' mod='artcoupon'}</button>
    </div>
  </form>
</div>
<div class="panel">
  <h3>{l s='Scheduled coupon maintenance' mod='artcoupon'}</h3>
  <p>{l s='This job changes matching cart rules across the installation, including shared rules. Keep the URL private.' mod='artcoupon'}</p>
  <label for="artcoupon-cron-url">{l s='Cron URL' mod='artcoupon'}</label>
  <div class="artcoupon-cron-copy">
    <input id="artcoupon-cron-url" type="text" class="form-control" readonly spellcheck="false"
           value="{$artcoupon_url|escape:'html':'UTF-8'}">
    <button id="artcoupon-copy-url" type="button" class="btn btn-default">
      <i class="icon-copy" aria-hidden="true"></i> {l s='Copy URL' mod='artcoupon'}
    </button>
  </div>
  <p id="artcoupon-copy-status" role="status" aria-live="polite"
     data-success="{l s='URL copied.' mod='artcoupon'}"
     data-manual="{l s='URL selected. Use the copy command on your device.' mod='artcoupon'}"></p>
  <p>{l s='The cron uses the saved mode. In prefix mode, you can add a code prefix for one run with the optional code parameter. Matching rules lose their existing combination links.' mod='artcoupon'}</p>
</div>
<script src="{$artcoupon_copy_script_url|escape:'html':'UTF-8'}" defer></script>
