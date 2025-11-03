const header = document.getElementById('site-header');

window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

document.addEventListener("DOMContentLoaded", function() {
    let offset = 0;
    const limit = 3;
    const container = document.getElementById('karti-piegadataji');
    const loadMoreBtn = document.getElementById('load-more-suppliers');
    const hideAllBtn = document.getElementById('hide-all-suppliers');
    let totalSuppliers = 0;

    function fetchSuppliers() {
        fetch(`get_piegadataji.php?offset=${offset}&limit=${limit}`)
            .then(response => response.json())
            .then(dati => {
                totalSuppliers = dati.kopskaits;
                document.getElementById('kopskaits-piegadataji').textContent = totalSuppliers;

                dati.piegadataji.forEach((piegadatajs) => {
                    const karte = document.createElement('div');
                    karte.classList.add('supplier-card');
                    karte.innerHTML = `
                        <div class="icon"><i class="fas fa-truck"></i></div>
                        <h3>${piegadatajs.nosaukums}</h3>
                        <p><i class="fas fa-user"></i> <strong>Kontakta persona:</strong> ${piegadatajs.kontakta_persona}</p>
                        <p><i class="fas fa-phone"></i> <strong>Tel.:</strong> ${piegadatajs.talrunis}</p>
                        <p><i class="fas fa-envelope"></i> <strong>E-pasts:</strong> ${piegadatajs.epasts}</p>
                        <p><i class="fas fa-map-marker-alt"></i> <strong>Adrese:</strong> ${piegadatajs.adrese}</p>
                    `;
                    container.appendChild(karte);
                });

                if (offset + limit >= totalSuppliers) {
                    loadMoreBtn.classList.add('hidden');
                } else {
                    loadMoreBtn.classList.remove('hidden');
                }

                if (offset > 0) {
                    hideAllBtn.classList.remove('hidden');
                } else {
                    hideAllBtn.classList.add('hidden');
                }
            })
            .catch(error => console.error('Kļūda ielādējot piegādātājus:', error));
    }

    function resetSuppliers() {
        container.innerHTML = '';
        offset = 0;
        fetchSuppliers();
    }

    fetchSuppliers();

    loadMoreBtn.addEventListener('click', () => {
        offset += limit;
        fetchSuppliers();
    });

    hideAllBtn.addEventListener('click', resetSuppliers);
});

let offset = 0;
const limit = 3;

function statusClass(status) {
  switch(status) {
    case "jauns": return "pending";
    case "apstrāde": return "processing";
    case "pabeigts": return "done";
    default: return "";
  }
}

function loadPasutijumi(reset = false) {
  const timeline = document.getElementById("timeline");
  const loadMoreBtn = document.getElementById('load-more');
  const showLessBtn = document.getElementById('show-less');

  if (reset) {
    offset = 0;
    timeline.innerHTML = "";
  }

  fetch(`get_pasutijumi.php?offset=${offset}&limit=${limit}`)
    .then(res => res.json())
    .then(data => {
      data.pasutijumi.forEach(p => {
        const item = document.createElement("div");
        item.className = "timeline-item";
        item.innerHTML = `
          <div class="timeline-date">${p.izveidots.split(" ")[0]}</div>
          <div class="timeline-content">
            <h3>Pasūtījums #${p.id}</h3>
            <p><strong>Pasūtītājs:</strong> ${p.pasutitajs}</p>
            <p><strong>Daudzums:</strong> ${p.daudzums}</p>
            <span class="status ${statusClass(p.statuss)}">${p.statuss}</span>
          </div>
        `;
        timeline.appendChild(item);
      });

      offset += data.pasutijumi.length;

      showLessBtn.style.display = offset > limit ? "inline-block" : "none";

      if (offset >= data.total) {
        loadMoreBtn.style.display = "none";
      } else {
        loadMoreBtn.style.display = "inline-block";
      }
    });
}

document.getElementById('load-more').addEventListener('click', () => loadPasutijumi());
document.getElementById('show-less').addEventListener('click', () => loadPasutijumi(true));

loadPasutijumi();

document.querySelectorAll('a[href^="#"]').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    const target = document.querySelector(link.getAttribute('href'));
    const headerOffset = document.querySelector('.header').offsetHeight;
    const elementPosition = target.getBoundingClientRect().top;
    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

    window.scrollTo({
      top: offsetPosition,
      behavior: "smooth"
    });
  });
});

const toggleBtn = document.getElementById('theme-toggle');

const savedTheme = localStorage.getItem('theme');
if (savedTheme) {
    document.documentElement.setAttribute('data-theme', savedTheme);
}

toggleBtn.addEventListener('click', () => {
    let currentTheme = document.documentElement.getAttribute('data-theme');
    if (currentTheme === 'warehouse') {
        document.documentElement.removeAttribute('data-theme');
        localStorage.setItem('theme', 'light');
    } else {
        document.documentElement.setAttribute('data-theme', 'warehouse');
        localStorage.setItem('theme', 'warehouse');
    }
});

const burger = document.getElementById('burger');
const nav = document.getElementById('main-nav');

burger.addEventListener('click', (e) => {
  e.stopPropagation(); 
  nav.classList.toggle('show');
});

nav.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => {
    nav.classList.remove('show');
  });
});

document.addEventListener('click', (e) => {
  if (!nav.contains(e.target) && !burger.contains(e.target)) {
    nav.classList.remove('show');
  }
});