<?php

namespace App\Console\Commands;

use App\Repositories\Contracts\PokemonCacheRepositoryInterface;
use Illuminate\Console\Command;

class ClearPokemonCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pokemon:cache:clear {name? : Specific Pokemon name to clear (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear Pokemon cache. Optionally clear cache for a specific Pokemon.';

    /**
     * Execute the console command.
     */
    public function handle(PokemonCacheRepositoryInterface $cacheRepository): int
    {
        $name = $this->argument('name');

        if ($name) {
            $this->info("Clearing cache for Pokemon: {$name}");
            $cacheRepository->forget($name);
            $this->info("Cache cleared for Pokemon: {$name}");
        } else {
            $this->info('Clearing all Pokemon cache...');
            $cacheRepository->clearAll();
            $this->info('All Pokemon cache cleared successfully.');
        }

        return Command::SUCCESS;
    }
}

