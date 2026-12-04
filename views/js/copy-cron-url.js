/**
 * @author    Tecnoacquisti.com <helpdesk@tecnoacquisti.com>
 * @copyright 2009-2026 Arte e Informatica
 * @license   https://opensource.org/license/mit/ MIT License
 */
(() => {
  const button = document.getElementById('artcoupon-copy-url');
  const input = document.getElementById('artcoupon-cron-url');
  const status = document.getElementById('artcoupon-copy-status');

  button.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(input.value);
      status.textContent = status.dataset.success;
    } catch {
      input.focus();
      input.select();
      status.textContent = status.dataset.manual;
    }
  });
})();
