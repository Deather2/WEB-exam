<?php
include('header.php');
include('../con_db.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$raw_sql = "SELECT id, nosaukums FROM noliktava_izejvielas ORDER BY nosaukums ASC";
$raw_result = $savienojums->query($raw_sql);
$raws = [];
if ($raw_result) {
    while ($row = $raw_result->fetch_assoc()) {
        $raws[] = $row;
    }
}
?>
<div class="pas-konteiners">
    <h1 class="page-title"><i class="fa-solid fa-list"></i> Pasūtījumi</h1>
    <button class="pas-pievienot-poga" onclick="openModal('add')"><i class="fa-solid fa-plus"></i> Pievienot jaunu</button>

    <table class="pas-tabula">
        <thead>
            <tr>
                <th>ID</th>
                <th>Izejviela</th>
                <th>Daudzums</th>
                <th>Pasūtītājs</th>
                <th>Statuss</th>
                <th>Darbības</th>
            </tr>
        </thead>
        <tbody id="pas-tbody">
            <tr><td colspan="6">Ielādē…</td></tr>
        </tbody>
    </table>
</div>

<div class="pas-modal-logs" id="pas-crud-modal-overlay">
    <div class="pas-modal-saturs">
        <button class="pas-modal-close-btn" onclick="closeModal()"><i class="fa-solid fa-times"></i></button>
        <h2 id="pas-modal-title">Pievienot jaunu pasūtījumu</h2>
        <form id="pas-crud-form">
            <input type="hidden" id="pas-action" name="action" value="add">
            <input type="hidden" id="pas-id" name="id">

            <label>Izejviela:</label>
            <div class="pas-dropdown-konteiners">
                <input type="text" id="pas-raw-search" placeholder="Meklēt izejvielu..." class="pas-meklesanas-lauks">
                <select id="pas-raw-id" name="izejviela_id">
                    <option value="">Izvēlieties izejvielu</option>
                    <?php foreach ($raws as $r): ?>
                        <option value="<?php echo $r['id']; ?>" data-nosaukums="<?php echo htmlspecialchars($r['nosaukums']); ?>">
                            <?php echo htmlspecialchars($r['nosaukums']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <label>Daudzums:</label>
            <input type="number" id="pas-daudzums" name="daudzums" required min="0">

            <label>Pasūtītājs:</label>
            <input type="text" id="pas-pasutitajs" name="pasutitajs" required>

            <label>Statuss:</label>
            <select id="pas-statuss" name="statuss" required>
                <option value="jauns">jauns</option>
                <option value="apstrāde">apstrāde</option>
                <option value="pabeigts">pabeigts</option>
            </select>

            <button type="submit" class="pas-btn">Saglabāt</button>

            <div class="pas-laiki">
                <span id="pas-izveidots-laiks"></span>
                <span id="pas-redigets-laiks"></span>
            </div>
        </form>
    </div>
</div>

<div class="pas-pazinojums" id="pas-notification"></div>
<script src="pasutijumi-script.js" defer></script>
<?php include('footer.php'); ?>
