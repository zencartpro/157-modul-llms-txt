<?php
 /**
 * Automatic LLMs.txt Generator for Zen Cart German 1.5.7k
 * Zen Cart German Version - www.zen-cart-pro.at
 * @requires    Zen Cart 1.5.7k German and PHP 8.4.x
 * @author      dbltoe
 * see https://github.com/dbltoe/Automatic_LLMs_Txt_Generator
 * @copyright   2026
 * @license     GNU General Public License (GPL) - https://www.gnu.org/licenses/gpl-3.0.html
 * @version     1.0.9
 * @updated     2026-12-25 - webchills for Zen Cart German 
 * Automatic LLMs.txt Generator -- storefront autoloader configuration.
 *
 * Breakpoint 1000 runs after every observer is attached, including those that
 * other plugins register at 999 (Scheduled Events Pro does), so whatever they
 * add on NOTIFY_LLMSTXT_RENDER_END is in a rebuild triggered by a page view.
 * The page itself has not started, so the init script can keep a published
 * llms.txt file up to date without touching the page being served.
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

$autoLoadConfig[1000][] = [
    'autoType' => 'init_script',
    'loadFile' => 'init_llms_txt.php',
];
