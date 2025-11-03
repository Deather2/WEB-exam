<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noliktava</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="shortcut icon" href="images/noliktavaLogo.png" type="image/x-icon">
    <script src="script.js" defer></script>
</head>
<body>
    <header id="site-header" class="header">
        <a class="logo" href="#hero">
            <i class="fa-solid fa-warehouse"></i>
            <span>Noliktava</span>
        </a>
        <nav class="nav" id="main-nav">
            <a href="#hero">Sākums</a>
            <a href="#parmums">Par mums</a>
            <a href="#izejvielas">Izejvielas</a>
            <a href="#piegadataji">Piegādātāji</a>
            <a href="#pasutijumi">Pasūtījumi</a>
            <button id="theme-toggle">Change theme</button>
        </nav>

        <div class="burger" id="burger">
          <i class="fa-solid fa-bars"></i>
        </div>
    </header>

    <section id="hero" class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1>Profesionāla noliktavas pārvaldība</h1>
                <p>Droša uzglabāšana un ātra piegāde</p>
                <a href="#parmums" class="btn">Uzzināt vairāk</a>
            </div>
        </div>
    </section>

 <section id="parmums">
  <div class="container">
    <h2>Par mums</h2>
    <p>
      Mūsu noliktavas pārvaldības sistēma tika izveidota ar mērķi atvieglot izejvielu un pasūtījumu pārvaldību. 
      Mēs nodrošinām ērtu datu uzskaiti, statistiku un pārskatu sagatavošanu, lai darba process būtu ātrs un pārskatāms.
    </p>
    <h3>Mūsu komanda:</h3>
    <div class="team">
      <div class="member">
        <img src="images/team1.jpg">
        <h3>Jānis Bērziņš</h3>
        <p>Projektu vadītājs</p>
      </div>
      <div class="member">
        <img src="images/team2.jpg">
        <h3>Anna Kalniņa</h3>
        <p>Programmatūras izstrādātāja</p>
      </div>
      <div class="member">
        <img src="images/team3.jpg">
        <h3>Markuss Ozoliņš</h3>
        <p>Datubāzu speciālists</p>
      </div>
      <div class="member">
        <img src="images/team4.jpg">
        <h3>Kristaps Egle</h3>
        <p>Noliktavas direktors</p>
      </div>
      <div class="member">
        <img src="images/team5.jpg">
        <h3>Kristers Liepiņš</h3>
        <p>Loģistikas speciālists</p>
      </div>
    </div>
  </div>
</section>



<?php include 'izejvielas.php'; ?>


<section id="piegadataji" class="suppliers-section">
    <div class="container">
        <div class="intro">
            <h2>Mūsu uzticamākie piegādātāji</h2>
            <p>Sadarbojamies ar labākajiem piegādātājiem, lai nodrošinātu augstas kvalitātes izejvielas.</p>
            <p>Kopā piegādātāji: <strong id="kopskaits-piegadataji">0</strong></p>
        </div>
        <div class="grid-cards" id="karti-piegadataji"></div>
        <div class="load-more-container">
            <button id="load-more-suppliers" class="btn">Ielādēt vairāk</button>
            <button id="hide-all-suppliers" class="btn hidden">Paslēpt visus</button>
        </div>
    </div>
</section>

<section id="pasutijumi">
  <h2>Pasūtījumi</h2>
  <div class="timeline" id="timeline"></div>
  <div class="buttons">
    <button id="load-more">Ielādēt vairāk</button>
    <button id="show-less">Paslēpt visus</button>
  </div>
</section>







  <footer class="footer">
  <div class="footer-content">
    <div class="footer-col">
      <h4>Par Noliktavu</h4>
      <p>Šeit var atrast informāciju par mūsu noliktavu, piegādātājiem un pasūtījumiem.</p>
    </div>

    <div class="footer-col">
      <h4>Sociālie tīkli</h4>
      <ul>
        <li><a href="./"><i class="fab fa-facebook-f"></i></a></li>
        <li><a href="./"><i class="fab fa-instagram"></i></a></li>
        <li><a href="./"><i class="fab fa-linkedin-in"></i></a></li>
        <li><a href="./"><i class="fab fa-github"></i></a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Navigācija</h4>
      <ul>
        <li><a href="#hero">Sākums</a></li>
        <li><a href="#parmums">Par mums</a></li>
        <li><a href="#izejvielas">Izejvielas</a></li>
        <li><a href="#piegadataji">Piegādātāji</a></li>
        <li><a href="#pasutijumi">Pasūtījumi</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Kontakti</h4>
      <div class="contact">
        <p><i class="fas fa-map-marker-alt"></i> Ventspils iela 51, Liepāja, LV-3405</p>
        <p><i class="fas fa-envelope"></i> info@noliktava.lv</p>
        <p><i class="fas fa-phone"></i> +371 20000000</p>
      </div>
    </div>
  </div>
</footer>
<div class="footer-bottom">
    <p>&copy; 2025 Noliktava. Visas tiesības aizsargātas.</p>
</div>
</body>
</html>