<?php
require_once 'config/db.php';

$errors = [];
$editVehicule = null;

if (isset($_GET['delete'])) {
    $deleteId = filter_var($_GET['delete'], FILTER_VALIDATE_INT);
    if ($deleteId) {
        try {
            $check = db()->prepare("SELECT COUNT(*) FROM reservation WHERE vehicule_id = ?");
            $check->execute([$deleteId]);
            if ((int)$check->fetchColumn() > 0) {
                $errors[] = "Impossible de supprimer : ce véhicule a des réservations.";
            } else {
                $del = db()->prepare("DELETE FROM vehicule WHERE vehicule_id = ?");
                $del->execute([$deleteId]);
                redirect('vehicules.php');
            }
        } catch (PDOException $ex) {
            $errors[] = "Impossible de supprimer : ce véhicule est lié à des réservations ou des entretiens.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['vehicule_id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
    $marque = trim($_POST['marque'] ?? '');
    $modele = trim($_POST['modele'] ?? '');
    $immatriculation = trim($_POST['immatriculation'] ?? '');
    $prix = filter_var($_POST['prix_par_jour'] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 20000, 'max_range' => 80000]
    ]);

    if (mb_strlen($marque) < 2 || mb_strlen($marque) > 50) {
        $errors[] = "Marque invalide (2 à 50 caractères).";
    }
    if (mb_strlen($modele) < 1 || mb_strlen($modele) > 50) {
        $errors[] = "Modèle invalide (1 à 50 caractères).";
    }
    if (!preg_match('/^\d{1,5}-[A-Za-z]-\d{1,2}$/', $immatriculation)) {
        $errors[] = "Immatriculation invalide (ex: 12345-A-6).";
    }
    if ($prix === false) {
        $errors[] = "Prix / jour invalide (entre 20000 et 80000).";
    }

    if (empty($errors)) {
        try {
            if ($id > 0) {
                $stmt = db()->prepare("UPDATE vehicule SET marque = ?, modele = ?, immatriculation = ?, prix_par_jour = ? WHERE vehicule_id = ?");
                $stmt->execute([$marque, $modele, $immatriculation, $prix, $id]);
            } else {
                $stmt = db()->prepare("INSERT INTO vehicule (immatriculation, marque, modele, annee, carburant, couleur, prix_par_jour, kilometrage) VALUES (?, ?, ?, 2024, 'Diesel', 'Blanc', ?, 0)");
                $stmt->execute([$immatriculation, $marque, $modele, $prix]);
            }
            redirect('vehicules.php');
        } catch (PDOException $ex) {
            $errors[] = "Erreur d'enregistrement (vérifiez que l'immatriculation est unique).";
        }
    }
}

if (isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId) {
        try {
            $stmt = db()->prepare("SELECT * FROM vehicule WHERE vehicule_id = ?");
            $stmt->execute([$editId]);
            $editVehicule = $stmt->fetch() ?: null;
        } catch (PDOException $ex) {
            $errors[] = "Impossible de charger ce véhicule.";
        }
    }
}

try {
    $stmt = db()->query("SELECT vehicule_id, marque, modele, immatriculation, prix_par_jour FROM vehicule ORDER BY marque ASC");
    $vehicules = $stmt->fetchAll();
} catch (PDOException $ex) {
    $vehicules = [];
    $errors[] = "Impossible de charger les véhicules.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya — Véhicules</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center gap-8">
            <a href="clients.php" class="font-bold text-xl text-blue-600">Kraya</a>
            <nav class="flex items-center gap-6 h-full text-sm font-medium">
                <a href="clients.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Clients</a>
                <a href="vehicules.php" class="h-full flex items-center border-b-2 border-blue-600 text-blue-600">Véhicules</a>
                <a href="reservations.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Réservations</a>
                <a href="paiements.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Paiements</a>
                <a href="entretiens.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Entretiens</a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">Gestion des Véhicules</h1>
            <p class="text-sm text-gray-500">Parc automobile disponible à la location</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">Ajouter / Modifier un véhicule</h2>

            <?php if (!empty($errors)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4">
                    <?php foreach ($errors as $err): ?>
                        <p><?= e($err) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="vehicules.php" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <input type="hidden" name="vehicule_id" value="<?= (int)($editVehicule['vehicule_id'] ?? 0) ?>">

                <div>
                    <label for="marque" class="block text-sm font-medium text-gray-700 mb-1">Marque</label>
                    <input type="text" id="marque" name="marque" value="<?= e($editVehicule['marque'] ?? '') ?>" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="modele" class="block text-sm font-medium text-gray-700 mb-1">Modèle</label>
                    <input type="text" id="modele" name="modele" value="<?= e($editVehicule['modele'] ?? '') ?>" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="immatriculation" class="block text-sm font-medium text-gray-700 mb-1">Immatriculation (12345-A-6)</label>
                    <input type="text" id="immatriculation" name="immatriculation" value="<?= e($editVehicule['immatriculation'] ?? '') ?>" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="prix_par_jour" class="block text-sm font-medium text-gray-700 mb-1">Prix / jour (centimes)</label>
                    <input type="number" id="prix_par_jour" name="prix_par_jour" min="20000" max="80000"
                           value="<?= isset($editVehicule['prix_par_jour']) ? (int)$editVehicule['prix_par_jour'] : '' ?>" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Enregistrer</button>
                    <a href="vehicules.php" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg">Annuler</a>
                </div>
            </form>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs font-semibold uppercase text-gray-500">
                        <th class="px-6 py-3.5">Image</th>
                        <th class="px-6 py-3.5">Véhicule</th>
                        <th class="px-6 py-3.5">Immatriculation</th>
                        <th class="px-6 py-3.5">Prix / jour (centimes)</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    <?php foreach ($vehicules as $v): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-400 text-xs">—</td>
                            <td class="px-6 py-4 font-medium"><?= e($v['marque'] . ' ' . $v['modele']) ?></td>
                            <td class="px-6 py-4"><?= e($v['immatriculation']) ?></td>
                            <td class="px-6 py-4"><?= (int)$v['prix_par_jour'] ?></td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="vehicules.php?edit=<?= (int)$v['vehicule_id'] ?>" class="text-blue-600 hover:underline">Modifier</a>
                                <a href="vehicules.php?delete=<?= (int)$v['vehicule_id'] ?>" class="text-red-600 hover:underline">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>