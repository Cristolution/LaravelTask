<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * @var list<array{name: string, age: int}>
     */
    private array $students = [
        ['name' => 'Alice Johnson', 'age' => 20],
        ['name' => 'Bob Smith', 'age' => 22],
        ['name' => 'Charlie Brown', 'age' => 19],
        ['name' => 'Diana Prince', 'age' => 21],
        ['name' => 'Ethan Hunt', 'age' => 25],
        ['name' => 'Fiona Gallagher', 'age' => 23],
        ['name' => 'George Miller', 'age' => 20],
        ['name' => 'Hannah Lee', 'age' => 18],
        ['name' => 'Ian Wright', 'age' => 24],
        ['name' => 'Julia Roberts', 'age' => 26],
        ['name' => 'Kevin Hart', 'age' => 22],
        ['name' => "Liam O'Brien", 'age' => 19],
        ['name' => 'Mia Wong', 'age' => 21],
        ['name' => 'Noah Davis', 'age' => 23],
        ['name' => 'Olivia Park', 'age' => 20],
        ['name' => 'Peter Pan', 'age' => 17],
        ['name' => 'Quinn Adams', 'age' => 24],
        ['name' => 'Rachel Green', 'age' => 22],
        ['name' => 'Sam Wilson', 'age' => 25],
        ['name' => 'Tina Turner', 'age' => 27],
        ['name' => 'Uma Thurman', 'age' => 26],
        ['name' => 'Victor Hugo', 'age' => 28],
        ['name' => 'Wendy Darling', 'age' => 18],
        ['name' => 'Xavier Lopez', 'age' => 23],
        ['name' => 'Yara Shahidi', 'age' => 19],
        ['name' => 'Zachary Taylor', 'age' => 22],
        ['name' => 'Anna Kendrick', 'age' => 21],
        ['name' => 'Brian May', 'age' => 24],
        ['name' => 'Carla Diaz', 'age' => 20],
        ['name' => 'Derek Shepherd', 'age' => 25],
    ];

    public function index(): View
    {
        return view('students.index');
    }

    public function search(Request $request): RedirectResponse
    {
        $filters = $request->validate($this->filterRules());

        return redirect()->route('students.results', $filters);
    }

    public function results(Request $request): View
    {
        $filters = $request->validate($this->filterRules());
        $name = trim((string) ($filters['name'] ?? ''));
        $ageFrom = $filters['age_from'] ?? null;
        $ageTo = $filters['age_to'] ?? null;

        return view('students.results', [
            'students' => $this->filterStudents($name, $ageFrom, $ageTo),
            'name' => $name,
            'ageFrom' => $ageFrom,
            'ageTo' => $ageTo,
        ]);
    }

    /**
     * @return array<string, list<string>>
     */
    private function filterRules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'age_from' => ['nullable', 'integer', 'min:0'],
            'age_to' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return list<array{name: string, age: int}>
     */
    private function filterStudents(string $name, ?int $ageFrom, ?int $ageTo): array
    {
        if ($ageFrom === null && $ageTo === null) {
            return [];
        }

        if ($ageFrom !== null && $ageTo !== null && $ageFrom > $ageTo) {
            return [];
        }

        $nameCharacters = $this->nameCharacters($name);
        $matchingStudents = [];

        foreach ($this->students as $student) {
            if (($ageFrom !== null && $student['age'] < $ageFrom)
                || ($ageTo !== null && $student['age'] > $ageTo)) {
                continue;
            }

            $studentName = Str::lower($student['name']);
            $containsNameCharacter = $nameCharacters === []
                || collect($nameCharacters)->contains(
                    fn (string $character): bool => Str::contains($studentName, $character)
                );

            if ($containsNameCharacter) {
                $matchingStudents[] = $student;
            }
        }

        return $matchingStudents;
    }

    /**
     * @return list<string>
     */
    private function nameCharacters(string $name): array
    {
        if ($name === '') {
            return [];
        }

        $characters = preg_split('//u', Str::lower($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_unique($characters));
    }
}
