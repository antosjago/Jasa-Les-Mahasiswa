function tampilkanFormSetelahLogo() {
    const logoStage = document.getElementById('logoStage');
    const entryCard = document.getElementById('quickEntryCard');
    if (!logoStage || !entryCard) return;

    setTimeout(() => {
        logoStage.classList.add('logo-stage-hide');
    }, 1100);

    setTimeout(() => {
        logoStage.style.display = 'none';
        const nama = localStorage.getItem('tk_nama') || '';
        if (nama.trim()) {
            bukaDashboard(nama, localStorage.getItem('tk_kampus') || '');
        } else {
            entryCard.classList.add('quick-entry-show');
        }
    }, 1450);
}

function filterMentor(category, btnElement) {
    const cards = document.querySelectorAll('.mentor-card');
    const buttons = document.querySelectorAll('.filter-btn');

    buttons.forEach(btn => btn.classList.remove('active'));
    if (btnElement) {
        btnElement.classList.add('active');
    }

    cards.forEach(card => {
        if (category === 'all' || card.getAttribute('data-category') === category) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

function pilihMentor(namaMentor) {
    const inputMentor = document.getElementById('mentorInput');
    if (inputMentor) {
        inputMentor.value = namaMentor;
    }
    const bookingSection = document.getElementById('booking');
    if (bookingSection) {
        bookingSection.scrollIntoView({ behavior: 'smooth' });
    }
}

function hitungEstimasi() {
    const layananEl = document.getElementById('layananSelect');
    const jumlahEl = document.getElementById('jumlahInput');
    const badgeEl = document.getElementById('estimasiHarga');

    if (!layananEl || !jumlahEl || !badgeEl) return;

    const jumlah = Math.max(1, parseInt(jumlahEl.value, 10) || 1);
    let tarif = 50000;

    if (layananEl.value.includes('Konsultasi')) {
        tarif = 60000;
    } else if (layananEl.value.includes('Kelompok')) {
        tarif = 30000;
    }

    badgeEl.textContent = 'Rp ' + (tarif * jumlah).toLocaleString('id-ID');
}

function initScrollReveal() {
    const items = document.querySelectorAll('.reveal-item');
    if (!items.length) return;

    if (!('IntersectionObserver' in window)) {
        items.forEach(el => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    items.forEach(el => observer.observe(el));
}

document.addEventListener('DOMContentLoaded', () => {
    hitungEstimasi();
    initScrollReveal();
});
