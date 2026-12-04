<?php
/**
 * @author    Tecnoacquisti.com <helpdesk@tecnoacquisti.com>
 * @copyright 2009-2026 Arte e Informatica
 * @license   https://opensource.org/license/mit/ MIT License
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class ArtcouponCronModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        header('Content-Type: text/plain; charset=UTF-8');
        header('Cache-Control: no-store');
        header('Referrer-Policy: no-referrer');

        $key = isset($_SERVER['HTTP_AUTHORIZATION']) && strpos($_SERVER['HTTP_AUTHORIZATION'], 'Bearer ') === 0
            ? substr($_SERVER['HTTP_AUTHORIZATION'], 7)
            : Tools::getValue('secure_key');
        if (!($this->module instanceof ArtCoupon) || !$this->module->active || !is_string($key) || !hash_equals(ArtCoupon::getCronKey(), $key)) {
            http_response_code(403);
            exit('Access denied');
        }

        try {
            $rules = $this->module->applyCouponRules(Tools::getValue('code', 'none'));
        } catch (InvalidArgumentException $error) {
            http_response_code(400);
            exit('Invalid coupon prefix');
        } catch (Throwable $error) {
            http_response_code(500);
            exit('Coupon update failed');
        }

        foreach ($rules as $rule) {
            echo 'Modified cart rule with id: ' . (int) $rule['id_cart_rule'] . PHP_EOL;
        }
        exit('OK');
    }
}
