(() => {
    const root = document.documentElement;
    document.querySelectorAll('.open-product').forEach(button => {
        const dialog = document.getElementById(button.getAttribute('aria-controls'));
        if (!dialog) return;
        button.addEventListener('click', () => {
            dialog.showModal();
            dialog.querySelector('.info-scroll').scrollTop = 0;
            root.classList.add('product-visible');
        });
        dialog.querySelector('[data-dismiss]').addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', event => {
            if (event.target === dialog) dialog.close();
        });
        dialog.addEventListener('close', () => {
            root.classList.remove('product-visible');
            button.focus({preventScroll: true});
        });
    });
})();
