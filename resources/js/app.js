import './bootstrap';
import 'preline/dist/preline';

document.addEventListener('livewire:navigated', () => {
    window.HSStaticMethods.autoInit();
});

document.addEventListener('livewire:init', () => {
    Livewire.on('swal', (data) => {
        showToast(data);
    });
});

function showToast(data) {
    const existing = document.getElementById('custom-toast');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.id = 'custom-toast';
    toast.innerHTML = `
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:36px;height:36px;border-radius:50%;background:#ecfdf5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <div>
                <p style="margin:0;font-size:14px;font-weight:600;color:#111827;">${data.title}</p>
                <p style="margin:0;font-size:13px;color:#6b7280;margin-top:2px;">${data.text}</p>
            </div>
            <button onclick="this.closest('#custom-toast').remove()" style="margin-left:auto;background:none;border:none;cursor:pointer;color:#9ca3af;font-size:18px;line-height:1;padding:4px;">×</button>
        </div>
        <div id="toast-progress" style="position:absolute;bottom:0;left:0;height:3px;background:#16a34a;border-radius:0 0 12px 12px;width:100%;transition:width 3s linear;"></div>
    `;

    Object.assign(toast.style, {
        position: 'fixed',
        bottom: '24px',
        right: '24px',
        background: '#ffffff',
        border: '1px solid #e5e7eb',
        borderRadius: '12px',
        padding: '14px 16px',
        minWidth: '300px',
        maxWidth: '360px',
        boxShadow: '0 4px 16px rgba(0,0,0,0.10)',
        zIndex: '9999',
        overflow: 'hidden',
        opacity: '0',
        transform: 'translateY(12px)',
        transition: 'opacity 0.25s ease, transform 0.25s ease',
    });

    document.body.appendChild(toast);

    requestAnimationFrame(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
        requestAnimationFrame(() => {
            const bar = document.getElementById('toast-progress');
            if (bar) bar.style.width = '0%';
        });
    });

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(8px)';
        setTimeout(() => toast.remove(), 300);
    }, 3200);
}