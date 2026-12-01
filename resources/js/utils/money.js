import { usePage } from '@inertiajs/vue3';

/** Shows a USD price together with its value in Sri Lankan rupees, e.g. "$8.50 (Rs. 2,550)" */
export function money(usd) {
    const n = Number(usd);
    if (!Number.isFinite(n)) return '';

    const rate = Number(usePage().props.lkrRate) || 300;
    const lkr = Math.round(n * rate).toLocaleString('en-US');

    return '$' + n.toFixed(2) + ' (Rs. ' + lkr + ')';
}