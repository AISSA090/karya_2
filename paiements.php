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
            <p class="text-sm text-gray-500">Enregistrer et suivre les paiements des réservations</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">Ajouter un paiement</h2>
            <div class="hidden bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4"></div>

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
                        <option value="">Sélectionner...</option>
                    </select>
                </div>
                <div>
                    <label for="montant" class="block text-sm font-medium text-gray-700 mb-1">Montant (centimes)</label>
                    <input type="number" id="montant" name="montant" min="1" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="date_paiement" class="block text-sm font-medium text-gray-700 mb-1">Date de paiement</label>
                    <input type="date" id="date_paiement" name="date_paiement" required
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="mode" class="block text-sm font-medium text-gray-700 mb-1">Mode</label>
                    <select id="mode" name="mode" required
                            class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="especes">espèces</option>
                        <option value="carte">carte</option>
                        <option value="virement">virement</option>
                    </select>
                </div>
                <div class="md:col-span-2 lg:col-span-4 flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Enregistrer</button>
                    <a href="paiements.php" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg">Annuler</a>
                </div>
            </form>
        </div>

        <!-- Empty Table -->
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs font-semibold uppercase text-gray-500">
                        <th class="px-6 py-3.5">Réservation</th>
                        <th class="px-6 py-3.5">Montant (centimes)</th>
                        <th class="px-6 py-3.5">Date</th>
                        <th class="px-6 py-3.5">Mode</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>