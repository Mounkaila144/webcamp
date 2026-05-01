<?php

namespace App\Jobs;

use App\Models\Candidate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class ResizeProfilePhoto implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [30, 120];
    }

    public function __construct(public Candidate $candidate)
    {
    }

    public function handle(ImageManager $manager): void
    {
        $candidate = $this->candidate->fresh();

        if ($candidate === null) {
            return;
        }

        $sourcePath = $candidate->photo_path;
        $sourceDisk = $this->detectSourceDisk($sourcePath);

        if (! Storage::disk($sourceDisk)->exists($sourcePath)) {
            Log::warning('ResizeProfilePhoto: source missing', [
                'candidate_id' => $candidate->id,
                'path'         => $sourcePath,
            ]);
            return;
        }

        $bytes = Storage::disk($sourceDisk)->get($sourcePath);

        $resized = $manager->decodeBinary($bytes)->cover(400, 400);
        $encoded = $resized->encode(new WebpEncoder(quality: 85));

        $targetPath = sprintf('profiles/%d.webp', $candidate->id);
        Storage::disk('public')->put($targetPath, (string) $encoded);

        $oldPath = $candidate->photo_path;
        $candidate->forceFill(['photo_path' => $targetPath])->save();

        if ($sourceDisk === 'public' && $oldPath !== $targetPath) {
            Storage::disk('public')->delete($oldPath);
        } elseif ($sourceDisk !== 'public') {
            Storage::disk($sourceDisk)->delete($sourcePath);
        }
    }

    private function detectSourceDisk(string $path): string
    {
        if (Storage::disk('public')->exists($path)) {
            return 'public';
        }

        return 'local';
    }
}
