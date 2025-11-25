<?php

namespace App\Console\Commands;

use App\Services\Strategies\DataRetrievalStrategy;
use Illuminate\Console\Command;

class WarmPokemonCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pokemon:cache:warm {--pokemon=* : Specific Pokemon names to warm}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Warm Pokemon cache by pre-fetching popular Pokemon.';

    /**
     * Popular Pokemon names to warm cache for.
     *
     * @var array<int, string>
     */
    private array $popularPokemon = [
        'pikachu',
        'charizard',
        'blastoise',
        'venusaur',
        'mewtwo',
        'mew',
        'dragonite',
        'snorlax',
        'gengar',
        'gyarados',
    ];

    public function handle(DataRetrievalStrategy $dataRetrievalStrategy): int
    {
        $pokemonNames = $this->option('pokemon');

        if (empty($pokemonNames)) {
            $pokemonNames = $this->popularPokemon;
            $this->info('Warming cache for popular Pokemon...');
        } else {
            $this->info('Warming cache for specified Pokemon...');
        }

        $bar = $this->output->createProgressBar(count($pokemonNames));
        $bar->start();

        $successCount = 0;
        $failedCount = 0;

        foreach ($pokemonNames as $name) {
            try {
                $dataRetrievalStrategy->retrieve($name);
                $successCount++;
            } catch (\Exception $e) {
                $failedCount++;
                $this->newLine();
                $this->warn("Failed to warm cache for {$name}: {$e->getMessage()}");
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Cache warming completed. Success: {$successCount}, Failed: {$failedCount}");

        return Command::SUCCESS;
    }
}

