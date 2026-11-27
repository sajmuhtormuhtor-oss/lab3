<?php

namespace Database\Seeders;

use App\Models\CupWinner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CupWinnerSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'year' => 2019,
                'venue' => 'Белфаст',
                'country' => 'Великобритания',
                'winner' => 'Arlan Kokshetau',
                'winner_country' => 'Казахстан',
                'logo' => 'logos/1.png',
                'final_date' => '2019-01-11',
                'description' => 'HC Arlan из Кокшетау (Казахстан) выиграл Континентальный кубок в 2019 году. Финальный турнир принимал Белфаст (Великобритания) с 11 по 13 января: Arlan как чемпион Казахстана вышел в него вместе с хозяевами Belfast Giants, польским GKS Katowice и белорусским HK Gomel. Второе место занял Belfast Giants, третье место GKS Katowice.',
            ],
            [
                'year' => 2022,
                'venue' => 'Ольборг',
                'country' => 'Дания',
                'winner' => 'Cracovia Krakow',
                'winner_country' => 'Польша',
                'logo' => 'logos/2.png',
                'final_date' => '2022-03-04',
                'description' => 'Краковская Cracovia в 2022 году стала первой польской командой, выигравшей Континентальный кубок. Финальный турнир прошёл в Ольборге (Дания) с 4 по 6 марта 2022 года: Cracovia обыграла чемпиона Казахстана Saryarka Karaganda со счётом 2:1, а затем хозяев Aalborg Pirates со счётом 4:0. Турнир перенесли с января и провели втроём, после того как белорусский HK Gomel отстранили.',
            ],
            [
                'year' => 2024,
                'venue' => 'Кардифф',
                'country' => 'Великобритания',
                'winner' => 'Nomad Astana',
                'winner_country' => 'Казахстан',
                'logo' => 'logos/3.png',
                'final_date' => '2024-01-12',
                'description' => 'Nomad Astana выиграл Континентальный кубок сезона 2023/24, это первый титул клуба. Финальный турнир прошёл в Кардиффе (Великобритания) с 12 по 14 января 2024 года, и ни один из четырёх финалистов раньше не выигрывал кубок. Всего в сезоне участвовали 19 команд.',
            ],
            [
                'year' => 2025,
                'venue' => 'Кардифф',
                'country' => 'Великобритания',
                'winner' => 'Cardiff Devils',
                'winner_country' => 'Великобритания',
                'logo' => 'logos/4.png',
                'final_date' => '2025-01-16',
                'description' => 'Cardiff Devils в 2025 году выиграли Континентальный кубок на домашнем льду: они разгромили французский Brûleurs de Loups из Гренобля со счётом 6:1 в Vindico Arena при 3110 зрителях. Для клуба это первый титул, в двух предыдущих финалах Кардифф был третьим.',
            ],
            [
                'year' => 2026,
                'venue' => 'Ноттингем',
                'country' => 'Великобритания',
                'winner' => 'Nottingham Panthers',
                'winner_country' => 'Великобритания',
                'logo' => 'logos/5.png',
                'final_date' => '2026-01-14',
                'description' => 'Nottingham Panthers выиграли Континентальный кубок сезона 2025/26, это второй титул клуба после 2017 года. Финальный турнир прошёл с 14 по 17 января 2026 года, Nottingham был клубом-хозяином. Второе место занял Torpedo Ust-Kamenogorsk, третье Herning Blue Fox.',
            ],
        ];

        foreach ($items as $item) {
            // Копируем логотип из database/seeders/logos в storage/app/public/logos
            Storage::disk('public')->put(
                $item['logo'],
                file_get_contents(database_path('seeders/' . $item['logo']))
            );

            // Если запись с таким годом уже есть, обновляем её, а не дублируем
            CupWinner::withTrashed()->updateOrCreate(['year' => $item['year']], $item);
        }
    }
}