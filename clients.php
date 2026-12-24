<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/db.php';

try {
    $stmt = db()->query("SELECT client_id, nom, telephone, email FROM client ORDER BY nom ASC");
    $clients = $stmt->fetchAll();
} catch (PDOException $ex) {
    $clients = [];
    $error = "Failed ";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya — Clients</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center gap-8">
            <a href="clients.php" class="font-bold text-xl text-blue-600">Kraya</a>
            <nav class="flex items-center gap-6 h-full text-sm font-medium">
                <a href="clients.php" class="h-full flex items-center border-b-2 border-blue-600 text-blue-600">Clients</a>
                <a href="vehicules.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Véhicules</a>
                <a href="reservations.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Réservations</a>
                <a href="paiements.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Paiements</a>
                <a href="entretiens.php" class="h-full flex items-center border-b-2 border-transparent text-gray-600 hover:text-gray-900">Entretiens</a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Gestion des Clients</h1>
                <p class="text-sm text-gray-500">Ajouter, rechercher et gérer les clients</p>
            </div>
            <form method="GET" action="clients.php">
                <input type="text" name="q" placeholder="Rechercher par nom..."
                       class="w-64 px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </form>
        </div>

        <!-- Form Card -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">Ajouter / Modifier un client</h2>
            <div class="hidden bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4"></div>

            <form method="POST" action="clients.php" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom (2 à 40 car.)</label>
                    <input type="text" id="nom" name="nom" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone (06XXXXXXXX)</label>
                    <input type="text" id="telephone" name="telephone" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email"
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Enregistrer</button>
                    <a href="clients.php" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg">Annuler</a>
                </div>
            </form>
        </div>

        <!-- Empty Table -->
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs font-semibold uppercase text-gray-500">
                        <th class="px-6 py-3.5">Nom</th>
                        <th class="px-6 py-3.5">Téléphone</th>
                        <th class="px-6 py-3.5">Email</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <?php if (!empty($error)): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4">
        <?= e($error) ?>
    </div>
<?php endif; ?>
                <tbody class="divide-y divide-gray-200 text-sm">
                   <?php foreach ($clients as $c): ?>
                    <tr class="hover:bg-gray-50">
                     <td class="px-6 py-4 font-medium"><?= e($c['nom']) ?></td>
                    <td class="px-6 py-4"><?= e($c['telephone']) ?></td>
                   <td class="px-6 py-4"><?= e($c['email']) ?></td>
                 <td class="px-6 py-4 text-right space-x-2">
                 <a href="clients.php?edit=<?= (int)$c['client_id'] ?>" class="text-blue-600 hover:underline">Modifier</a>
                    <a href="clients.php?delete=<?= (int)$c['client_id'] ?>" class="text-red-600 hover:underline">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>
            </table>
        </div>
    </main>

</body>
</html>
