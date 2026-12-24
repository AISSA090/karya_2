<?php
require_once 'config/db.php';

$errors = [];
$editReservation = null;

if (isset($_GET['delete'])) {
    $deleteId = filter_var($_GET['delete'], FILTER_VALIDATE_INT);
    if ($deleteId) {
        try {
            $del = db()->prepare("DELETE FROM reservation WHERE reservation_id = ?");
            $del->execute([$deleteId]);
            redirect('reservations.php');
        } catch (PDOException $ex) {
            $errors[] = "Impossible de supprimer : cette réservation est peut-être liée à des paiements.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['reservation_id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
    $clientId = filter_var($_POST['client_id'] ?? '', FILTER_VALIDATE_INT);
    $vehiculeId = filter_var($_POST['vehicule_id'] ?? '', FILTER_VALIDATE_INT);
    $dateDebut = trim($_POST['date_de_debut'] ?? '');
    $dateFin = trim($_POST['date_de_fin'] ?? '');
    $prix = filter_var($_POST['prix_par_jour'] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
    $caution = filter_var(trim($_POST['caution'] ?? ''), FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 500000]
    ]);
    $status = trim($_POST['status'] ?? 'en_attente');

    if (!$clientId || !$vehiculeId) {
        $errors[] = "Veuillez choisir un client et un véhicule.";
    }
    if ($dateDebut === '' || $dateFin === '' || $dateFin <= $dateDebut) {
        $errors[] = "La date de fin doit être après la date de début.";
    }
    if ($prix === false) {
        $errors[] = "Prix / jour invalide.";
    }
    if ($caution === false) {
        $errors[] = "Caution invalide (0 à 500000).";
    }
    if (!in_array($status, ['en_attente', 'confirmee', 'en_cours', 'terminee', 'annulee'], true)) {
        $errors[] = "Statut invalide.";
    }

    if (empty($errors)) {
        try {
            if ($id > 0) {
                $stmt = db()->prepare("UPDATE reservation SET client_id = ?, vehicule_id = ?, date_de_debut = ?, date_de_fin = ?, prix_par_jour = ?, caution = ?, status = ? WHERE reservation_id = ?");
                $stmt->execute([$clientId, $vehiculeId, $dateDebut, $dateFin, $prix, $caution, $status, $id]);
            } else {
                $stmt = db()->prepare("INSERT INTO reservation (client_id, vehicule_id, date_de_debut, date_de_fin, prix_par_jour, caution, status, date_de_creation) VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE())");
                $stmt->execute([$clientId, $vehiculeId, $dateDebut, $dateFin, $prix, $caution, $status]);
            }
            redirect('reservations.php');
        } catch (PDOException $ex) {
            $errors[] = "Erreur d'enregistrement de la réservation.";
        }
    }
}

if (isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId) {
        try {
            $stmt = db()->prepare("SELECT * FROM reservation WHERE reservation_id = ?");
            $stmt->execute([$editId]);
            $editReservation = $stmt->fetch() ?: null;
        } catch (PDOException $ex) {
            $errors[] = "Impossible de charger cette réservation.";
        }
    }
}

try {
    $clientsList = db()->query("SELECT client_id, nom FROM client ORDER BY nom ASC")->fetchAll();
    $vehiculesList = db()->query("SELECT vehicule_id, marque, modele, immatriculation FROM vehicule ORDER BY marque ASC")->fetchAll();
    $reservations = db()->query("
        SELECT r.reservation_id, r.date_de_debut, r.date_de_fin, r.prix_par_jour, r.status,
               c.nom AS client_nom, v.marque, v.modele
        FROM reservation r
        INNER JOIN client c ON r.client_id = c.client_id
        INNER JOIN vehicule v ON r.vehicule_id = v.vehicule_id
        ORDER BY r.date_de_debut DESC
    ")->fetchAll();
} catch (PDOException $ex) {
    $clientsList = [];
    $vehiculesList = [];
    $reservations = [];
    $errors[] = "Impossible de charger les réservations.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya — Réservations</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center gap-8">
            <a href="clients.php" class="font-bold text-xl text-blue-600">Kraya</a>
            <nav class="flex items-center gap-6 h-full text-sm font-medium">
                <a href="clients.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Clients</a>
                <a href="vehicules.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Véhicules</a>
                <a href="reservations.php" class="h-full flex items-center border-b-2 border-blue-600 text-blue-600">Réservations</a>
                <a href="paiements.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Paiements</a>
                <a href="entretiens.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Entretiens</a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">Gestion des Réservations</h1>
            <p class="text-sm text-gray-500">Créer, modifier et suivre les locations</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">Ajouter / Modifier une réservation</h2>

            <?php if (!empty($errors)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4">
                    <?php foreach ($errors as $err): ?>
                        <p><?= e($err) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="reservations.php" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <input type="hidden" name="reservation_id" value="<?= (int)($editReservation['reservation_id'] ?? 0) ?>">

                <div>
                    <label for="client_id" class="block text-sm font-medium text-gray-700 mb-1">Client</label>
                    <select id="client_id" name="client_id" required
                            class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Choisir un client --</option>
                        <?php foreach ($clientsList as $c): ?>
                            <option value="<?= (int)$c['client_id'] ?>" <?= ((int)($editReservation['client_id'] ?? 0) === (int)$c['client_id']) ? 'selected' : '' ?>>
                                <?= e($c['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="vehicule_id" class="block text-sm font-medium text-gray-700 mb-1">Véhicule</label>
                    <select id="vehicule_id" name="vehicule_id" required
                            class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Choisir un véhicule --</option>
                        <?php foreach ($vehiculesList as $v): ?>
                            <option value="<?= (int)$v['vehicule_id'] ?>" <?= ((int)($editReservation['vehicule_id'] ?? 0) === (int)$v['vehicule_id']) ? 'selected' : '' ?>>
                                <?= e($v['marque'] . ' ' . $v['modele'] . ' (' . $v['immatriculation'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <?php $currentStatus = $editReservation['status'] ?? 'en_attente'; ?>
                    <select id="status" name="status" required
                            class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="en_attente" <?= $currentStatus === 'en_attente' ? 'selected' : '' ?>>en_attente</option>
                        <option value="confirmee" <?= $currentStatus === 'confirmee' ? 'selected' : '' ?>>confirmee</option>
                        <option value="en_cours" <?= $currentStatus === 'en_cours' ? 'selected' : '' ?>>en_cours</option>
                        <option value="terminee" <?= $currentStatus === 'terminee' ? 'selected' : '' ?>>terminee</option>
                        <option value="annulee" <?= $currentStatus === 'annulee' ? 'selected' : '' ?>>annulee</option>
                    </select>
                </div>

                <div>
                    <label for="date_de_debut" class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                    <input type="date" id="date_de_debut" name="date_de_debut" value="<?= e($editReservation['date_de_debut'] ?? '') ?>" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="date_de_fin" class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                    <input type="date" id="date_de_fin" name="date_de_fin" value="<?= e($editReservation['date_de_fin'] ?? '') ?>" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="prix_par_jour" class="block text-sm font-medium text-gray-700 mb-1">Prix / jour (centimes)</label>
                    <input type="number" id="prix_par_jour" name="prix_par_jour" min="1"
                           value="<?= isset($editReservation['prix_par_jour']) ? (int)$editReservation['prix_par_jour'] : '' ?>" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="caution" class="block text-sm font-medium text-gray-700 mb-1">Caution (centimes)</label>
                    <input type="number" id="caution" name="caution" min="0" max="500000"
                           value="<?= isset($editReservation['caution']) ? (int)$editReservation['caution'] : 0 ?>" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Enregistrer</button>
                    <a href="reservations.php" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg">Annuler</a>
                </div>
            </form>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs font-semibold uppercase text-gray-500">
                        <th class="px-6 py-3.5">Client</th>
                        <th class="px-6 py-3.5">Véhicule</th>
                        <th class="px-6 py-3.5">Début</th>
                        <th class="px-6 py-3.5">Fin</th>
                        <th class="px-6 py-3.5">Prix / jour</th>
                        <th class="px-6 py-3.5">Statut</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    <?php foreach ($reservations as $r): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium"><?= e($r['client_nom']) ?></td>
                            <td class="px-6 py-4"><?= e($r['marque'] . ' ' . $r['modele']) ?></td>
                            <td class="px-6 py-4"><?= e($r['date_de_debut']) ?></td>
                            <td class="px-6 py-4"><?= e($r['date_de_fin']) ?></td>
                            <td class="px-6 py-4"><?= (int)$r['prix_par_jour'] ?></td>
                            <td class="px-6 py-4"><?= e($r['status']) ?></td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="reservations.php?edit=<?= (int)$r['reservation_id'] ?>" class="text-blue-600 hover:underline">Modifier</a>
                                <a href="reservations.php?delete=<?= (int)$r['reservation_id'] ?>" class="text-red-600 hover:underline">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>