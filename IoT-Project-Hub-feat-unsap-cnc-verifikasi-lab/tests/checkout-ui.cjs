// Run from the repository root with node --test tests/checkout-ui.cjs
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync('resources/views/user/checkout.blade.php', 'utf8')
    .split('<script>')[1].split('</script>')[0]
    .replace(/const initial = .*;/, 'const initial = [{type:"kit",id:2,qty:2}];');
test('address switching, multiple items, quantity, removal and totals', () => {
    const lines = {children: [], append(row) { this.children.push(row); }};
    const destination = {value:'11'};
    const addressFields = {querySelector:()=>({focus(){}})};
    const saved = {dataset:{address:'11'}};
    const elements = {lines, destination, addressFields, newAddress:{addEventListener(type,fn){this.onclick=fn}}, addItem:{}, total:{}};
    function cloneNode() {
        const inputs = [{},{},{}];
        const button = {};
        const select = {get selectedOptions() {
            return [{value:this.value, dataset:this.value === 'kit-2' ? {price:'20000',stock:'3'} : {}}];
        }};
        return {inputs,button,select,querySelectorAll:()=>inputs,
            querySelector:key => key==='select' ? select : key==='button' ? button : inputs[2],
            remove(){lines.children.splice(lines.children.indexOf(this),1);}};
    }
    elements.lineTemplate = {content:{firstElementChild:{cloneNode}}};
    vm.runInNewContext(source,{document:{getElementById:id=>elements[id],querySelectorAll:()=>[saved]}});
    assert.equal(addressFields.disabled,true);
    assert.equal(saved.hidden,false);
    elements.newAddress.onclick();
    assert.equal(addressFields.disabled,false);
    assert.equal(saved.hidden,true);
    destination.value='11';
    destination.onchange();
    assert.equal(addressFields.disabled,true);
    assert.equal(elements.total.textContent,'Rp40.000');
    elements.addItem.onclick();
    const second = lines.children[1];
    second.select.value='kit-2';
    lines.oninput();
    assert.equal(elements.total.textContent,'Rp60.000');
    assert.equal(second.inputs[2].max,3);
    assert.equal(second.inputs[2].name,'items[1][qty]');
    lines.children[0].button.onclick();
    assert.equal(elements.total.textContent,'Rp20.000');
    assert.equal(second.button.hidden,true);
});
