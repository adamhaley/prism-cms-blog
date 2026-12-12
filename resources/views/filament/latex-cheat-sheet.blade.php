@php
    $rows = [
        ['Fraction', '\frac{a}{b}'],
        ['Subscript, superscript', 'T_{\text{ref}}, \quad x^{2}, \quad 10^{(T - T_{\text{ref}})/z}'],
        ['Greek letters', '\alpha \; \beta \; \theta \; \mu \; \rho \; \Delta \; \Sigma'],
        ['Square root', '\sqrt{x}, \quad \sqrt[3]{x}'],
        ['Integral', '\int_{0}^{t} 10^{(T(t) - T_{\text{ref}})/z} \, dt'],
        ['Sum, product', '\sum_{i=1}^{n} x_i, \quad \prod_{i=1}^{n} x_i'],
        ['Exponential, logs', 'e^{-kt}, \quad \exp(x), \quad \ln x, \quad \log_{10} x'],
        ['Derivatives', '\frac{dT}{dt}, \quad \frac{\partial T}{\partial t} = \alpha \nabla^2 T'],
        ['Brackets that size themselves', '\left( \frac{a}{b} \right), \quad \left[ x \right]'],
        ['Words and units', 'D_{121.1\,^{\circ}\mathrm{C}} = 0.21 \ \text{min}'],
        ['Operators', '\times \; \cdot \; \pm \; \approx \; \neq \; \le \; \ge \; \to \; \infty'],
        ['Bar, hat, dot', '\bar{x} \; \hat{y} \; \dot{T}'],
        ['Several lines, aligned on =', '\begin{aligned} F &= D \, (\log N_0 - \log N) \\ &= D \log \frac{N_0}{N} \end{aligned}'],
        ['Cases', 'f(x) = \begin{cases} 0 & x < 0 \\ 1 & x \ge 0 \end{cases}'],
    ];
@endphp
<div style="font-size: .875rem">
    <p style="margin: 0 0 .75rem; opacity: .75">Type the code on the left; braces <code>{ }</code> group more than one character. Spaces in the code don't show: use <code>\,</code> (thin), <code>\;</code> or <code>\quad</code> (wide) for space.</p>
    <table style="width: 100%; border-collapse: collapse">
        @foreach ($rows as [$label, $code])
            <tr style="border-top: 1px solid rgb(0 0 0 / .08)">
                <td style="padding: .5rem .5rem .5rem 0; vertical-align: middle; width: 22%">{{ $label }}</td>
                <td style="padding: .5rem; vertical-align: middle; width: 43%"><code style="font-family: ui-monospace, monospace; font-size: .8rem; user-select: all; word-break: break-word">{{ $code }}</code></td>
                <td style="padding: .5rem 0 .5rem .5rem; vertical-align: middle; overflow-x: auto"><x-prism-blog::equation :latex="$code" inline /></td>
            </tr>
        @endforeach
    </table>
</div>
