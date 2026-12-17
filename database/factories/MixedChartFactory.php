<?php

declare(strict_types=1);

namespace Modules\Chart\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Chart\Models\MixedChart;

/**
 * @extends Factory<MixedChart>
 */
class MixedChartFactory extends Factory
{
    /**
     * @var class-string<MixedChart>
     */
    protected $model = MixedChart::class;

    /** @var list<string> nomi chiusi di test, mai una persona generata (#172) */
    private const array NAMES = ['Grafico Test Uno', 'Grafico Test Due'];

    /**
     * @return array{id: int, name: string}
     */
    public function definition(): array
    {
        return [
            'id' => $this->faker->randomNumber(5),
            'name' => self::NAMES[array_rand(self::NAMES)],
        ];
    }
}
