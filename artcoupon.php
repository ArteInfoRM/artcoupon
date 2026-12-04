<?php
/**
 *  2009-2017 Arte e Informatica
 *
 *  For support feel free to contact us on our website at https://www.tecnoacquisti.com
 *
 *  @author    Tecnoacquisti.com <helpdesk@tecnoacquisti.com>
 *  @copyright 2009-2016 Arte e Informatica
 *  @license   MIT, see LICENSE
 *
 *  @version   1.2.0
 */
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

if (!defined('_PS_VERSION_')) {
    exit;
}

class ArtCoupon extends Module
{
    public const SETTINGS_KEY = 'ARTCOUPON_RULE_SETTINGS';
    public const DEFAULT_PREFIXES = 'SP, FLW, FID, description:ABD';

    public function __construct()
    {
        $this->name = 'artcoupon';
        $this->tab = 'advertising_marketing';
        $this->version = '1.2.0';
        $this->author = 'Tecnoacquisti.com';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = ['min' => '1.7.8.0', 'max' => '9.99.99'];

        parent::__construct();

        $this->displayName = $this->l('Art Coupon uncombinable cart rules');
        $this->description = $this->l('Applies combination restrictions to matching cart rules.');
    }

    public function install()
    {
        return parent::install() && $this->registerCouponHooks();
    }

    public function registerCouponHooks()
    {
        return $this->registerHook([
            'actionAdminCartRulesControllerSaveAfter',
            'actionAfterCreateDiscountFormHandler',
            'actionAfterUpdateDiscountFormHandler',
        ]);
    }

    public function hookActionAdminCartRulesControllerSaveAfter($params)
    {
        if (isset($params['return']) && $params['return'] instanceof CartRule) {
            $this->applySavedRule($params['return']->id);
        }
    }

    public function hookActionAfterCreateDiscountFormHandler($params)
    {
        $this->applySavedRule($params['id']);
    }

    public function hookActionAfterUpdateDiscountFormHandler($params)
    {
        $this->applySavedRule($params['id']);
    }

    private function applySavedRule($id)
    {
        if (!Validate::isUnsignedId($id) || (int) $id < 1) {
            throw new PrestaShopException('Invalid saved cart rule ID.');
        }
        $this->applyCouponRules('none', (int) $id);
    }

    public static function getCronKey()
    {
        return hash_hmac('sha256', 'artcoupon/coupon/v1', _COOKIE_KEY_);
    }

    public function applyCouponRules($code, $id = null)
    {
        if (!is_string($code) || trim($code) === '' || !preg_match('/\A[\p{L}\p{N}_. -]{1,254}\z/u', $code)) {
            throw new InvalidArgumentException('Invalid coupon prefix');
        }

        $settings = $this->getRuleSettings();
        if ($settings['mode'] === 'disabled') {
            return [];
        }

        $condition = '1 = 1';
        if ($settings['mode'] === 'prefix') {
            $prefixes = $this->parsePrefixes($settings['prefixes'], true);
            if ($code !== 'none') {
                $prefixes['code'][] = $code;
            }
            $conditions = [];
            foreach ($prefixes as $field => $values) {
                foreach (array_unique($values) as $prefix) {
                    $conditions[] = 'LEFT(' . $field . ', ' . (int) Tools::strlen($prefix) . ") = '" . pSQL($prefix) . "'";
                }
            }
            $condition = implode(' OR ', $conditions);
        }

        $db = Db::getInstance();
        if ($id !== null) {
            $condition = 'id_cart_rule = ' . (int) $id . ' AND (' . $condition . ')';
        }

        $connection = $db->getLink();
        $nested = $connection instanceof PDO && $connection->inTransaction();
        if (!$db->execute($nested ? 'SAVEPOINT artcoupon_rules' : 'START TRANSACTION')) {
            throw new PrestaShopException('Coupon restrictions could not be updated.');
        }
        try {
            $rules = $db->executeS('SELECT id_cart_rule FROM ' . _DB_PREFIX_ . 'cart_rule WHERE '
                . $condition . ' ORDER BY id_cart_rule FOR UPDATE', true, false);
            if (!is_array($rules)) {
                throw new RuntimeException();
            }
            foreach (array_chunk($rules, 250) as $batch) {
                $ids = implode(',', array_map('intval', array_column($batch, 'id_cart_rule')));
                if (!$db->execute('UPDATE ' . _DB_PREFIX_ . 'cart_rule SET cart_rule_restriction = 1 WHERE id_cart_rule IN (' . $ids . ')')
                    || !$db->execute('DELETE FROM ' . _DB_PREFIX_ . 'cart_rule_combination WHERE id_cart_rule_1 IN ('
                        . $ids . ') OR id_cart_rule_2 IN (' . $ids . ')')) {
                    throw new RuntimeException();
                }
            }
            if (!$db->execute($nested ? 'RELEASE SAVEPOINT artcoupon_rules' : 'COMMIT')) {
                throw new RuntimeException();
            }
        } catch (Throwable $error) {
            $db->execute($nested ? 'ROLLBACK TO SAVEPOINT artcoupon_rules' : 'ROLLBACK');
            throw new PrestaShopException('Coupon restrictions could not be updated.');
        }

        return $rules;
    }

    private function parsePrefixes($input, $required)
    {
        $prefixes = ['code' => [], 'description' => []];
        if (!is_string($input) || Tools::strlen($input) > 2048) {
            throw new InvalidArgumentException();
        }
        if (!$required && trim($input) === '') {
            return $prefixes;
        }
        foreach (explode(',', $input) as $entry) {
            $entry = trim($entry);
            $field = 'code';
            if (strpos($entry, 'description:') === 0) {
                $field = 'description';
                $entry = trim(substr($entry, 12));
            }
            if (!preg_match('/\A[\p{L}\p{N}_. -]{1,254}\z/u', $entry)) {
                throw new InvalidArgumentException();
            }
            $prefixes[$field][] = $entry;
        }

        return $prefixes;
    }

    private function validateSettings($settings)
    {
        if (!isset($settings['mode'], $settings['prefixes'])
            || !in_array($settings['mode'], ['disabled', 'prefix', 'all'], true)) {
            throw new InvalidArgumentException();
        }
        $this->parsePrefixes($settings['prefixes'], $settings['mode'] === 'prefix');

        return $settings;
    }

    private function getRuleSettings()
    {
        $stored = Configuration::getGlobalValue(self::SETTINGS_KEY);
        if (!Configuration::hasKey(self::SETTINGS_KEY, null, 0, 0)) {
            return ['mode' => 'prefix', 'prefixes' => self::DEFAULT_PREFIXES];
        }

        return $this->validateSettings(json_decode($stored, true));
    }

    public function getContent()
    {
        $settings = $this->getRuleSettings();
        $tokenManager = null;
        if (version_compare(_PS_VERSION_, '9.0.0', '>=')) {
            $tokenManager = $this->getContainer()->get(CsrfTokenManagerInterface::class);
            $tokenId = 'artcoupon.settings.' . (int) $this->context->employee->id;
            $token = $tokenManager->getToken($tokenId)->getValue();
        } else {
            $token = Tools::getAdminTokenLite('AdminModules');
        }
        $message = '';
        $post = Request::createFromGlobals()->request->all();
        if (isset($post['artcoupon_save'])) {
            $submittedToken = $post['artcoupon_token'] ?? null;
            $validToken = is_string($submittedToken) && $submittedToken !== '' && ($tokenManager
                ? $tokenManager->isTokenValid(new CsrfToken($tokenId, $submittedToken))
                : hash_equals($token, $submittedToken));
            if (!$validToken || !$this->getPermission('configure')) {
                $message = $this->displayError($this->l('Permission denied.'));
            } else {
                try {
                    $candidate = $this->validateSettings([
                        'mode' => $post['artcoupon_mode'] ?? null,
                        'prefixes' => $post['artcoupon_prefixes'] ?? null,
                    ]);
                    if (Configuration::updateGlobalValue(self::SETTINGS_KEY, json_encode($candidate))) {
                        $settings = $candidate;
                        $message = $this->displayConfirmation($this->l('Settings saved.'));
                    } else {
                        $message = $this->displayError($this->l('Could not save settings.'));
                    }
                } catch (InvalidArgumentException $error) {
                    $message = $this->displayError($this->l('Check the mode and comma-separated prefixes. Each prefix must contain 1 to 254 letters, numbers, spaces, periods, underscores or hyphens.'));
                }
            }
        }
        $this->context->smarty->assign([
            'artcoupon_settings' => $settings,
            'artcoupon_token' => $token,
            'artcoupon_module_display_name' => html_entity_decode($this->displayName, ENT_QUOTES, 'UTF-8'),
            'artcoupon_module_description' => html_entity_decode($this->description, ENT_QUOTES, 'UTF-8'),
            'artcoupon_module_version' => $this->version,
            'artcoupon_module_logo_url' => $this->_path . 'logo.png',
            'artcoupon_readme_url' => $this->_path . 'documentation/README.html',
            'artcoupon_changelog_url' => $this->_path . 'documentation/CHANGELOG.html',
            'artcoupon_footer_logo_url' => $this->_path . 'views/img/logo-tecnoacquisti.svg',
            'artcoupon_website_url' => 'https://www.tecnoacquisti.com',
            'artcoupon_modules_url' => 'https://www.tecnoacquisti.com/it/13-moduli-prestashop',
            'artcoupon_assistance_url' => 'https://www.tecnoacquisti.com/it/servizi/79-ticket-di-assistenza-prestashop-certificata.html',
            'artcoupon_checkup_url' => 'https://www.tecnoacquisti.com/it/soluzioni-ecommerce/35-check-up-sito-web-e-o-ecommerce-per-valorizzare.html',
            'artcoupon_hosting_url' => 'https://www.tecnoacquisti.com/it/30-hosting-con-assistenza-prestashop',
            'artcoupon_copyright_year' => date('Y'),
            'artcoupon_copy_script_url' => $this->_path . 'views/js/copy-cron-url.js',
            'artcoupon_css_url' => $this->_path . 'views/css/configure.css',
        ]);
        $this->context->smarty->assign('artcoupon_url', $this->context->link->getModuleLink(
            $this->name,
            'cron',
            ['secure_key' => self::getCronKey()],
            true
        ));

        return $this->display(__FILE__, 'views/templates/admin/configure_header.tpl')
            . $message
            . $this->display(__FILE__, 'views/templates/admin/cron.tpl')
            . $this->display(__FILE__, 'views/templates/admin/configure_footer.tpl');
    }
}
