<?php

namespace Database\Factories;

use App\Models\Candidate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Candidate>
 */
class CandidateFactory extends Factory
{
    protected $model = Candidate::class;

    public function definition(): array
    {
        $first = fake()->firstName();
        $last  = fake()->lastName();

        return [
            'slug'                 => Str::slug($first . '-' . $last) . '-' . fake()->unique()->numberBetween(1, 9999),
            'first_name'           => $first,
            'last_name'            => $last,
            'email'                => fake()->unique()->safeEmail(),
            'phone'                => '+22790' . fake()->unique()->numerify('######'),
            'university'           => fake()->randomElement(['Université Abdou Moumouni', 'UDDM Maradi', 'Université de Tahoua', 'ESCAE', 'ESGC']),
            'study_level'          => fake()->randomElement(['L1', 'L2', 'L3', 'M1', 'M2', 'autre']),
            'photo_path'           => 'profiles/placeholder.webp',
            'status'               => Candidate::STATUS_PENDING,
            'votes_count'          => 0,
            'consent_terms'        => true,
            'consent_image_rights' => true,
        ];
    }

    public function validated(): self
    {
        return $this->state(['status' => Candidate::STATUS_VALIDATED]);
    }

    public function rejected(string $reason = 'photo manquante'): self
    {
        return $this->state([
            'status'          => Candidate::STATUS_REJECTED,
            'rejected_reason' => $reason,
        ]);
    }
}
