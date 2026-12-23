const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const components = {};
const context = {
	Vvveb: { ComponentsGroup: {}, Components: {add:(id,c)=>components[id]=c, get:id=>components[id]} },
	TextInput: {}, SelectInput: {}, NoticeInput: {}, window:{addEventListener(){}}
};
const builder = '.sandbox/site/public/js/vvvebjs/builder.js';
if (fs.existsSync(builder)) {
	const src = fs.readFileSync(builder,'utf8');
	const start = src.indexOf('Vvveb.Components = {');
	vm.runInNewContext(src.slice(start,src.indexOf('\n};',start)+3), context);
}
vm.runInNewContext(fs.readFileSync('public/editor.js','utf8'),context);
const {Components,ComponentsGroup} = context.Vvveb;
assert.equal(ComponentsGroup.Plandalf.length,3);
const result=[];
for (const id of ComponentsGroup.Plandalf) {
	const c=Components.get(id);
	assert(c.description);
	if (Components.matchNode) assert.equal(Components.matchNode({tagName:'DIV',attributes:[{name:c.attributes[0],value:'1'}]}),c);
	const names=new Set();
	let html=c.html;
	for(const p of c.properties.filter(p=>p.htmlAttr)) {
		assert(!names.has(p.name));
		names.add(p.name);
		const value = p.data.options?.at(-1).value ?? {timer:'sale',link:'https://shop.example/c/item',label:'Join',class:'gold'}[p.key];
		assert(value);
		html=html.replace('></div>', ' '+p.htmlAttr+'="'+value+'"></div>');
	}
	result.push(html);
}
console.log(result.join(''));
