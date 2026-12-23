<?php

namespace Plandalf;

final class Markup
{
	public const MODES = ['live' => 'Live', 'test' => 'Test'];
	public const OPEN = [
		'modal' => 'Centred box', 'slideout' => 'Panel from the side',
		'bottom' => 'Sheet from the bottom', 'fullscreen' => 'Full screen',
	];
	public const SHOW = [
		'inline' => 'In the page', 'bar' => 'Floating bar', 'banner' => 'Strip at the top of the page',
	];
	public const SIZE = [
		'standard' => 'Standard', 'compact' => 'Compact', 'wide' => 'Wide', 'fullscreen' => 'Full screen',
	];
	public const ALIGN = ['left' => 'Left', 'center' => 'Centre', 'right' => 'Right'];

	public static function host(?string $host): bool {
		return strlen($host ?? '') <= 253 && str_ends_with(strtolower($host ?? ''), '.plandalf.dev')
			&& filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false;
	}

	private static function _slug(string $input): string {
		return preg_match('/^[a-zA-Z0-9_-]+$/D', $input) ? $input : '';
	}

	public static function render(string $kind, array $args, ?string $default = null): string {
		$mode = $args['mode'] ?? '';
		$mode = isset(self::MODES[$mode]) ? $mode : ($default === 'test' ? 'test' : 'live');
		$link = trim($args['link'] ?? '');
		if (preg_match('~^https?://~i', $link)) {
			$link = filter_var($link, FILTER_VALIDATE_URL) && parse_url($link, PHP_URL_USER) === null ? basename((string)parse_url($link, PHP_URL_PATH)) : '';
		}
		$slug = self::_slug($link);
		$timer = self::_slug(trim($args['timer'] ?? ''));
		$frame = $args['frame'] ?? '';
		if ($kind === 'timer') {
			$frame = isset(self::SHOW[$frame]) ? $frame : 'inline';
			return $timer !== '' ? "<div data-plandalf-promo=\"$timer\" data-plandalf-frame=\"$frame\"></div>" : '';
		}
		if ($slug === '' || ($kind === 'checkout' && $timer === '' && !empty($args['timer']))) {
			return '';
		}
		if ($kind === 'embed') {
			return "<div style=\"isolation: isolate; width: 100vw; max-width: 100%\" data-plandalf-mount=\"$slug\""
				. " data-plandalf-mode=\"$mode\"></div>";
		}
		$frame = isset(self::OPEN[$frame]) ? $frame : 'modal';
		$size = $args['size'] ?? '';
		$size = isset(self::SIZE[$size]) ? $size : 'standard';
		$align = $args['align'] ?? '';
		$align = isset(self::ALIGN[$align]) ? $align : 'left';
		$class = htmlspecialchars(trim($args['class'] ?? "btn btn-primary"), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
		$label = htmlspecialchars(trim($args['label'] ?? '') ?: 'Buy now', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
		return "<div style=\"margin:1em 0; text-align: $align\"><button type=\"button\""
			. ($class !== '' ? " class=\"$class\"" : '')
			. ' style="float:none;width:auto;height:auto;line-height:1.4;background:#12645d;color:white;padding:.7em 1.3em;border:0;'
			. 'border-radius:4px;cursor:pointer"'
			. " data-plandalf-present=\"$slug\" data-plandalf-mode=\"$mode\" data-plandalf-frame=\"$frame\""
			. " data-plandalf-size=\"$size\"" . ($timer !== '' ? " data-plandalf-apply-promo=\"$timer\"" : '')
			. ">$label</button></div>";
	}

	public static function script(string $html, string $host, bool $always): string {
		$end = strripos($html, '</body>');
		if (
			$end === false || !self::host($host) || str_contains($html, '/js/plandalf-sdk.js')
			|| (!$always && !preg_match('/<(button|div) [^>]*data-plandalf-(present|mount|promo)="/', $html))
		) {
			return $html;
		}
		return substr_replace($html, '<script async src="https://' . $host . '/js/plandalf-sdk.js"></script>', $end, 0);
	}

	// The builder stores empty divs. Replace only these, leaving the theme intact.
	public static function page(string $html, array $settings): string {
		$host = $settings['host'] ?? 'admin.plandalf.dev';
		$valid = is_string($host) && self::host($host);
		$html = preg_replace_callback('~<div\s+((?:[^<>"\x27]++|"[^"]*"|\x27[^\x27]*\x27)*)>\s*</div>~i',
			static function ($match) use ($settings, $valid) {
				if (!str_contains($match[1], 'data-pd-')) {
					return $match[0];
				}
				$doc = new \DOMDocument();
				$doc->loadHTML('<?xml encoding="UTF-8"><div ' . $match[1] . '></div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
				$node = $doc->getElementsByTagName('div')->item(0);
				foreach (['checkout', 'embed', 'timer'] as $kind) {
					if (!$node?->hasAttribute('data-pd-kind-' . $kind)) {
						continue;
					}
					$args = [];
					foreach (['link','timer','label','class','align','size','mode','frame'] as $key) {
						if ($node->hasAttribute('data-pd-' . $key)) {
							$args[$key] = $node->getAttribute('data-pd-' . $key);
						}
					}
					return $valid ? self::render($kind, $args, $settings['mode'] ?? null) : '';
				}
				return $match[0];
			}, $html);
		return $valid ? self::script($html, $host, !empty($settings['always'])) : $html;
	}
}
