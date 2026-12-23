<?php

require __DIR__ . '/../Markup.php';
use Plandalf\Markup;

function check($ok) {
	if (!$ok) {
		throw new RuntimeException('Failed line ' . debug_backtrace()[0]['line']);
	}
}
foreach (['evil.dev', 'foo.plandalf.dev@evil.com', 'x".plandalf.dev', 'plandalf.dev', '-x.plandalf.dev'] as $bad) {
	check(!Markup::host($bad));
}
foreach (['', '../bad', 'https://example.com/', '<script>', 'a"onclick="x'] as $bad) {
	check(!Markup::render('checkout', ['link' => $bad]));
	check(!Markup::render('timer', ['timer' => $bad]));
}
$b = Markup::render('checkout', ['link' => 'https://example.com/pay/item/?a=b', 'class' => '" bad="', 'label' => '<x>', 'timer' => 'sale'], 'test');
foreach (['present="item"', 'mode="test"', '&lt;x&gt;', '&quot;', 'apply-promo="sale"'] as $value) {
	check(str_contains($b, $value));
}
check(!str_contains($b, ' bad="'));
check(str_contains(Markup::render('embed', ['link' => 'x']), 'mount="x"'));
check(str_contains(Markup::render('timer', ['timer' => 'x']), 'frame="inline"'));
$host = 'admin.plandalf.dev';
$page = Markup::script($b . $b . '</body>', $host, false);
check(substr_count(Markup::script($page, $host, false), 'sdk.js') === 1);
check(Markup::script('</body>', $host, false) === '</body>');
check(str_contains(Markup::script('</body>', $host, true), 'script async'));
$html = trim(stream_get_contents(STDIN));
$out = Markup::page($html . '</body>', []);
foreach (['text-align: right', 'class="gold"', '>Join</button>', 'frame="fullscreen"', 'size="fullscreen"', 'apply-promo="sale"', 'mount="item"', 'promo="sale" data-plandalf-frame="banner"'] as $part) {
	check(str_contains($out, $part));
}
check(substr_count($out, 'mode="test"') === 2 && substr_count($out, 'sdk.js') === 1);
check(Markup::page($html, ['host'=>'bad']) === '');
check(Markup::page(str_replace('sale','../', $html), []) !== $out);
check(!str_contains(Markup::page(str_replace('sale','../', $html), []), 'promo='));
foreach (['frame'=>Markup::OPEN,'size'=>Markup::SIZE,'align'=>Markup::ALIGN,'mode'=>Markup::MODES] as $key=>$options) {
	foreach ($options as $value=>$label) {
		$button = Markup::page('<div data-pd-kind-checkout="1" data-pd-link="item" data-pd-'.$key.'="'.$value.'"></div>', []);
		check(str_contains($button, $key === 'align' ? "text-align: $value" : "$key=\"$value\""));
	}
}
foreach (Markup::SHOW as $value=>$label) {
	check(str_contains(Markup::page('<div data-pd-kind-timer="1" data-pd-timer="spring" data-pd-frame="'.$value.'"></div>', []), 'frame="'.$value.'"'));
}
echo "OK
";
