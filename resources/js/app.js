import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

Alpine.data('freshmartToasts', (initial = []) => ({
    toasts: [],
    timers: {},
    nextId: 1,

    init() {
        initial.forEach((item) => this.push(item));
    },

    push(detail) {
        const id = this.nextId++;
        const toast = {
            id,
            type: detail.type || 'success',
            message: detail.message || '',
            image: detail.image || null,
            actionUrl: detail.actionUrl || null,
            actionLabel: detail.actionLabel || 'View Cart',
            visible: true,
            paused: false,
        };

        this.toasts.push(toast);

        if (this.toasts.length > 3) {
            const oldest = this.toasts[0];
            if (oldest) {
                this.dismiss(oldest.id);
            }
        }

        this.startTimer(id, 4000);
    },

    startTimer(id, duration) {
        clearTimeout(this.timers[id]);
        this.timers[id] = setTimeout(() => this.dismiss(id), duration);
    },

    pause(id) {
        const toast = this.toasts.find((t) => t.id === id);
        if (toast) {
            toast.paused = true;
            clearTimeout(this.timers[id]);
        }
    },

    resume(id) {
        const toast = this.toasts.find((t) => t.id === id);
        if (toast) {
            toast.paused = false;
            this.startTimer(id, 1800);
        }
    },

    dismiss(id) {
        clearTimeout(this.timers[id]);
        const toast = this.toasts.find((t) => t.id === id);
        if (!toast) {
            return;
        }
        toast.visible = false;
        setTimeout(() => {
            this.toasts = this.toasts.filter((t) => t.id !== id);
        }, 220);
    },
}));

/**
 * Find the currently visible cart target icon (desktop header pill or mobile dock).
 */
function getVisibleCartTarget() {
    const targets = document.querySelectorAll('[data-cart-target]');
    for (const el of targets) {
        const rect = el.getBoundingClientRect();
        if (rect.width > 0 && rect.height > 0) {
            return el;
        }
    }
    return null;
}

/**
 * Launch a smooth curved fly-to-cart thumbnail animation from source element to cart pill.
 */
function animateFlyToCart(sourceEl, imageUrl, onLand) {
    const target = getVisibleCartTarget();
    if (!target || !sourceEl) {
        onLand?.();
        return;
    }

    const startRect = sourceEl.getBoundingClientRect();
    const endRect = target.getBoundingClientRect();

    const startX = startRect.left + startRect.width / 2;
    const startY = startRect.top + startRect.height / 2;
    const endX = endRect.left + endRect.width / 2;
    const endY = endRect.top + endRect.height / 2;

    const flyer = document.createElement('div');
    flyer.style.position = 'fixed';
    flyer.style.left = `${startX - 24}px`;
    flyer.style.top = `${startY - 24}px`;
    flyer.style.width = '48px';
    flyer.style.height = '48px';
    flyer.style.borderRadius = '9999px';
    flyer.style.overflow = 'hidden';
    flyer.style.pointerEvents = 'none';
    flyer.style.zIndex = '9999';
    flyer.style.border = '2px solid #FFFDF9';
    flyer.style.boxShadow = '0 10px 24px -6px rgba(24, 26, 24, 0.32)';
    flyer.style.background = '#181A18';

    if (imageUrl) {
        const img = document.createElement('img');
        img.src = imageUrl;
        img.alt = '';
        img.style.width = '100%';
        img.style.height = '100%';
        img.style.objectFit = 'cover';
        flyer.appendChild(img);
    }

    document.body.appendChild(flyer);

    const dx = endX - startX;
    const dy = endY - startY;
    const arcLift = Math.min(-55, -Math.abs(dx) * 0.16);

    const animation = flyer.animate(
        [
            { transform: 'translate(0, 0) scale(1)', opacity: 1 },
            { transform: `translate(${dx * 0.5}px, ${dy * 0.5 + arcLift}px) scale(0.82)`, opacity: 0.96, offset: 0.5 },
            { transform: `translate(${dx}px, ${dy}px) scale(0.28)`, opacity: 0.2 },
        ],
        {
            duration: 560,
            easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
            fill: 'forwards',
        }
    );

    animation.onfinish = () => {
        flyer.remove();
        target.classList.remove('animate-cart-bump');
        void target.offsetWidth;
        target.classList.add('animate-cart-bump');
        onLand?.();
    };
}

/**
 * Update all cart counters across desktop header & mobile bottom dock.
 */
function updateCartBadges(count) {
    document.querySelectorAll('[data-cart-count]').forEach((el) => {
        el.textContent = String(count);
        if (el.closest('[data-cart-target="mobile"]')) {
            el.classList.toggle('hidden', count <= 0);
            el.classList.toggle('flex', count > 0);
        }
    });
}

/**
 * Progressive enhancement for all add-to-cart forms marked with [data-cart-add].
 */
document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-cart-add]');
    if (!form) {
        return;
    }

    event.preventDefault();

    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn?.dataset.submitting === 'true') {
        return;
    }

    const originalHtml = submitBtn ? submitBtn.innerHTML : '';
    const imageUrl = form.dataset.productImage || form.closest('article')?.querySelector('img')?.src || '';

    if (submitBtn) {
        submitBtn.dataset.submitting = 'true';
        submitBtn.disabled = true;
    }

    try {
        const formData = new FormData(form);
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
            },
            body: formData,
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            const firstError = data?.errors
                ? Object.values(data.errors).flat()[0]
                : (data?.message || 'Gagal menambahkan produk ke keranjang.');

            window.dispatchEvent(new CustomEvent('freshmart:toast', {
                detail: { type: 'error', message: firstError },
            }));
            return;
        }

        if (submitBtn) {
            submitBtn.innerHTML = '&#10003; Masuk';
            submitBtn.classList.add('!bg-obsidian', '!text-[#F5EFE5]');
        }

        animateFlyToCart(submitBtn || form, data.product?.image || imageUrl, () => {
            if (typeof data.cart_count === 'number') {
                updateCartBadges(data.cart_count);
            }
        });

        window.dispatchEvent(new CustomEvent('freshmart:toast', {
            detail: {
                type: 'success',
                message: data.message || 'Berhasil ditambahkan ke keranjang.',
                image: data.product?.image || imageUrl,
                actionUrl: data.cart_url || '/cart',
                actionLabel: 'Lihat Keranjang',
            },
        }));

        setTimeout(() => {
            if (submitBtn) {
                submitBtn.innerHTML = originalHtml;
                submitBtn.classList.remove('!bg-obsidian', '!text-[#F5EFE5]');
            }
        }, 1100);
    } catch {
        form.submit();
    } finally {
        if (submitBtn) {
            submitBtn.dataset.submitting = 'false';
            submitBtn.disabled = false;
        }
    }
});

Alpine.start();
