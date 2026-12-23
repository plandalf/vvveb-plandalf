(() => {
	const components = Vvveb.ComponentsGroup.Plandalf = [];
	const field = (name, key, options) => ({
		name, key, htmlAttr: 'data-pd-' + key, col: 12, inline: false,
		inputtype: options ? SelectInput : TextInput,
		data: options ? {options: Object.entries(options).map(([value, text]) => ({value, text}))} : {}
	});
	const notice = (key, text) => ({
		name: '', key, col: 12, inputtype: NoticeInput, data: {type:'info', title:'', text}
	});
	const link = () => field('Checkout link', 'link');
	const timer = () => field('Timer slug', 'timer');
	const help = () => notice('shop', 'Deadline timers need your shop’s own Plandalf host.');
	const mode = () => [
		field('Mode', 'mode', {'':'Site default', live:'Live', test:'Test'}),
		notice('domains', "Add your site's address in Plandalf under Settings &gt; Advanced &gt; Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.")
	];
	function add(kind, name, description, properties) {
		const id = 'plandalf/' + kind;
		const attr = 'data-pd-kind-' + kind;
		components.push(id);
		Vvveb.Components.add(id, {
			name, description, attributes:[attr], image:'../../plugins/plandalf/plandalf.png',
			html:'<div ' + attr + '="1"></div>', properties
		});
	}
	add('checkout','Buy button','Open a Checkout from a button.', [
		link(), field('Button text','label'),
		field('Opens as','frame',{modal:'Centred box',slideout:'Panel from the side',bottom:'Sheet from the bottom',fullscreen:'Full screen'}),
		field('Checkout size','size',{standard:'Standard',compact:'Compact',wide:'Wide',fullscreen:'Full screen'}),
		field('Alignment','align',{left:'Left',center:'Centre',right:'Right'}),
		field('CSS class','class'),timer(),help(),...mode()
	]);
	add('embed','Inline Checkout','Show a Checkout in the page.',[link(),...mode()]);
	add('timer','Deadline timer','Show the time left before a deadline.',[
		timer(),field('Shows as','frame',{inline:'In the page',bar:'Floating bar',banner:'Strip at the top of the page'}),help()
	]);

	function slug(value) {
		return /^[a-zA-Z0-9_-]+$/.test(value || '');
	}
	function valid(value) {
		if (slug(value)) return true;
		try {
			const url = new URL(value);
			return /^https?:\/\//i.test(value) && !url.username && !url.password &&
				!/[\s\\]/.test(value) && slug(url.pathname.split('/').filter(Boolean).pop());
		} catch { return false; }
	}
	window.addEventListener('Vvveb.iframe.loaded', ({detail: doc}) => {
		const style = new doc.defaultView.CSSStyleSheet();
		doc.adoptedStyleSheets = [...doc.adoptedStyleSheets, style];
		function refresh() {
			let css = '';
			for (const id of components) {
				const item = Vvveb.Components.get(id);
				document.querySelectorAll('li[data-type="' + id + '"]').forEach(li => li.title = item.description);
				const selector = '[' + item.attributes[0] + ']';
				css += selector + '::before{display:block;padding:1em;background:#e0f6f4;color:#123;content:"' + item.name + '"}';
				doc.querySelectorAll(selector).forEach(node => {
					const {pdTimer, pdLink} = node.dataset;
					const error = !id.endsWith('/timer') && !valid(pdLink) ? 'Enter a Checkout link or slug' :
						(id.endsWith('/timer') || pdTimer) && !slug(pdTimer) ? 'Enter a valid Timer slug' : '';
					if (error) {
						const index = Array.from(node.parentElement.children).indexOf(node) + 1;
						// Keep editor diagnostics out of saved markup.
						const path = [];
						for (let p = node.parentElement; p.parentElement; p = p.parentElement) {
							path.unshift(':nth-child(' + (Array.from(p.parentElement.children).indexOf(p)+1) + ')');
						}
						css += path.join(' > ') + ' > ' + selector + ':nth-child(' + index + ')::before{content:"' + item.name + ' · ' + error + '"}';
					}
				});
			}
			style.replaceSync(css);
		}
		refresh();
		new MutationObserver(refresh).observe(doc.body,{childList:true,subtree:true,attributes:true,attributeFilter:['data-pd-link','data-pd-timer']});
	});
})();
