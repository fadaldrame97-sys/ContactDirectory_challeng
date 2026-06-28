<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des contacts</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="max-w-4xl mx-auto mt-10 bg-white shadow-lg rounded-lg p-6">

        <h1 class="text-3xl font-bold text-center mb-6">
            Liste des contacts
        </h1>

        <table class="w-full border-collapse border border-gray-300">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="border border-gray-300 px-4 py-2">Nom</th>
                    <th class="border border-gray-300 px-4 py-2">Email</th>
                    <th class="border border-gray-300 px-4 py-2">Téléphone</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($contacts as $contact)
                    <tr class="hover:bg-gray-100">
                        <td class="border border-gray-300 px-4 py-2">
                            {{ $contact->name }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            {{ $contact->email }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            {{ $contact->phone }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</body>
</html>