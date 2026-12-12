// <prism-equation latex="…">: renders its LaTeX with KaTeX, as a display equation unless it has
// the `inline` attribute. Its LaTeX text stays as the fallback when KaTeX hasn't loaded. A
// mistake in the LaTeX shows the LaTeX with KaTeX's error message under it.
(() => {
    if (customElements.get('prism-equation')) {
        return;
    }

    customElements.define('prism-equation', class extends HTMLElement {
        static observedAttributes = ['latex'];

        connectedCallback() {
            this.render();
        }

        attributeChangedCallback() {
            this.render();
        }

        render() {
            if (!this.isConnected || !window.katex) {
                return;
            }

            const latex = this.getAttribute('latex') ?? '';

            try {
                window.katex.render(latex, this, {
                    displayMode: !this.hasAttribute('inline'),
                    throwOnError: true,
                    output: 'htmlAndMathml',
                });
            } catch (error) {
                const source = document.createElement('code');
                const message = document.createElement('small');
                source.textContent = latex;
                message.textContent = error instanceof window.katex.ParseError ? error.message : String(error);
                message.className = 'prism-equation-error';
                message.style.cssText = 'display: block; color: #b42318; font-family: system-ui, sans-serif;';
                this.replaceChildren(source, message);
            }
        }
    });
})();
