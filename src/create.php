<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une formation - SkillHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen">

    <main class="max-w-4xl mx-auto px-5 py-10">

        <!-- Header -->
        <div class="mb-8">
            <a href="index.php"
               class="text-indigo-600 text-sm font-medium hover:underline">
                ← Retour au catalogue
            </a>

            <h1 class="text-3xl font-bold text-slate-900 mt-5">
                Ajouter une formation
            </h1>

            <p class="text-slate-500 mt-2">
                Remplissez les informations pour créer une nouvelle formation.
            </p>
        </div>

        <!-- Form -->
        <form action="store.php" method="POST" novalidate
              class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">

            <h2 class="text-lg font-semibold mb-6">
                Informations générales
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Intitulé -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">
                        Intitulé de la formation *
                    </label>

                    <input type="text" name="insitule_formation"
                           placeholder="Ex: PHP et MySQL"
                           required
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">
                        Description *
                    </label>

                    <textarea name="description" rows="4"
                              placeholder="Décrivez la formation..."
                              required
                              class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <!-- Catégorie -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Catégorie *
                    </label>

                    <select name="categorie" required
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-white">
                        <option value="">Choisir une catégorie</option>
                        <option value="Développement Web">Développement Web</option>
                        <option value="Design">Design</option>
                        <option value="Marketing Digital">Marketing Digital</option>
                        <option value="Data">Data</option>
                        <option value="Management">Management</option>
                    </select>
                </div>

                <!-- Formateur -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Nom du formateur *
                    </label>

                    <input type="text" name="nom_formateur"
                           placeholder="Nom du formateur"
                           required
                           class="w-full border border-slate-200 rounded-xl px-4 py-3">
                </div>

                <!-- Niveau -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Niveau *
                    </label>

                    <select name="niveau" required
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-white">
                        <option value="">Choisir un niveau</option>
                        <option value="Débutant">Débutant</option>
                        <option value="Intermédiaire">Intermédiaire</option>
                        <option value="Avancé">Avancé</option>
                    </select>
                </div>

                <!-- Durée -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Durée (heures) *
                    </label>

                    <input type="number" name="duree_heures"
                           min="1" required
                           placeholder="Ex: 40"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3">
                </div>

                <!-- Prix -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Prix (DH) *
                    </label>

                    <input type="number" name="prix"
                           min="0" step="0.01" required
                           placeholder="Ex: 1500"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3">
                </div>

                <!-- Date -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Date de début *
                    </label>

                    <input type="date" name="date_debut"
                           required
                           class="w-full border border-slate-200 rounded-xl px-4 py-3">
                </div>

                <!-- Places -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Nombre de places *
                    </label>

                    <input type="number" name="nomber_places"
                           min="1" required
                           placeholder="Ex: 20"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3">
                </div>

                <!-- Image -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">
                        URL de l'image *
                    </label>

                    <input type="url" name="image"
                           placeholder="https://example.com/image.jpg"
                           required
                           class="w-full border border-slate-200 rounded-xl px-4 py-3">
                </div>

                <!-- Statut -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Statut *
                    </label>

                    <select name="statut" required
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-white">
                        <option value="">Choisir un statut</option>
                        <option value="Disponible">Disponible</option>
                        <option value="Complet">Complet</option>
                        <option value="Annulé">Annulé</option>
                    </select>
                </div>

            </div>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-8 pt-6 border-t border-slate-100">

                <a href="index.php"
                   class="text-center px-6 py-3 rounded-xl border border-slate-200 font-medium hover:bg-slate-50">
                    Annuler
                </a>

                <button type="submit" name = "ajouter"
                        class="px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
                    Ajouter la formation
                </button>

            </div>

        </form>

    </main>

</body>
</html>
