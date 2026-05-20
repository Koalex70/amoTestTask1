<?php

namespace App\Console\Commands;

use App\Models\Joke;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

#[Signature('jokes:fetch')]
#[Description('Fetch a random joke from the official joke API and store it in the database')]
class FetchJokeCommand extends Command
{
    public function handle(): int
    {
        $response = Http::timeout(10)->get('https://official-joke-api.appspot.com/random_joke');

        if (! $response->successful()) {
            $this->error('Failed to fetch joke from API: HTTP '.$response->status());

            return self::FAILURE;
        }

        $data = $response->json();

        $joke = Joke::updateOrCreate(
            ['external_id' => $data['id']],
            [
                'type' => $data['type'],
                'setup' => $data['setup'],
                'punchline' => $data['punchline'],
                'fetched_at' => now(),
            ],
        );

        $this->info("Joke saved (id: {$joke->id}, external_id: {$joke->external_id})");

        return self::SUCCESS;
    }
}
