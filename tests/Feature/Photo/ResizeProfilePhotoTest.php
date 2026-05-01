<?php

namespace Tests\Feature\Photo;

use App\Jobs\ResizeProfilePhoto;
use App\Models\Candidate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResizeProfilePhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_resizes_to_400x400_webp_and_updates_path(): void
    {
        Storage::fake('public');

        $upload = UploadedFile::fake()->image('photo.jpg', 1200, 900)->size(300);
        $rawPath = $upload->store('profiles', 'public');

        $candidate = Candidate::factory()->create(['photo_path' => $rawPath]);

        ResizeProfilePhoto::dispatchSync($candidate);

        $candidate->refresh();
        $this->assertSame(sprintf('profiles/%d.webp', $candidate->id), $candidate->photo_path);
        Storage::disk('public')->assertExists($candidate->photo_path);

        $bytes = Storage::disk('public')->get($candidate->photo_path);
        $info = getimagesizefromstring($bytes);
        $this->assertNotFalse($info, 'Resized file should be a readable image');
        $this->assertSame(400, $info[0]);
        $this->assertSame(400, $info[1]);
        $this->assertSame('image/webp', $info['mime']);
    }

    public function test_deletes_raw_after_success_when_source_differs(): void
    {
        Storage::fake('public');

        $upload = UploadedFile::fake()->image('source.jpg', 800, 800)->size(200);
        $rawPath = $upload->store('profiles', 'public');

        $candidate = Candidate::factory()->create(['photo_path' => $rawPath]);

        ResizeProfilePhoto::dispatchSync($candidate);

        Storage::disk('public')->assertMissing($rawPath);
    }

    public function test_handles_missing_source_gracefully(): void
    {
        Storage::fake('public');

        $candidate = Candidate::factory()->create(['photo_path' => 'profiles/nonexistent.jpg']);

        ResizeProfilePhoto::dispatchSync($candidate);

        $this->assertSame('profiles/nonexistent.jpg', $candidate->fresh()->photo_path);
    }
}
