<?php
/*
Name: Plandalf
Slug: plandalf
Category: tools
Url: https://plandalf.com
Description: Add Buy buttons, inline Checkouts and Deadline timers in the page builder.
Thumb: plandalf.png
Author: Plandalf
Version: 1.0.0
Author url: https://plandalf.com
Settings: /admin/index.php?module=plugins/plandalf/settings
*/

use Plandalf\Markup;
use Vvveb\System\Core\Response;

defined('V_VERSION') or exit;
require_once __DIR__ . '/Markup.php';

if (APP === 'admin') {
	Vvveb\System\Event::on('Vvveb\Controller\Base', 'init-menu', 'plandalf', static function ($menu) {
		$menu['plugins']['items']['plandalf'] = [
			'name' => 'Plandalf',
			'url' => Vvveb\adminPath() . 'index.php?module=plugins/plandalf/settings',
			'icon-img' => PUBLIC_PATH . 'plugins/plandalf/plandalf.png',
		];
		return [$menu];
	});
	Response::getInstance()->addFilter(static function ($html) {
		if (!is_string($html) || !str_contains($html, 'id="components-html"')) {
			return $html;
		}
		$src = htmlspecialchars(PUBLIC_PATH . 'plugins/plandalf/editor.js', ENT_QUOTES);
		return preg_replace('~(<script\b[^>]*id="components-html"[^>]*></script>)~i',
			'$1<script data-ajax-reload="1" src="' . $src . '"></script>', $html, 1);
	});
} elseif (APP === 'app' && !Vvveb\isEditor()) {
	Response::getInstance()->addFilter(static function ($html) {
		if (!is_string($html) || stripos($html, '</body>') === false) {
			return $html;
		}
		return Markup::page($html, Vvveb\getSetting('plandalf', null, []) ?: []);
	});
}
