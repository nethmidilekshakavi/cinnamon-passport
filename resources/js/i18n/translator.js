// Simple English / Sinhala switcher. It replaces known texts on the page using the dictionary in si.js.
// The chosen language is remembered in localStorage (ct-lang). Texts that are not in the dictionary stay English.
import dict from './si';

const STORE_KEY = 'ct-lang';
const SKIP = new Set(['SCRIPT', 'STYLE', 'TEXTAREA', 'CODE', 'PRE']);
const ATTRS = ['placeholder', 'aria-label', 'title'];
const originals = new WeakMap();

let lang = 'en';
try {
    lang = localStorage.getItem(STORE_KEY) === 'si' ? 'si' : 'en';
} catch (e) {
    lang = 'en';
}

const squash = (s) => s.replace(/\s+/g, ' ').trim();

function translate(text) {
    let key = squash(text);
    if (!key) return null;

    let prefix = '';
    const m = key.match(/^([\u2713\u2714]\s*)/);
    if (m) {
        prefix = m[1];
        key = key.slice(prefix.length);
    }

    let year = null;
    const y = key.match(/\b(20\d\d)\b/);
    if (y) {
        year = y[1];
        key = key.replace(year, '{Y}');
    }

    let out = dict[key];
    if (!out) return null;
    if (year) out = out.replace('{Y}', year);

    return prefix + out;
}

function doText(node) {
    const saved = originals.get(node);
    const value = node.nodeValue;

    if (lang === 'si') {
        if (saved && value === saved.tr) return;
        const tr = translate(value);
        if (!tr) {
            originals.delete(node);
            return;
        }
        const lead = value.match(/^\s*/)[0];
        const trail = value.match(/\s*$/)[0];
        const next = lead + tr + trail;
        originals.set(node, { orig: value, tr: next });
        node.nodeValue = next;
    } else if (saved) {
        if (value === saved.tr) node.nodeValue = saved.orig;
        originals.delete(node);
    }
}

function doAttrs(el) {
    for (const a of ATTRS) {
        if (!el.hasAttribute || !el.hasAttribute(a)) continue;
        const holder = 'data-ct-orig-' + a;
        const current = el.getAttribute(a);

        if (lang === 'si') {
            if (el.hasAttribute(holder)) continue;
            const tr = translate(current);
            if (tr) {
                el.setAttribute(holder, current);
                el.setAttribute(a, tr);
            }
        } else if (el.hasAttribute(holder)) {
            el.setAttribute(a, el.getAttribute(holder));
            el.removeAttribute(holder);
        }
    }
}

function walk(root) {
    if (!root) return;
    if (root.nodeType === 3) {
        doText(root);
        return;
    }
    if (root.nodeType !== 1 || SKIP.has(root.tagName)) return;

    doAttrs(root);
    const tw = document.createTreeWalker(root, NodeFilter.SHOW_TEXT | NodeFilter.SHOW_ELEMENT, {
        acceptNode: (n) => (n.nodeType === 1 && SKIP.has(n.tagName) ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT),
    });
    let n = tw.nextNode();
    while (n) {
        if (n.nodeType === 3) doText(n);
        else doAttrs(n);
        n = tw.nextNode();
    }
}

let queued = false;
function schedule() {
    if (queued) return;
    queued = true;
    requestAnimationFrame(() => {
        queued = false;
        walk(document.body);
    });
}

function paintButton(btn) {
    btn.textContent = lang === 'si' ? 'English' : '\u0dc3\u0dd2\u0d82\u0dc4\u0dbd';
}

function setLang(next, btn) {
    lang = next;
    try {
        localStorage.setItem(STORE_KEY, next);
    } catch (e) {
        // ignore
    }
    document.documentElement.lang = next;
    paintButton(btn);
    walk(document.body);
}

function start() {
    document.documentElement.lang = lang;

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.setAttribute('aria-label', 'Change language');
    btn.style.cssText =
        'position:fixed;right:16px;bottom:16px;z-index:99999;border:0;border-radius:999px;padding:10px 18px;' +
        'font:600 14px system-ui,sans-serif;background:#E3B04B;color:#14241B;box-shadow:0 6px 18px rgba(0,0,0,.28);cursor:pointer;';
    paintButton(btn);
    btn.addEventListener('click', () => setLang(lang === 'si' ? 'en' : 'si', btn));
    document.body.appendChild(btn);

    walk(document.body);

    new MutationObserver(schedule).observe(document.body, {
        childList: true,
        subtree: true,
        characterData: true,
        attributes: true,
        attributeFilter: ATTRS,
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
} else {
    start();
}