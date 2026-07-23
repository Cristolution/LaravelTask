<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Results</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="p-6 text-slate-900">
    <main class="max-w-3xl">
        <h1 class="text-2xl font-bold">Student Results</h1>
        <p class="mt-2 text-slate-600">Results based on your search.</p>

        <dl class="mt-6 space-y-1">
            <div>
                <dt class="inline font-medium">Name characters:</dt>
                <dd class="inline">{{ $name !== '' ? $name : 'All names' }}</dd>
            </div>
            <div>
                <dt class="inline font-medium">Age from:</dt>
                <dd class="inline">{{ $ageFrom ?? 'No minimum' }}</dd>
            </div>
            <div>
                <dt class="inline font-medium">Age to:</dt>
                <dd class="inline">{{ $ageTo ?? 'No maximum' }}</dd>
            </div>
        </dl>

        @if ($students === [])
            <p class="mt-6">No students matched your search.</p>
        @else
            <table class="mt-6 border-collapse text-left">
                <thead>
                    <tr>
                        <th scope="col" class="border-b px-4 py-2">#</th>
                        <th scope="col" class="border-b px-4 py-2">Name</th>
                        <th scope="col" class="border-b px-4 py-2">Age</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $index => $student)
                        <tr>
                            <td class="border-b px-4 py-2">{{ $index + 1 }}</td>
                            <td class="border-b px-4 py-2">{{ $student['name'] }}</td>
                            <td class="border-b px-4 py-2">{{ $student['age'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <p class="mt-6">
            <a href="{{ route('students.index') }}" class="text-blue-600 underline">Return to Home</a>
        </p>
    </main>
</body>
</html>
