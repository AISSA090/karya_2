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
                <?php if (!empty($errors)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4">
                <?php foreach ($errors as $err): ?>
                <p><?= e($err) ?></p>
                <?php endforeach; ?>
                </div>
                <?php endif; ?>


        <!-- Form Card -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">Ajouter / Modifier un véhicule</h2>
            <div class="hidden bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4"></div>

            <form method="POST" action="vehicules.php" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="marque" class="block text-sm font-medium text-gray-700 mb-1">Marque</label>
                    <input type="text" id="marque" name="marque" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="modele" class="block text-sm font-medium text-gray-700 mb-1">Modèle</label>
                    <input type="text" id="modele" name="modele" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="immatriculation" class="block text-sm font-medium text-gray-700 mb-1">Immatriculation (12345-A-6)</label>
                    <input type="text" id="immatriculation" name="immatriculation" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="prix_jour" class="block text-sm font-medium text-gray-700 mb-1">Prix / jour (centimes)</label>
                    <input type="number" id="prix_jour" name="prix_jour" min="20000" max="80000" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="lg:col-span-2">
                    <label for="image_url" class="block text-sm font-medium text-gray-700 mb-1">URL de l'image du véhicule</label>
                    <input type="url" id="image_url" name="image_url"
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="md:col-span-2 lg:col-span-3 flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Enregistrer</button>
                    <a href="vehicules.php" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg">Annuler</a>
                </div>
            </form>
        </div>

        <!-- Empty Table -->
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
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>