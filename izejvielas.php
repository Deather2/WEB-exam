<section id="izejvielas">
  <div class="text-side">
    <h2>Mūsu izejvielas</h2>
    <p>Šeit ir norādītas izejvielas, kas mums pašlaik ir vislielākajā daudzumā noliktavā.</p>
    
    <div class="stats">
        <p>Kopā dažādi produkti: <strong id="total-products">0</strong></p>
        <p>Kopējais daudzums: <strong id="total-qty">0</strong></p>
        <p>Top 3: <strong id="top3">---</strong></p>
    </div>
  </div>
  
  <div class="cards-side" id="cards-container">
  </div>
</section>

<script>
function loadIzejvielas() {
    fetch('get_izejvielas.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('total-products').innerText = data.stats.kopskaits;
            document.getElementById('total-qty').innerText = data.stats.kop_daudzums;
            document.getElementById('top3').innerText = data.stats.top3;

            const container = document.getElementById('cards-container');
            container.innerHTML = '';
            data.cards.forEach(card => {
                const div = document.createElement('div');
                div.className = `card ${card.highlight}`;
                div.innerHTML = `<h3>${card.nosaukums}</h3><p>Daudzums: ${card.daudzums}</p>`;
                container.appendChild(div);
            });
        });
}

loadIzejvielas();

setInterval(loadIzejvielas, 15000);
</script>
