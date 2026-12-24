<?php
require_once 'config/db.php';

$errors = [];

if (isset($_GET['delete'])) {
    $deleteId = filter_var($_GET['delete'], FILTER_VALIDATE_INT);
    if ($deleteId) {
        try {
            $del = db()->prepare("DELETE FROM paiement WHERE paiement_id = ?");
            $del->execute([$deleteId]);
            redirect('paiements.php');
        } catch (PDOException $ex) {
            $errors[] = "Erreur lors de la suppression du paiement.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservationId = filter_var($_POST['reservation_id'] ?? '', FILTER_VALIDATE_INT);
    $montant = filter_var(trim($_POST['montant'] ?? ''), FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
    $datePaiement = trim($_POST['date_paiement'] ?? '');
    $mode = trim($_POST['mode'] ?? '');

    if (!$reservationId) {
        $errors[] = "Veuillez choisir une réservation.";
    }
    if ($montant === false) {
        $errors[] = "Montant invalide (entier positif en centimes).";
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $datePaiement)) {
        $errors[] = "Date de paiement invalide.";
    }
    if (!in_array($mode, ['especes', 'carte', 'virement'], true)) {
        $errors[] = "Mode de paiement invalide.";
    }

    if (empty($errors)) {
        try {
            $stmtRes = db()->prepare("SELECT DATEDIFF(date_de_fin, date_de_debut) * prix_par_jour AS total FROM reservation WHERE reservation_id = ?");
            $stmtRes->execute([$reservationId]);
            $reservation = $stmtRes->fetch();

            if (!$reservation) {
                $errors[] = "Réservation introuvable.";
            } else {
                $totalDu = (int)$reservation['total'];

                $stmtSum = db()->prepare("SELECT COALESCE(SUM(montant), 0) FROM paiement WHERE reservation_id = ?");
                $stmtSum->execute([$reservationId]);
                $dejaPaye = (int)$stmtSum->fetchColumn();

                $resteDu = $totalDu - $dejaPaye;

                if ($montant > $resteDu) {
                    $errors[] = "Paiement refusé : le montant dépasse le reste dû (" . $resteDu . " centimes).";
                } else {
                    $stmt = db()->prepare("INSERT INTO paiement (reservation_id, montant, date_paiement, mode) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$reservationId, $montant, $datePaiement, $mode]);
                    redirect('paiements.php');
                }
            }
        } catch (PDOException $ex) {
            $errors[] = "Erreur d'enregistrement du paiement.";
        }
    }
}

try {
    $reservationsList = db()->query("
        SELECT r.reservation_id, c.nom AS client_nom,
               DATEDIFF(r.date_de_fin, r.date_de_debut) * r.prix_par_jour AS total_du,
               COALESCE(SUM(p.montant), 0) AS deja_paye
        FROM reservation r
        INNER JOIN client c ON r.client_id = c.client_id
        LEFT JOIN paiement p ON r.reservation_id = p.reservation_id
        GROUP BY r.reservation_id, c.nom, r.date_de_debut, r.date_de_fin, r.prix_par_jour
        ORDER BY r.reservation_id DESC
    ")->fetchAll();

    $paiements = db()->query("
        SELECT p.paiement_id, p.reservation_id, p.montant, p.date_paiement, p.mode, c.nom AS client_nom
        FROM paiement p
        INNER JOIN reservation r ON p.reservation_id = r.reservation_id
        INNER JOIN client c ON r.client_id = c.client_id
        ORDER BY p.date_paiement DESC, p.paiement_id DESC
    ")->fetchAll();
} catch (PDOException $ex) {
    $reservationsList = [];
    $paiements = [];
    $errors[] = "Impossible de charger les paiements.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya — Paiements</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center gap-8">
            <a href="clients.php" class="font-bold text-xl text-blue-600">Kraya</a>
            <nav class="flex items-center gap-6 h-full text-sm font-medium">
                <a href="clients.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Clients</a>
                <a href="vehicules.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Véhicules</a>
                <a href="reservations.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Réservations</a>
                <a href="paiements.php" class="h-full flex items-center border-b-2 border-blue-600 text-blue-600">Paiements</a>
                <a href="entretiens.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Entretiens</a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">Gestion des Paiements</h1>
            <p class="text-sm text-gray-500">Enregistrer et suivre les paiements liés aux réservations</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">Ajouter un paiement</h2>

            <?php if (!empty($errors)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4">
                    <?php foreach ($errors as $err): ?>
                        <p><?= e($err) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="paiements.php" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="reservation_id" class="block text-sm font-medium text-gray-700 mb-1">Réservation</label>
                    <select id="reservation_id" name="reservation_id" required
                            class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Choisir une réservation --</option>
                        <?php foreach ($reservationsList as $r): ?>
                            <?php $reste = (int)$r['total_du'] - (int)$r['deja_paye']; ?>
                            <option value="<?= (int)$r['reservation_id'] ?>">
                                <?= (int)$r['reservation_id'] ?> — <?= e($r['client_nom']) ?> (Reste : <?= $reste ?> centimes)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="montant" class="block text-sm font-medium text-gray-700 mb-1">Montant (centimes)</label>
                    <input type="number" id="montant" name="montant" min="1" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="date_paiement" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input type="date" id="date_paiement" name="date_paiement" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="mode" class="block text-sm font-medium text-gray-700 mb-1">Mode</label>
                    <select id="mode" name="mode" required
                            class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="especes">Espèces</option>
                        <option value="carte">Carte</option>
                        <option value="virement">Virement</option>
                    </select>
                </div>

                <div class="md:col-span-2 lg:col-span-4 flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Enregistrer</button>
                    <a href="paiements.php" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg">Annuler</a>
                </div>
            </form>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs font-semibold uppercase text-gray-500">
                        <th class="px-6 py-3.5">Réservation</th>
                        <th class="px-6 py-3.5">Montant (centimes)</th>
                        <th class="px-6 py-3.5">Date</th>
                        <th class="px-6 py-3.5">Mode</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    <?php foreach ($paiements as $p): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium">#<?= (int)$p['reservation_id'] ?> — <?= e($p['client_nom']) ?></td>
                            <td class="px-6 py-4"><?= (int)$p['montant'] ?></td>
                            <td class="px-6 py-4"><?= e($p['date_paiement']) ?></td>
                            <td class="px-6 py-4"><?= e($p['mode']) ?></td>
                            <td class="px-6 py-4 text-right">
                                <a href="paiements.php?delete=<?= (int)$p['paiement_id'] ?>" class="text-red-600 hover:underline">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>