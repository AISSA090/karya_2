<?php
require_once 'config/db.php';

$errors = [];
$editEntretien = null;
$filterVehiculeId = filter_var($_GET['vehicule_id'] ?? '', FILTER_VALIDATE_INT) ?: 0;

if (isset($_GET['delete'])) {
    $deleteId = filter_var($_GET['delete'], FILTER_VALIDATE_INT);
    if ($deleteId) {
        try {
            $del = db()->prepare("DELETE FROM entretien WHERE entretien_id = ?");
            $del->execute([$deleteId]);
            redirect('entretiens.php');
        } catch (PDOException $ex) {
            $errors[] = "Erreur lors de la suppression de l'entretien.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['entretien_id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
    $vehiculeId = filter_var($_POST['vehicule_id'] ?? '', FILTER_VALIDATE_INT);
    $type = trim($_POST['type'] ?? '');
    $datePrevue = trim($_POST['date_prevue'] ?? '');
    $dateRealisee = trim($_POST['date_realisee'] ?? '');
    $cout = filter_var(trim($_POST['cout'] ?? ''), FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0]
    ]);

    if (!$vehiculeId) {
        $errors[] = "Veuillez choisir un véhicule.";
    }
    if (mb_strlen($type) < 2 || mb_strlen($type) > 100) {
        $errors[] = "Type d'entretien invalide (2 à 100 caractères).";
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $datePrevue)) {
        $errors[] = "Date prévue obligatoire et invalide.";
    }
    if ($dateRealisee !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateRealisee) || $dateRealisee < $datePrevue)) {
        $errors[] = "La date réalisée doit être valide et supérieure ou égale à la date prévue.";
    }
    if ($cout === false) {
        $errors[] = "Coût invalide (entier supérieur ou égal à 0).";
    }

    if (empty($errors)) {
        $dateRealiseeVal = $dateRealisee !== '' ? $dateRealisee : null;
        try {
            if ($id > 0) {
                $stmt = db()->prepare("UPDATE entretien SET vehicule_id = ?, type = ?, date_prevue = ?, date_realisee = ?, cout = ? WHERE entretien_id = ?");
                $stmt->execute([$vehiculeId, $type, $datePrevue, $dateRealiseeVal, $cout, $id]);
            } else {
                $stmt = db()->prepare("INSERT INTO entretien (vehicule_id, type, date_prevue, date_realisee, cout) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$vehiculeId, $type, $datePrevue, $dateRealiseeVal, $cout]);
            }
            redirect('entretiens.php');
        } catch (PDOException $ex) {
            $errors[] = "Erreur d'enregistrement de l'entretien.";
        }
    }
}

if (isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId) {
        try {
            $stmt = db()->prepare("SELECT * FROM entretien WHERE entretien_id = ?");
            $stmt->execute([$editId]);
            $editEntretien = $stmt->fetch() ?: null;
        } catch (PDOException $ex) {
            $errors[] = "Impossible de charger cet entretien.";
        }
    }
}

try {
    $vehiculesList = db()->query("SELECT vehicule_id, marque, modele, immatriculation FROM vehicule ORDER BY marque ASC, modele ASC")->fetchAll();

    if ($filterVehiculeId > 0) {
        $stmt = db()->prepare("
            SELECT e.entretien_id, e.type, e.date_prevue, e.date_realisee, e.cout,
                   v.marque, v.modele, v.immatriculation
            FROM entretien e
            INNER JOIN vehicule v ON e.vehicule_id = v.vehicule_id
            WHERE e.vehicule_id = ?
            ORDER BY e.date_prevue DESC
        ");
        $stmt->execute([$filterVehiculeId]);
        $entretiens = $stmt->fetchAll();
    } else {
        $entretiens = db()->query("
            SELECT e.entretien_id, e.type, e.date_prevue, e.date_realisee, e.cout,
                   v.marque, v.modele, v.immatriculation
            FROM entretien e
            INNER JOIN vehicule v ON e.vehicule_id = v.vehicule_id
            ORDER BY v.marque ASC, v.modele ASC, e.date_prevue DESC
        ")->fetchAll();
    }
} catch (PDOException $ex) {
    $vehiculesList = [];
    $entretiens = [];
    $errors[] = "Impossible de charger les entretiens.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya — Entretiens</title>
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
                <a href="paiements.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Paiements</a>
                <a href="entretiens.php" class="h-full flex items-center border-b-2 border-blue-600 text-blue-600">Entretiens</a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Gestion des Entretiens</h1>
                <p class="text-sm text-gray-500">Ajouter et consulter l'historique d'entretien par véhicule</p>
            </div>
            <form method="GET" action="entretiens.php" class="flex items-center gap-2">
                <select name="vehicule_id"
                        class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous les véhicules</option>
                    <?php foreach ($vehiculesList as $v): ?>
                        <option value="<?= (int)$v['vehicule_id'] ?>" <?= $filterVehiculeId === (int)$v['vehicule_id'] ? 'selected' : '' ?>>
                            <?= e($v['marque'] . ' ' . $v['modele'] . ' (' . $v['immatriculation'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg">Filtrer</button>
                <?php if ($filterVehiculeId > 0): ?>
                    <a href="entretiens.php" class="px-3 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm rounded-lg">Tous</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">Ajouter / Modifier un entretien</h2>

            <?php if (!empty($errors)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4">
                    <?php foreach ($errors as $err): ?>
                        <p><?= e($err) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="entretiens.php" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <input type="hidden" name="entretien_id" value="<?= (int)($editEntretien['entretien_id'] ?? 0) ?>">

                <div>
                    <label for="vehicule_id" class="block text-sm font-medium text-gray-700 mb-1">Véhicule</label>
                    <select id="vehicule_id" name="vehicule_id" required
                            class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Choisir un véhicule --</option>
                        <?php foreach ($vehiculesList as $v): ?>
                            <option value="<?= (int)$v['vehicule_id'] ?>" <?= ((int)($editEntretien['vehicule_id'] ?? 0) === (int)$v['vehicule_id']) ? 'selected' : '' ?>>
                                <?= e($v['marque'] . ' ' . $v['modele'] . ' (' . $v['immatriculation'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type d'entretien</label>
                    <input type="text" id="type" name="type" value="<?= e($editEntretien['type'] ?? '') ?>" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="cout" class="block text-sm font-medium text-gray-700 mb-1">Coût (centimes)</label>
                    <input type="number" id="cout" name="cout" min="0"
                           value="<?= isset($editEntretien['cout']) ? (int)$editEntretien['cout'] : '' ?>" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="date_prevue" class="block text-sm font-medium text-gray-700 mb-1">Date prévue</label>
                    <input type="date" id="date_prevue" name="date_prevue" value="<?= e($editEntretien['date_prevue'] ?? '') ?>" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="date_realisee" class="block text-sm font-medium text-gray-700 mb-1">Date réalisée (optionnel)</label>
                    <input type="date" id="date_realisee" name="date_realisee" value="<?= e($editEntretien['date_realisee'] ?? '') ?>"
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Enregistrer</button>
                    <a href="entretiens.php" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg">Annuler</a>
                </div>
            </form>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs font-semibold uppercase text-gray-500">
                        <th class="px-6 py-3.5">Véhicule</th>
                        <th class="px-6 py-3.5">Type</th>
                        <th class="px-6 py-3.5">Date prévue</th>
                        <th class="px-6 py-3.5">Date réalisée</th>
                        <th class="px-6 py-3.5">Coût (centimes)</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    <?php foreach ($entretiens as $en): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium"><?= e($en['marque'] . ' ' . $en['modele'] . ' (' . $en['immatriculation'] . ')') ?></td>
                            <td class="px-6 py-4"><?= e($en['type']) ?></td>
                            <td class="px-6 py-4"><?= e($en['date_prevue']) ?></td>
                            <td class="px-6 py-4"><?= $en['date_realisee'] ? e($en['date_realisee']) : '—' ?></td>
                            <td class="px-6 py-4"><?= (int)$en['cout'] ?></td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="entretiens.php?edit=<?= (int)$en['entretien_id'] ?>" class="text-blue-600 hover:underline">Modifier</a>
                                <a href="entretiens.php?delete=<?= (int)$en['entretien_id'] ?>" class="text-red-600 hover:underline">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>