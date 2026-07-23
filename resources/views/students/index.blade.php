<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Students</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="p-6 text-slate-900">
    <main class="max-w-xl">
        <h1 class="text-2xl font-bold">Find Students</h1>
        <p class="mt-2 text-slate-600">Search by name characters and age range.</p>

        @if ($errors->any())
            <div class="mt-4 text-red-700" role="alert">
                <p>Please correct the following:</p>
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.search') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block font-medium">Name characters</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    placeholder="e.g. an"
                    class="mt-1 block rounded border border-slate-300 px-3 py-2"
                >
            </div>

            <div>
                <label for="age_from" class="block font-medium">Age from</label>
                <input
                    id="age_from"
                    name="age_from"
                    type="number"
                    min="0"
                    value="{{ old('age_from') }}"
                    class="mt-1 block rounded border border-slate-300 px-3 py-2"
                >
            </div>

            <div>
                <label for="age_to" class="block font-medium">Age to</label>
                <input
                    id="age_to"
                    name="age_to"
                    type="number"
                    min="0"
                    value="{{ old('age_to') }}"
                    class="mt-1 block rounded border border-slate-300 px-3 py-2"
                >
            </div>

            <button type="submit" class="rounded bg-blue-600 px-4 py-2 font-medium text-white">
                Search
            </button>
        </form>
    </main>
</body>
</html>
