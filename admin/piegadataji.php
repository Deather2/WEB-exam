<?php
include('header.php');
include('../con_db.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<div class="pieg-konteiners">
    <h1 class="page-title"><i class="fa-solid fa-truck"></i> Piegādātāji</h1>
    <button class="pieg-pievienot-poga" onclick="piegOpenModal('add')"><i class="fa-solid fa-plus"></i> Pievienot jaunu</button>

    <table class="pieg-tabula">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nosaukums</th>
                <th>Kontakta persona</th>
                <th>Tālrunis</th>
                <th>E-pasts</th>
                <th>Adrese</th>
                <th>Darbības</th>
            </tr>
        </thead>
        <tbody id="pieg-tbody">
            <tr><td colspan="7">Ielādē…</td></tr>
        </tbody>
    </table>
</div>

<div class="pieg-modal-logs" id="pieg-crud-modal-overlay">
    <div class="pieg-modal-saturs">
        <button class="pieg-modal-close-btn" onclick="piegCloseModal()"><i class="fa-solid fa-times"></i></button>
        <h2 id="pieg-modal-title">Pievienot jaunu piegādātāju</h2>
        <form id="pieg-crud-form">
            <input type="hidden" id="pieg-action" name="action" value="add">
            <input type="hidden" id="pieg-id" name="id">

            <label>Nosaukums:</label>
            <input type="text" id="pieg-nosaukums" name="nosaukums" required>

            <label>Kontakta persona:</label>
            <input type="text" id="pieg-kontakta_persona" name="kontakta_persona" required>

            <label>Tālrunis:</label>
            <input type="text" id="pieg-talrunis" name="talrunis" required>

            <label>E-pasts:</label>
            <input type="email" id="pieg-epasts" name="epasts" required>

            <label>Adrese:</label>
            <input type="text" id="pieg-adrese" name="adrese" required>

            <button type="submit" class="pieg-btn">Saglabāt</button>

            <div class="pieg-laiki">
                <span id="pieg-izveidots-laiks"></span>
                <span id="pieg-redigets-laiks"></span>
            </div>
        </form>
    </div>
</div>

<div class="pieg-pazinojums" id="pieg-notification"></div>
<script src="piegadataji-script.js" defer></script>
<?php include('footer.php'); ?>
