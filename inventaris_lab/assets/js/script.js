/* =====================================================================
   SISTEM INVENTARIS LAB STTI NIIT — Main JavaScript
   ===================================================================== */

document.addEventListener('DOMContentLoaded', function () {

    /* ---------------- PAGE LOADER ---------------- */
    const loader = document.getElementById('page-loader');
    if (loader) {
        window.addEventListener('load', () => setTimeout(() => loader.classList.add('loaded'), 250));
    }

    /* ---------------- DARK / LIGHT MODE TOGGLE ---------------- */
    const html = document.documentElement;
    const btnTheme = document.getElementById('btnThemeToggle');
    const iconTheme = document.getElementById('iconTheme');

    function terapkanTema(tema) {
        html.setAttribute('data-theme', tema);
        if (iconTheme) {
            iconTheme.classList.remove('fa-moon', 'fa-sun');
            iconTheme.classList.add(tema === 'dark' ? 'fa-sun' : 'fa-moon');
        }
        localStorage.setItem('tema-inventaris', tema);
    }

    const temaTersimpan = localStorage.getItem('tema-inventaris') || 'light';
    terapkanTema(temaTersimpan);

    if (btnTheme) {
        btnTheme.addEventListener('click', () => {
            const temaSaatIni = html.getAttribute('data-theme');
            terapkanTema(temaSaatIni === 'dark' ? 'light' : 'dark');
        });
    }

    /* ---------------- SIDEBAR TOGGLE / COLLAPSE ---------------- */
    const sidebar = document.getElementById('sidebar');
    const btnSidebarToggle = document.getElementById('btnSidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function isMobile() { return window.innerWidth <= 991; }

    if (btnSidebarToggle) {
        btnSidebarToggle.addEventListener('click', () => {
            if (isMobile()) {
                sidebar.classList.toggle('mobile-show');
                sidebarOverlay.classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
            }
        });
    }
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('mobile-show');
            sidebarOverlay.classList.remove('show');
        });
    }
    // Restore collapsed state on desktop
    if (!isMobile() && localStorage.getItem('sidebar-collapsed') === 'true' && sidebar) {
        sidebar.classList.add('collapsed');
    }

    /* ---------------- DIGITAL CLOCK ---------------- */
    const elJam = document.getElementById('jamDigital');
    const elTanggal = document.getElementById('tanggalDigital');
    const hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
    const bulanList = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    function updateJam() {
        if (!elJam) return;
        const now = new Date();
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');
        elJam.textContent = `${jam}:${menit}:${detik}`;
        if (elTanggal) {
            elTanggal.textContent = `${hariList[now.getDay()]}, ${now.getDate()} ${bulanList[now.getMonth()]} ${now.getFullYear()}`;
        }
    }
    updateJam();
    setInterval(updateJam, 1000);

    /* ---------------- SCROLL TO TOP ---------------- */
    const btnScrollTop = document.getElementById('btnScrollTop');
    if (btnScrollTop) {
        window.addEventListener('scroll', () => {
            btnScrollTop.classList.toggle('show', window.scrollY > 250);
        });
        btnScrollTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    /* ---------------- RIPPLE EFFECT ON BUTTONS ---------------- */
    document.querySelectorAll('.btn').forEach(btn => {
        btn.classList.add('ripple');
        btn.addEventListener('click', function (e) {
            const rect = this.getBoundingClientRect();
            const circle = document.createElement('span');
            const size = Math.max(rect.width, rect.height);
            circle.className = 'ripple-circle';
            circle.style.width = circle.style.height = size + 'px';
            circle.style.left = (e.clientX - rect.left - size / 2) + 'px';
            circle.style.top = (e.clientY - rect.top - size / 2) + 'px';
            this.appendChild(circle);
            setTimeout(() => circle.remove(), 650);
        });
    });

    /* ---------------- LOADING BUTTON ON FORM SUBMIT ---------------- */
    document.querySelectorAll('form[data-loading-btn]').forEach(form => {
        form.addEventListener('submit', function () {
            if (!this.checkValidity()) return;
            const btn = this.querySelector('[type="submit"]');
            if (btn) {
                btn.dataset.original = btn.innerHTML;
                btn.classList.add('btn-loading');
                btn.innerHTML = '<span class="btn-spinner"></span> Menyimpan...';
            }
        });
    });

    /* ---------------- BOOTSTRAP VALIDATION ---------------- */
    document.querySelectorAll('.needs-validation').forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            this.classList.add('was-validated');
        }, false);
    });

    /* ---------------- IMAGE UPLOAD PREVIEW ---------------- */
    const inputGambar = document.getElementById('inputFotoBarang');
    const previewGambar = document.getElementById('previewGambar');
    if (inputGambar && previewGambar) {
        inputGambar.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    previewGambar.src = e.target.result;
                    previewGambar.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    /* ---------------- TABLE SEARCH (CLIENT-SIDE) ---------------- */
    const searchInput = document.getElementById('tableSearch');
    const targetTable = document.getElementById('tabelInventaris');
    if (searchInput && targetTable) {
        searchInput.addEventListener('keyup', function () {
            const kata = this.value.toLowerCase();
            targetTable.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(kata) ? '' : 'none';
            });
        });
    }

    /* ---------------- TABLE SORT (CLIENT-SIDE) ---------------- */
    document.querySelectorAll('th[data-sort]').forEach(th => {
        th.addEventListener('click', function () {
            const table = this.closest('table');
            const tbody = table.querySelector('tbody');
            const index = Array.from(this.parentNode.children).indexOf(this);
            const asc = !this.classList.contains('sort-asc');

            table.querySelectorAll('th').forEach(h => h.classList.remove('sort-asc', 'sort-desc'));
            this.classList.add(asc ? 'sort-asc' : 'sort-desc');

            const rows = Array.from(tbody.querySelectorAll('tr'));
            rows.sort((a, b) => {
                const A = a.children[index].textContent.trim().toLowerCase();
                const B = b.children[index].textContent.trim().toLowerCase();
                if (!isNaN(A) && !isNaN(B)) return asc ? A - B : B - A;
                return asc ? A.localeCompare(B) : B.localeCompare(A);
            });
            rows.forEach(r => tbody.appendChild(r));
        });
    });

    /* ---------------- SweetAlert2: KONFIRMASI HAPUS ---------------- */
    document.querySelectorAll('.btn-hapus-konfirmasi').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const url = this.getAttribute('href') || this.dataset.url;
            const nama = this.dataset.nama || 'data ini';
            Swal.fire({
                title: 'Hapus Data?',
                html: `Apakah Anda yakin ingin menghapus <b>${nama}</b>? Data yang sudah dihapus tidak dapat dikembalikan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fa-solid fa-trash"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#64748B',
                background: getComputedStyle(document.documentElement).getPropertyValue('--clr-card'),
                color: getComputedStyle(document.documentElement).getPropertyValue('--clr-text'),
                customClass: { popup: 'animate-zoom' }
            }).then(result => {
                if (result.isConfirmed) window.location.href = url;
            });
        });
    });

    /* ---------------- TOAST NOTIFICATION (dipanggil dari PHP via data attribute) ---------------- */
    const toastData = document.getElementById('toastData');
    if (toastData) {
        const tipe = toastData.dataset.tipe || 'success';
        const pesan = toastData.dataset.pesan || '';
        if (pesan) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: tipe,
                title: pesan,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: getComputedStyle(document.documentElement).getPropertyValue('--clr-card'),
                color: getComputedStyle(document.documentElement).getPropertyValue('--clr-text'),
            });
        }
    }
});
