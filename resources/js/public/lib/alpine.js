// Alpine for the public pages: the CSP build (@alpinejs/csp) evaluates x-*
// expressions without eval, so these pages run under the strict policy
// (App\Support\Csp). Its expressions cannot use arrow functions, template
// literals, globals (Math, window, ...) or several statements: put that
// logic in Alpine.data() components instead.
import Alpine from '@alpinejs/csp';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);
window.Alpine = Alpine;

// x-html is switched off in the CSP build. x-rich="expr" does the same job
// (sets innerHTML from the expression) for the few places that show text the
// page builds itself or content entered by LMI staff, exactly as x-html did.
// The policy blocks style="" attributes parsed from HTML, so the ones in that
// content (e.g. Quill text colours) are re-applied through the style API,
// which the policy allows. on*= handlers in it stay blocked.
Alpine.directive('rich', (el, { expression }, { effect, evaluateLater }) => {
    const evaluate = evaluateLater(expression);

    effect(() => {
        evaluate(value => {
            el.innerHTML = value ?? '';
            el.querySelectorAll('[style]').forEach(node => {
                node.style.cssText = node.getAttribute('style');
            });
        });
    });
});

// The public navbar (resources/views/partials/navbar.blade.php).
Alpine.data('lmiNavbar', () => ({
    scrollingDown: false,
    lastScrollTop: 0,
    isAtTop: true,
    isScrolled: false,
    mobileMenuOpen: false,

    init() {
        window.addEventListener('scroll', () => {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            this.isAtTop = scrollTop < 50;
            this.isScrolled = scrollTop >= 50;

            if (scrollTop > this.lastScrollTop && scrollTop > 100) {
                // Never hide the navbar while the mobile menu is open.
                if (!this.mobileMenuOpen) {
                    this.scrollingDown = true;
                }
            } else if (scrollTop < this.lastScrollTop) {
                this.scrollingDown = false;
            }

            this.lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        });
    },

    // Mobile dropdown sits right under the nav, whatever height the nav has now.
    menuTop(el) {
        return { top: el.closest('nav').offsetHeight + 'px' };
    },
}));

let started = false;

// Rich text printed by the server (@safehtml) inside [data-lmi-rich] keeps the
// editor's colours and alignment: the sanitizer allows a few safe CSS
// properties, but the policy blocks style="" parsed from HTML, so apply them
// through the style API instead.
function applyRichStyles() {
    document.querySelectorAll('[data-lmi-rich] [style]').forEach(node => {
        node.style.cssText = node.getAttribute('style');
    });
}

// Each page script registers its components, then calls this once.
export function startAlpine() {
    if (!started) {
        started = true;
        applyRichStyles();
        Alpine.start();
    }
}

export default Alpine;
