(() => {
    const form = document.getElementById('browseForm');
    const side = document.getElementById('browseSide');
    const sheet = document.getElementById('browseSheet');
    const quick = document.getElementById('quickSort');
    const trigger = document.querySelector('[data-filter-open]');
    const shortcut = document.getElementById('filterFloat');
    const query = document.querySelector('.hub-query input');
    const mobile = matchMedia('(max-width: 900px)');
    const navbar = document.querySelector('.gh-navbar');
    const limit = document.getElementById('priceLimit');
    if (limit) {
        const max = form.elements.namedItem('max_price');
        const min = form.elements.namedItem('min_price');
        limit.oninput = () => {
            max.value = limit.value;
            if (Number(min.value) > Number(max.value)) min.value = max.value;
        };
        max.oninput = () => { limit.value = max.value || limit.max; };
    }
    const groups = form.querySelectorAll('.filter-options');
    groups.forEach(group => {
        group.addEventListener('change', event => {
            const summary = group.querySelector('summary');
            summary.textContent = event.target.closest('label').textContent.trim();
            group.open = false;
            summary.focus({preventScroll:true});
        });
    });
    const update = () => {
        shortcut.hidden = !mobile.matches || sheet.open ||
            trigger.getBoundingClientRect().bottom > (navbar?.getBoundingClientRect().bottom || 0);
    };
    const open = () => {
        sheet.append(form);
        sheet.showModal();
        document.documentElement.classList.add('filter-visible');
        update();
    };
    trigger.onclick = shortcut.onclick = open;
    form.querySelector('[data-close]').onclick = () => sheet.close();
    sheet.onclick = event => { if (event.target === sheet) sheet.close(); };
    sheet.onclose = () => {
        side.append(form);
        const typed = query.value;
        form.reset();
        groups.forEach(group => {
            group.open = false;
            const selected = group.querySelector('input:checked') || group.querySelector('input');
            group.querySelector('summary').textContent = selected.closest('label').textContent.trim();
        });
        query.value = typed;
        document.documentElement.classList.remove('filter-visible');
        update();
        if (mobile.matches) (shortcut.hidden ? trigger : shortcut).focus({preventScroll:true});
    };
    quick.onchange = () => {
        form.elements.namedItem('sort').value = quick.value;
        form.requestSubmit();
    };
    window.addEventListener('scroll', update, {passive:true});
    window.addEventListener('resize', () => {
        if (!mobile.matches && sheet.open) sheet.close();
        update();
    });
    window.addEventListener('pageshow', update);
    update();
})();
