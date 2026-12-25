<?php


require_once __DIR__ . '/config/database.php';
$stmt = $pdo->query('SELECT * FROM formations');
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nos Formations - SkillHub</title>

    <script src="https://cdn.tailwindcss.com"></script>


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">



    <style>
    body {
        font-family: 'Inter', sans-serif;
    }
    </style>
</head>



<body class="bg-slate-50">

    <?php

include_once __DIR__ . '/includes/header.php';

?>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <!-- Vérifier si le catalogue est vide -->
        <?php if (empty($formations)): ?>

        <div class="min-h-[70vh] flex flex-col items-center justify-center text-center">

            <div class="text-6xl mb-4">
                📚
            </div>

            <h3 class="text-2xl font-bold text-gray-800 mb-2">
                Aucune formation disponible
            </h3>

            <p class="text-gray-500">
                Le catalogue est vide pour le moment.
            </p>

        </div>

        <?php endif; ?>


        <!-- Formations Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            <?php foreach ($formations as $formation): ?>

            <article
                class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

                <!-- Image -->
                <div class="h-48 bg-indigo-100 overflow-hidden">

                    <img src="<?= htmlspecialchars($formation['image']) ?>"
                        alt="<?= htmlspecialchars($formation['insitule_formation']) ?>"
                        class="w-full h-full object-cover">

                </div>


                <!-- Content -->
                <div class="p-6">

                    <!-- Category + Level -->
                    <div class="flex justify-between items-center gap-2 mb-4">

                        <span class="text-xs font-semibold bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-full">
                            <?= htmlspecialchars($formation['categorie']) ?>
                        </span>

                        <span class="text-xs font-medium text-slate-500">
                            <?= htmlspecialchars($formation['niveau']) ?>
                        </span>

                    </div>


                    <!-- Title -->
                    <h2 class="text-xl font-bold text-slate-900 mb-3">
                        <?= htmlspecialchars($formation['insitule_formation']) ?>
                    </h2>


                    <!-- Description -->
                    <p class="text-slate-500 text-sm leading-6 mb-5">
                        <?= htmlspecialchars($formation['description']) ?>
                    </p>


                    <!-- Informations -->
                    <div class="space-y-3 text-sm text-slate-600">

                        <p>
                            <span class="font-semibold">Formateur :</span>
                            <?= htmlspecialchars($formation['nom_formateur']) ?>
                        </p>

                        <div class="flex justify-between">

                            <span>Durée</span>

                            <span class="font-medium">
                                <?= htmlspecialchars($formation['duree_heures']) ?> heures
                            </span>

                        </div>

                        <div class="flex justify-between">

                            <span>Date de début</span>

                            <span class="font-medium">
                                <?= htmlspecialchars($formation['date_debut']) ?>
                            </span>

                        </div>

                        <div class="flex justify-between">

                            <span>Places disponibles</span>

                            <span class="font-medium">
                                <?= htmlspecialchars($formation['nomber_places']) ?>
                            </span>

                        </div>

                    </div>


                    <!-- Statut -->
                    <p class="mt-4">

                        <?php if ($formation['statut'] === 'Disponible'): ?>

                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">

                            <span class="h-2 w-2 rounded-full bg-green-500"></span>

                            <?= htmlspecialchars($formation['statut']) ?>

                        </span>

                        <?php elseif ($formation['statut'] === 'Complet'): ?>

                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-700">

                            <span class="h-2 w-2 rounded-full bg-yellow-500"></span>

                            <?= htmlspecialchars($formation['statut']) ?>

                        </span>

                        <?php else: ?>

                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-gray-100 px-3 py-1 text-sm font-semibold text-gray-700">

                            <span class="h-2 w-2 rounded-full bg-gray-500"></span>

                            <?= htmlspecialchars($formation['statut']) ?>

                        </span>

                        <?php endif; ?>

                    </p>


                    <!-- Prix -->
                    <div class="border-t border-slate-100 mt-5 pt-5 flex justify-between items-center">

                        <div>

                            <p class="text-xs text-slate-400">
                                Prix de formation
                            </p>

                            <p class="text-2xl font-bold text-indigo-600">
                                <?= htmlspecialchars($formation['prix']) ?> DH
                            </p>

                        </div>

                    </div>

                </div>

                <!-- Actions -->
                <div class="border-t border-slate-100 mt-5 pt-5 grid grid-cols-3 gap-2">



                    <!-- Modifier -->
                    <a href="edit.php?id=<?= (int) $formation['id'] ?>"
                        class="text-center bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white font-semibold text-sm py-2.5 rounded-lg transition">
                        Modifier
                    </a>


                    <form action="delete.php" method="POST"
                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette formation ?');">
                        <input type="hidden" name="id" value="<?= $formation['id'] ?>">

                        <button type="submit"
                            class="w-full bg-red-50 text-red-600 hover:bg-red-600 hover:text-white font-semibold text-sm py-2.5 rounded-lg transition">
                            Supprimer
                        </button>
                    </form>

                    </form>







                </div>

            </article>

            <?php endforeach; ?>

        </div>

    </main>

    <?php
    require_once __DIR__ . '/includes/footer.php';
    ?>
</body>


</html>