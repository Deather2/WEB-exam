<?php
include('header.php');
include('../con_db.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$suppliers_sql = "SELECT id, nosaukums FROM noliktava_piegadataji ORDER BY nosaukums ASC";
$suppliers_result = $savienojums->query($suppliers_sql);
$suppliers = [];
if ($suppliers_result) {
    while ($row = $suppliers_result->fetch_assoc()) {
        $suppliers[] = $row;
    }
}
?>
<div class="izejvielas-konteiners">
    <h1 class="page-title"><i class="fa-solid fa-box"></i> Izejvielas</h1>
    <button class="pievienot-poga" onclick="openModal('add')"><i class="fa-solid fa-plus"></i> Pievienot jaunu</button>

    <table class="izejvielas-tabula">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nosaukums</th>
                <th>Apraksts</th>
                <th>Daudzums</th>
                <th>Piegādātāja nosaukums</th>
                <th>Attēls</th>
                <th>Darbības</th>
            </tr>
        </thead>
        <tbody id="izejvielas-tbody">
            <tr><td colspan="7">Ielādē…</td></tr>
        </tbody>
    </table>
</div>

<div class="modalais-logas" id="crud-modal-overlay">
    <div class="modalais-saturs">
        <button class="modal-close-btn" onclick="closeModal()"><i class="fa-solid fa-times"></i></button>
        <h2 id="modal-title">Pievienot jaunu izejvielu</h2>
        <form id="crud-form" enctype="multipart/form-data">
            <input type="hidden" id="action" name="action" value="add">
            <input type="hidden" id="id" name="id">

            <label>Nosaukums:</label>
            <input type="text" id="nosaukums" name="nosaukums" required>

            <label>Apraksts:</label>
            <textarea id="apraksts" name="apraksts"></textarea>

            <label>Daudzums:</label>
            <input type="number" id="daudzums" name="daudzums" required min="0">

            <label>Piegādātājs:</label>
            <div class="dropdown-konteiners">
                <input type="text" id="piegadataja_meklesana" placeholder="Meklēt piegādātāju..." class="meklesanas-lauks">
                <select id="piegadataja_id" name="piegadataja_id">
                    <option value="">Izvēlieties piegādātāju</option>
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?php echo $supplier['id']; ?>" data-nosaukums="<?php echo htmlspecialchars($supplier['nosaukums']); ?>">
                            <?php echo htmlspecialchars($supplier['nosaukums']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <label>Attēls:</label>
            <div class="file-input-wrapper">
                <input type="file" id="attels" name="attels" accept="image/*" class="file-input">
            </div>
            <img id="preview-attels" src="" alt="Preview" width="100">

            <button type="submit" class="btn">Saglabāt</button>

            <div class="laiki">
                <span id="izveidots-laiks"></span>
                <span id="redigets-laiks"></span>
            </div>
        </form>
    </div>
</div>


<div class="pazinojums" id="notification"></div>
<script src="izejvielas-script.js" defer></script>
<?php include('footer.php'); ?>
