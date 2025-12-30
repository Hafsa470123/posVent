<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bon Sortie</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <h1 class="text-2xl font-bold mb-4">
        Merci De choise Un Bon Sortie:
    </h1>

    <div class="mb-6">
        <select class="w-full md:w-1/2 bg-yellow-400 text-black font-semibold px-4 py-2 rounded-lg">
            <option>FOURNISSEUR-RefBS-001-01/02/2025</option>
        </select>
    </div>

    <p class="font-semibold mb-3">➡ Resultat APRES SELECT</p>

    @include('partials.table-bon-sortie')

</body>
</html>
