<?php
namespace Vvveb\Plugins\Plandalf\Controller;

use Plandalf\Markup;
use Vvveb\Controller\Base;
use Vvveb\System\CacheManager;

class Settings extends Base {
	public function save(): void {
		$post = $this->request->post;
		$host = is_string($post['host'] ?? null) ? strtolower(trim($post['host'])) : '';
		$mode = $post['mode'] ?? null;
		if (!Markup::host($host) || !is_string($mode) || !isset(Markup::MODES[$mode])) {
			$this->view->errors[] = 'Enter a host ending in .plandalf.dev and choose Live or Test.';
		} else {
			$always = empty($post['always']) ? '0' : '1';
			\Vvveb\setMultiSetting('plandalf', compact('host', 'mode', 'always'), $this->global['site_id']);
			CacheManager::clearPageCache();
			$this->view->success[] = 'Settings saved.';
		}
		$this->index();
	}

	public function index(): void {
		$this->view->pd = \Vvveb\getSetting('plandalf', null, [], $this->global['site_id']) ?: [];
	}
}
