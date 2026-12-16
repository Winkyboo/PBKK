/**
 * FolkShop Frontend Interactivity — Modern Minimalist E-Commerce Platform
 */
document.addEventListener('DOMContentLoaded', () => {
    // 0. Global Toast Notification Helper
    window.folkToast = (message, type = 'success') => {
        let container = document.getElementById('fsToastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'fsToastContainer';
            container.className = 'fs-toast-container';
            document.body.appendChild(container);
        }
        const toast = document.createElement('div');
        toast.className = `fs-toast ${type === 'danger' ? 'is-danger' : 'is-success'}`;
        toast.setAttribute('role', 'status');
        const icon = document.createElement('i');
        icon.className = `bi ${type === 'danger' ? 'bi-exclamation-circle-fill text-danger' : 'bi-check-circle-fill text-success'}`;
        const textSpan = document.createElement('span');
        textSpan.className = 'flex-grow-1';
        textSpan.textContent = message;
        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'btn-close btn-close-white ms-2';
        closeBtn.style.fontSize = '0.65rem';
        closeBtn.setAttribute('aria-label', 'Tutup');
        closeBtn.addEventListener('click', () => toast.remove());
        toast.append(icon, textSpan, closeBtn);
        container.appendChild(toast);
        setTimeout(() => toast.remove(), 4200);
    };

    // Trigger flash toast from server session if present
    document.querySelectorAll('[data-flash-toast]').forEach(el => {
        const msg = el.getAttribute('data-flash-toast');
        const type = el.getAttribute('data-flash-type') || 'success';
        if (msg) window.folkToast(msg, type);
    });

    // 1. Live Flash Sale Countdown (to end of day)
    const countdownEls = document.querySelectorAll('[data-flash-countdown]');
    if (countdownEls.length > 0) {
        const tick = () => {
            const now = new Date();
            const end = new Date();
            end.setHours(23, 59, 59, 999);
            const diff = Math.max(0, Math.floor((end - now) / 1000));
            const h = String(Math.floor(diff / 3600)).padStart(2, '0');
            const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
            const s = String(diff % 60).padStart(2, '0');

            countdownEls.forEach(el => {
                const hEl = el.querySelector('[data-cd-h]');
                const mEl = el.querySelector('[data-cd-m]');
                const sEl = el.querySelector('[data-cd-s]');
                if (hEl) hEl.textContent = h;
                if (mEl) mEl.textContent = m;
                if (sEl) sEl.textContent = s;
            });
        };
        tick();
        setInterval(tick, 1000);
    }

    // 2. Quantity Steppers (Product Detail & Cart)
    document.querySelectorAll('[data-qty-stepper]').forEach(stepper => {
        const input = stepper.querySelector('input[type="number"]');
        const decBtn = stepper.querySelector('[data-qty-dec]');
        const incBtn = stepper.querySelector('[data-qty-inc]');
        if (!input) return;

        const min = parseInt(input.getAttribute('min') || '1', 10);
        const max = parseInt(input.getAttribute('max') || '999', 10);
        const clamp = val => Math.max(min, Math.min(max, isNaN(val) ? min : val));

        decBtn?.addEventListener('click', () => {
            const next = clamp(parseInt(input.value, 10) - 1);
            if (next !== parseInt(input.value, 10)) {
                input.value = next;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });

        incBtn?.addEventListener('click', () => {
            const next = clamp(parseInt(input.value, 10) + 1);
            if (next !== parseInt(input.value, 10)) {
                input.value = next;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    // 3. Copy Voucher Code Buttons (with Toast Feedback)
    document.querySelectorAll('[data-copy-code]').forEach(btn => {
        btn.addEventListener('click', async () => {
            const code = btn.getAttribute('data-copy-code');
            try {
                await navigator.clipboard.writeText(code);
                const original = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin';
                window.folkToast(`Kode voucher ${code} berhasil disalin.`);
                setTimeout(() => (btn.innerHTML = original), 1600);
            } catch {
                window.folkToast('Kode voucher: ' + code);
            }
        });
    });

    // 4. Product Detail Gallery Thumbnail Switcher & Variant Pills
    const mainPhoto = document.getElementById('mainProductPhoto');
    document.querySelectorAll('[data-gallery-thumb]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-gallery-thumb]').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            if (mainPhoto) {
                const src = btn.getAttribute('data-src');
                const zoom = btn.getAttribute('data-zoom') || 'scale(1)';
                if (src) mainPhoto.src = src;
                mainPhoto.style.transform = zoom;
            }
        });
    });

    const variantStockLabel = document.getElementById('variantStockText');
    const qtyInput = document.getElementById('detailQtyInput');
    const addToCartBtn = document.getElementById('btnAddToCart');
    const buyNowBtn = document.getElementById('btnBuyNow');
    document.querySelectorAll('[data-variant-pill]').forEach(pill => {
        pill.addEventListener('click', () => {
            document.querySelectorAll('[data-variant-pill]').forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            const vStock = parseInt(pill.getAttribute('data-stock') || '0', 10);
            if (variantStockLabel) {
                variantStockLabel.textContent = vStock > 0 ? `Tersisa ${vStock} buah` : 'Stok Habis';
                variantStockLabel.className = vStock > 0 ? 'fs-caption text-success fw-semibold tabular-nums' : 'fs-caption text-danger fw-semibold';
            }
            if (qtyInput) {
                qtyInput.max = Math.max(1, vStock);
                if (parseInt(qtyInput.value, 10) > vStock && vStock > 0) qtyInput.value = vStock;
                qtyInput.disabled = vStock <= 0;
            }
            if (addToCartBtn) {
                addToCartBtn.disabled = vStock <= 0;
                addToCartBtn.innerHTML = vStock > 0
                    ? '<i class="bi bi-cart-plus me-1"></i>Tambah ke Keranjang'
                    : 'Stok Habis';
            }
            if (buyNowBtn) {
                buyNowBtn.disabled = vStock <= 0;
            }
        });
    });

    // 5. Catalog Skeleton Loader Feedback on Filter / Sort Submit
    const catalogResults = document.getElementById('catalogResultsGrid');
    const catalogSkeleton = document.getElementById('catalogSkeletonGrid');
    if (catalogResults && catalogSkeleton) {
        const showSkeleton = () => {
            catalogResults.classList.add('d-none');
            catalogSkeleton.classList.remove('d-none');
        };
        const hideSkeleton = () => {
            catalogResults.classList.remove('d-none');
            catalogSkeleton.classList.add('d-none');
        };
        window.addEventListener('pageshow', hideSkeleton);
        document.querySelectorAll('[data-catalog-loading-trigger]').forEach(el => {
            if (el.tagName === 'FORM') {
                el.addEventListener('submit', showSkeleton);
            } else if (el.tagName === 'SELECT') {
                el.addEventListener('change', showSkeleton);
            } else {
                el.addEventListener('click', showSkeleton);
            }
        });
    }

    // 6. Live Image Upload Preview
    document.querySelectorAll('[data-image-preview-input]').forEach(input => {
        const targetSelector = input.getAttribute('data-image-preview-input');
        const preview = document.querySelector(targetSelector);
        if (!preview) return;

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    });

    // 7. Quick Demo Account Autofill on Login Page
    document.querySelectorAll('[data-demo-fill]').forEach(btn => {
        btn.addEventListener('click', () => {
            const email = btn.getAttribute('data-demo-email');
            const pass = btn.getAttribute('data-demo-pass') || 'password123';
            const emailInput = document.getElementById('loginEmail');
            const passInput = document.getElementById('loginPassword');
            if (emailInput) emailInput.value = email;
            if (passInput) passInput.value = pass;
            emailInput?.focus();
        });
    });

    // 8. Register Role Toggle (Show/Hide Store Fields)
    const roleRadios = document.querySelectorAll('input[name="role"][data-role-toggle]');
    const sellerFields = document.getElementById('sellerStoreFields');
    if (roleRadios.length > 0 && sellerFields) {
        const syncRoleFields = () => {
            const selected = document.querySelector('input[name="role"]:checked')?.value;
            const isSeller = selected === 'seller';
            sellerFields.classList.toggle('d-none', !isSeller);
            sellerFields.querySelectorAll('input').forEach(inp => {
                inp.required = isSeller;
            });
        };
        roleRadios.forEach(r => r.addEventListener('change', syncRoleFields));
        syncRoleFields();
    }

    // 9. Auto-dismiss success alerts after 5s
    document.querySelectorAll('.alert-auto-dismiss').forEach(alertEl => {
        setTimeout(() => {
            if (window.bootstrap?.Alert) {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
                bsAlert.close();
            }
        }, 5500);
    });
});
