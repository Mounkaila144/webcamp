<?php

namespace Tests\Feature\Ranking;

use App\Models\Candidate;
use App\Services\Ranking\RankingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class RankingTest extends TestCase
{
    use RefreshDatabase;

    public function test_ranking_page_lists_top_validated_candidates(): void
    {
        Candidate::factory()->validated()->create(['first_name' => 'Top',     'last_name' => 'One',  'votes_count' => 100]);
        Candidate::factory()->validated()->create(['first_name' => 'Top',     'last_name' => 'Two',  'votes_count' => 50]);
        Candidate::factory()->create(['first_name' => 'Pending',              'last_name' => 'User', 'votes_count' => 200, 'status' => Candidate::STATUS_PENDING]);

        $this->get(route('ranking'))
            ->assertOk()
            ->assertSee('Top One')
            ->assertSee('Top Two')
            ->assertDontSee('Pending User');
    }

    public function test_ranking_is_cached(): void
    {
        Cache::flush();
        $candidate = Candidate::factory()->validated()->create(['votes_count' => 10]);

        app(RankingService::class)->topValidated();

        $this->assertNotNull(Cache::get(RankingService::CACHE_KEY));
    }

    public function test_position_for_candidate(): void
    {
        $first  = Candidate::factory()->validated()->create(['votes_count' => 100]);
        $second = Candidate::factory()->validated()->create(['votes_count' => 50]);

        $service = app(RankingService::class);
        $this->assertSame(1, $service->positionFor($first));
        $this->assertSame(2, $service->positionFor($second));
    }

    public function test_highlight_query_param_marks_candidate(): void
    {
        $top  = Candidate::factory()->validated()->create(['first_name' => 'Top',  'last_name' => 'One', 'votes_count' => 100]);
        $me   = Candidate::factory()->validated()->create(['first_name' => 'Me',   'last_name' => 'Self', 'votes_count' => 5]);

        $this->get(route('ranking', ['me' => $me->slug]))
            ->assertOk()
            ->assertSee('Me Self');
    }

    public function test_vote_count_endpoint_returns_json(): void
    {
        $candidate = Candidate::factory()->validated()->create(['votes_count' => 42]);

        $this->getJson(route('candidate.counter', $candidate->slug))
            ->assertOk()
            ->assertJson(['count' => 42, 'slug' => $candidate->slug]);
    }
}
