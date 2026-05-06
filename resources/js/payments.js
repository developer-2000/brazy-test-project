const STATUS_BADGE = {
    pending: 'bg-gray-200 text-gray-800',
    success: 'bg-green-100 text-green-800',
    failed: 'bg-red-100 text-red-800',
};

const PROVIDER_URL_SLUG = {
    paygate_a: 'paygate-a',
    paygate_b: 'paygate-b',
};

/**
 * Загружает все платежи из API и раскладывает их в колонки соответствующих провайдеров.
 */
async function loadPayments() {
    const res = await fetch('/api/payments', { headers: { Accept: 'application/json' } });
    if (!res.ok) {
        console.error('Failed to load payments', res.status);
        return;
    }
    const { data = [] } = await res.json();

    document.querySelectorAll('[data-list]').forEach((list) => (list.innerHTML = ''));
    data.forEach(appendCard);
}

/**
 * Создаёт карточку платежа через DOM-API
 */
function appendCard(payment) {
    const list = document.querySelector(`[data-list="${payment.provider}"]`);
    if (!list) return;

    const card = document.createElement('div');
    card.className = 'rounded border border-gray-200 bg-white p-3 text-sm';

    const header = document.createElement('div');
    header.className = 'mb-1 flex items-center justify-between';

    const id = document.createElement('span');
    id.className = 'font-medium';
    id.textContent = `#${payment.id}`;

    const badge = document.createElement('span');
    badge.className = `rounded px-2 py-0.5 text-xs ${STATUS_BADGE[payment.status] ?? STATUS_BADGE.pending}`;
    badge.textContent = payment.status;

    header.append(id, badge);

    const meta = document.createElement('div');
    meta.className = 'text-gray-600';
    meta.textContent = `${payment.amount} ${payment.currency} - ${payment.external_id}`;

    const link = document.createElement('a');
    link.className = 'break-all text-xs text-indigo-600 hover:underline';
    link.href = payment.payment_url ?? '#';
    link.target = '_blank';
    link.rel = 'noopener';
    link.textContent = payment.payment_url ?? '';

    card.append(header, meta, link);

    if (payment.status === 'pending') {
        card.append(buildSimulationActions(payment));
    }

    list.prepend(card);
}

/**
 * Собирает блок с двумя кнопками для имитации входящего callback от платёжной системы.
 */
function buildSimulationActions(payment) {
    const actions = document.createElement('div');
    actions.className = 'mt-2 flex gap-2';

    const successBtn = document.createElement('button');
    successBtn.type = 'button';
    successBtn.className = 'rounded bg-green-600 px-2 py-1 text-xs font-medium text-white hover:bg-green-500 disabled:opacity-50';
    successBtn.textContent = 'Mark success';
    successBtn.addEventListener('click', () => simulateCallback(payment, 'success', successBtn));

    const failBtn = document.createElement('button');
    failBtn.type = 'button';
    failBtn.className = 'rounded bg-red-600 px-2 py-1 text-xs font-medium text-white hover:bg-red-500 disabled:opacity-50';
    failBtn.textContent = 'Mark failed';
    failBtn.addEventListener('click', () => simulateCallback(payment, 'failed', failBtn));

    actions.append(successBtn, failBtn);
    return actions;
}

/**
 * Формирует payload callback в формате конкретного провайдера.
 */
function buildCallbackPayload(payment, simulatedStatus) {
    if (payment.provider === 'paygate_a') {
        return {
            payment_id: payment.external_id,
            merchant_order_id: payment.order_id,
            status: simulatedStatus === 'success' ? 'paid' : 'rejected',
        };
    }
    if (payment.provider === 'paygate_b') {
        return {
            id: payment.external_id,
            order: payment.order_id,
            state: simulatedStatus === 'success' ? 'success' : 'error',
        };
    }
    throw new Error(`Unknown provider: ${payment.provider}`);
}

/**
 * Имитирует входящий callback от провайдера
 */
async function simulateCallback(payment, simulatedStatus, button) {
    button.disabled = true;
    try {
        const slug = PROVIDER_URL_SLUG[payment.provider];
        const res = await fetch(`/api/callbacks/${slug}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify(buildCallbackPayload(payment, simulatedStatus)),
        });
        if (!res.ok) {
            console.error('Callback failed', res.status, await res.text());
            return;
        }
        await loadPayments();
    } finally {
        button.disabled = false;
    }
}

/**
 * Отправляет запрос с фиксированными тестовыми значениями.
 */
async function pay(provider, button) {
    button.disabled = true;
    try {
        const res = await fetch('/api/payments', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify({
                provider,
                amount: '100.00',
                currency: 'USD',
                order_id: 'ORD-' + Date.now(),
            }),
        });
        if (!res.ok) {
            console.error('Payment failed', res.status, await res.text());
            return;
        }
        const { data } = await res.json();
        appendCard(data);
    } finally {
        button.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadPayments();
    document.querySelectorAll('[data-action="pay"]').forEach((btn) => {
        btn.addEventListener('click', () => pay(btn.dataset.provider, btn));
    });
});
