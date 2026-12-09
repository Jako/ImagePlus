// Button to push the table of contents (right menu) away
(function () {
    var storageKey = 'toc-hidden';
    var root = document.documentElement;

    var style = document.createElement('style');
    style.textContent =
        '.toc-toggle { position: absolute; right: 0; top: 1.2rem; z-index: 3; padding: .1rem .3rem; border: 0; border-radius: .2rem;' +
        ' background: var(--md-default-fg-color--lightest); color: var(--md-default-fg-color); cursor: pointer; font-size: .7rem; }' +
        // Push the menu away, but keep the button
        '.toc-hidden .md-sidebar--secondary { width: 0; }' +
        '.toc-hidden .md-sidebar--secondary .md-sidebar__scrollwrap { display: none; }' +
        '@media screen and (max-width: 59.984375em) { .toc-toggle { display: none; } }';
    var button = document.createElement('button');
    button.type = 'button';
    button.className = 'toc-toggle';

    function apply(hidden) {
        root.classList.toggle('toc-hidden', hidden);
        button.textContent = hidden ? '«' : '»';
        button.title = hidden ? 'Show table of contents' : 'Hide table of contents';
        button.setAttribute('aria-label', button.title);
        button.setAttribute('aria-expanded', String(!hidden));
    }

    button.addEventListener('click', function () {
        var hidden = !root.classList.contains('toc-hidden');
        localStorage.setItem(storageKey, hidden ? '1' : '0');
        apply(hidden);
    });

    // Called on every page, also with instant navigation
    function update() {
        var sidebar = document.querySelector('.md-sidebar--secondary');
        // Instant navigation removes added elements from the head
        if (!style.isConnected) {
            document.head.appendChild(style);
        }
        if (sidebar && button.parentNode !== sidebar) {
            sidebar.appendChild(button);
        }
    }

    apply(localStorage.getItem(storageKey) === '1');
    if (window.document$) {
        window.document$.subscribe(update);
    } else {
        update();
    }
})();
