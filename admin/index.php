<?php
include('header.php');
include('../con_db.php');

$res_izejvielas = $savienojums->query("SELECT SUM(daudzums) as kop_izejvielas FROM noliktava_izejvielas");
$izejvielas = $res_izejvielas->fetch_assoc()['kop_izejvielas'] ?? 0;

$statuses = ['jauns', 'apstrāde', 'pabeigts'];
$orders_count = [];
foreach ($statuses as $status) {
    $stmt = $savienojums->prepare("SELECT COUNT(*) as skaits FROM noliktava_pasutijumi WHERE statuss = ?");
    $stmt->bind_param("s", $status);
    $stmt->execute();
    $orders_count[$status] = $stmt->get_result()->fetch_assoc()['skaits'] ?? 0;
    $stmt->close();
}

$res_last_orders = $savienojums->query("SELECT id, pasutitajs, izveidots, statuss FROM noliktava_pasutijumi ORDER BY izveidots DESC LIMIT 5");
$res_clients = $savienojums->query("SELECT COUNT(*) as klienti FROM noliktava_lietotaji");
$clients_count = $res_clients->fetch_assoc()['klienti'] ?? 0;

$res_top_piegadataji = $savienojums->query("
    SELECT p.nosaukums, COUNT(np.id) as pasutijumu_skaits, p.izveidots
    FROM noliktava_piegadataji p
    LEFT JOIN noliktava_izejvielas ni ON p.id = ni.piegadataja_id
    LEFT JOIN noliktava_pasutijumi np ON ni.id = np.izejviela_id
    GROUP BY p.id
    ORDER BY pasutijumu_skaits DESC, p.izveidots DESC
    LIMIT 5
");
?>

<div class="admin-container">
    <h1 class="page-title"><i class="fa-solid fa-chart-line"></i> Admin Panel - Statistika</h1>

    <div class="cards-row">
        <div class="card blue-card">
            <div class="card-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
            <h3>Kopējais izejvielu daudzums</h3>
            <p class="card-value"><?php echo $izejvielas; ?></p>
        </div>
        <div class="card green-card">
            <div class="card-icon"><i class="fa-solid fa-users"></i></div>
            <h3>Kopējais klientu skaits</h3>
            <p class="card-value"><?php echo $clients_count; ?></p>
        </div>
        <div class="card orange-card">
            <div class="card-icon"><i class="fa-solid fa-clipboard-list"></i></div>
            <h3>Pasūtījumu statistika</h3>
            <ul class="status-list">
                <li><span>Jauni:</span> <?php echo $orders_count['jauns']; ?></li>
                <li><span>Apstrāde:</span> <?php echo $orders_count['apstrāde']; ?></li>
                <li><span>Pabeigts:</span> <?php echo $orders_count['pabeigts']; ?></li>
            </ul>
        </div>
    </div>

    <div class="tables-row">
        <div class="table-card">
            <h3><i class="fa-solid fa-clipboard"></i> Pēdējie 5 pasūtījumi</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Klients</th>
                        <th>Datums</th>
                        <th>Statuss</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $res_last_orders->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['pasutitajs']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($order['izveidots'])); ?></td>
                            <td class="status-<?php echo strtolower($order['statuss']); ?>">
                                <?php echo $order['statuss']; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="table-card">
            <h3><i class="fa-solid fa-truck"></i> Top 5 piegādātāji</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nosaukums</th>
                        <th>Pasūtījumu skaits</th>
                        <th>Pievienots</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($piegadatajs = $res_top_piegadataji->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($piegadatajs['nosaukums']); ?></td>
                            <td><?php echo $piegadatajs['pasutijumu_skaits']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($piegadatajs['izveidots'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>