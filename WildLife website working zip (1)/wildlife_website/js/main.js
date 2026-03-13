// ============================================================
// Wildlife Portal — Main JavaScript
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

  // ── Navbar scroll effect ──────────────────────────────────
  const navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 40);
    });
  }

  // ── Hamburger menu ────────────────────────────────────────
  const hamburger = document.querySelector('.hamburger');
  const navMenu   = document.querySelector('.nav-menu');
  if (hamburger && navMenu) {
    hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('open');
      navMenu.classList.toggle('open');
    });
    // Close on link click
    navMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        hamburger.classList.remove('open');
        navMenu.classList.remove('open');
      });
    });
  }

  // ── Active nav link ───────────────────────────────────────
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.nav-menu a').forEach(a => {
    const href = a.getAttribute('href') || '';
    if (href.includes(currentPage)) a.classList.add('active');
  });

  // ── Scroll-to-top button ──────────────────────────────────
  const scrollBtn = document.getElementById('scrollTop');
  if (scrollBtn) {
    window.addEventListener('scroll', () => {
      scrollBtn.classList.toggle('visible', window.scrollY > 400);
    });
    scrollBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  // ── Smooth reveal on scroll (IntersectionObserver) ────────
  const reveals = document.querySelectorAll('.reveal');
  if (reveals.length) {
    const revealObs = new IntersectionObserver((entries) => {
      entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); revealObs.unobserve(e.target); } });
    }, { threshold: 0.12 });
    reveals.forEach(el => revealObs.observe(el));
  }

  // ── Hero animated particles ───────────────────────────────
  const particlesContainer = document.querySelector('.hero-particles');
  if (particlesContainer) {
    for (let i = 0; i < 18; i++) {
      const p = document.createElement('div');
      p.className = 'particle';
      p.style.cssText = `
        left: ${Math.random() * 100}%;
        width: ${2 + Math.random() * 4}px;
        height: ${2 + Math.random() * 4}px;
        animation-duration: ${8 + Math.random() * 14}s;
        animation-delay: ${Math.random() * 10}s;
        opacity: ${0.2 + Math.random() * 0.5};
      `;
      particlesContainer.appendChild(p);
    }
  }

  // ── Gallery search / filter ───────────────────────────────
  const gallerySearch = document.getElementById('gallerySearch');
  if (gallerySearch) {
    gallerySearch.addEventListener('input', debounce(function () {
      const q = this.value.toLowerCase().trim();
      document.querySelectorAll('.gallery-item').forEach(item => {
        const name = (item.dataset.name || '').toLowerCase();
        const cat  = (item.dataset.category || '').toLowerCase();
        item.style.display = (!q || name.includes(q) || cat.includes(q)) ? '' : 'none';
      });
    }, 200));
  }

  // ── Species search ────────────────────────────────────────
  const speciesSearch = document.getElementById('speciesSearch');
  if (speciesSearch) {
    speciesSearch.addEventListener('input', debounce(function () {
      const q = this.value.toLowerCase().trim();
      document.querySelectorAll('.species-card').forEach(card => {
        const name = (card.dataset.name || '').toLowerCase();
        card.style.display = (!q || name.includes(q)) ? '' : 'none';
      });
    }, 200));
  }

  // ── Report form character counter ─────────────────────────
  const descField = document.getElementById('description');
  const charCount  = document.getElementById('charCount');
  if (descField && charCount) {
    descField.addEventListener('input', () => {
      charCount.textContent = descField.value.length + ' / 2000';
    });
  }

  // ── File upload preview ───────────────────────────────────
  const fileInput   = document.getElementById('imageUpload');
  const previewWrap = document.getElementById('imagePreview');
  if (fileInput && previewWrap) {
    fileInput.addEventListener('change', function () {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = e => {
          previewWrap.innerHTML = `<img src="${e.target.result}" style="max-height:180px;border-radius:10px;margin-top:.8rem;" alt="Preview">`;
        };
        reader.readAsDataURL(file);
      }
    });
    // Make the whole upload-wrap clickable
    const uploadWrap = document.querySelector('.file-upload-wrap');
    if (uploadWrap) {
      uploadWrap.addEventListener('click', () => fileInput.click());
    }
  }

  // ── Admin sidebar toggle (mobile) ─────────────────────────
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebar       = document.querySelector('.adm-sidebar');
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', () => sidebar.classList.toggle('open'));
  }

  // ── Admin modal helpers ───────────────────────────────────
  window.openModal = function (id) {
    const modal = document.getElementById(id);
    if (modal) { modal.style.display = 'flex'; }
  };
  window.closeModal = function (id) {
    const modal = document.getElementById(id);
    if (modal) { modal.style.display = 'none'; }
  };
  // Close modal on backdrop click
  document.querySelectorAll('.adm-modal-backdrop').forEach(backdrop => {
    backdrop.addEventListener('click', function (e) {
      if (e.target === this) this.style.display = 'none';
    });
  });

  // ── Number counter animations ─────────────────────────────
  const statNums = document.querySelectorAll('[data-count]');
  if (statNums.length) {
    const countObs = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (!e.isIntersecting) return;
        const el  = e.target;
        const end = parseInt(el.dataset.count, 10);
        let cur   = 0;
        const step = Math.ceil(end / 60);
        const timer = setInterval(() => {
          cur = Math.min(cur + step, end);
          el.textContent = cur.toLocaleString();
          if (cur >= end) clearInterval(timer);
        }, 20);
        countObs.unobserve(el);
      });
    }, { threshold: 0.5 });
    statNums.forEach(el => countObs.observe(el));
  }

  // ── Tip filter buttons ────────────────────────────────────
  document.querySelectorAll('[data-filter-btn]').forEach(btn => {
    btn.addEventListener('click', function () {
      const filter = this.dataset.filterBtn;
      document.querySelectorAll('[data-filter-btn]').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      document.querySelectorAll('[data-category]').forEach(item => {
        item.style.display = (filter === 'all' || item.dataset.category === filter) ? '' : 'none';
      });
    });
  });

  // ── Auto-dismiss alerts ───────────────────────────────────
  const alerts = document.querySelectorAll('.alert[data-auto-dismiss]');
  alerts.forEach(a => {
    setTimeout(() => {
      a.style.transition = 'opacity .5s';
      a.style.opacity = '0';
      setTimeout(() => a.remove(), 500);
    }, 4500);
  });

}); // DOMContentLoaded

// ── Debounce utility ──────────────────────────────────────
function debounce(fn, delay) {
  let t;
  return function (...args) {
    clearTimeout(t);
    t = setTimeout(() => fn.apply(this, args), delay);
  };
}

// ── Confirm delete ────────────────────────────────────────
function confirmDelete(msg) {
  return confirm(msg || 'Are you sure you want to delete this item?');
}

// ── Copy to clipboard ─────────────────────────────────────
function copyToClipboard(text) {
  navigator.clipboard.writeText(text).then(() => {
    const notice = document.createElement('div');
    notice.textContent = '✓ Copied!';
    notice.style.cssText = 'position:fixed;bottom:2rem;left:50%;transform:translateX(-50%);background:#1a6b44;color:#fff;padding:.5rem 1.5rem;border-radius:20px;font-size:.85rem;z-index:9999;';
    document.body.appendChild(notice);
    setTimeout(() => notice.remove(), 2000);
  });
}
