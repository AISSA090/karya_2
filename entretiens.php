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
        <div>
            <h1 class="text-2xl font-bold">Gestion des Entretiens</h1>
            <p class="text-sm text-gray-500">Historique de maintenance par véhicule</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">Ajouter un entretien</h2>
            <div class="hidden bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4"></div>
                <?php if (!empty($errors)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4">
                <?php foreach ($errors as $err): ?>
                <p><?= e($err) ?></p>
                <?php endforeach; ?>
                </div>
                <?php endif; ?>

            <form method="POST" action="entretiens.php" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="vehicule_id" class="block text-sm font-medium text-gray-700 mb-1">Véhicule</label>
                    <select id="vehicule_id" name="vehicule_id" required
                            class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Sélectionner...</option>
                    </select>
                </div>
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type d'entretien</label>
                    <input type="text" id="type" name="type" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="date_entretien" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input type="date" id="date_entretien" name="date_entretien" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="cout" class="block text-sm font-medium text-gray-700 mb-1">Coût (centimes)</label>
                    <input type="number" id="cout" name="cout" min="0" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="md:col-span-2 lg:col-span-4 flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Enregistrer</button>
                    <a href="entretiens.php" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg">Annuler</a>
                </div>
            </form>
        </div>

        <!-- Empty Table -->
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs font-semibold uppercase text-gray-500">
                        <th class="px-6 py-3.5">Véhicule</th>
                        <th class="px-6 py-3.5">Type</th>
                        <th class="px-6 py-3.5">Date</th>
                        <th class="px-6 py-3.5">Coût (centimes)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>