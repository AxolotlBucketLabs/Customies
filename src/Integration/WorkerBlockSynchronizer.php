<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Integration;

use pocketmine\scheduler\AsyncPool;

use function array_slice;
use function count;

final class WorkerBlockSynchronizer
{
    /** @var list<WorkerBlockDefinition> */
    private array $definitions = [];

    /** @var array<int, int> worker ID => number of definitions registered on that worker */
    private array $workerVersions = [];

    public function __construct(private AsyncPool $pool)
    {
        $this->pool->addWorkerStartHook(function (int $workerId): void {
            $this->workerVersions[$workerId] = count($this->definitions);
            if ($this->definitions !== []) {
                $this->pool->submitTaskToWorker(new RegisterCustomBlocksTask($this->definitions), $workerId);
            }
        });
    }

    public function register(WorkerBlockDefinition $definition): void
    {
        $this->definitions[] = $definition;
        $newVersion = count($this->definitions);
        foreach ($this->pool->getRunningWorkers() as $workerId) {
            $registeredVersion = $this->workerVersions[$workerId] ?? 0;
            if ($registeredVersion >= $newVersion) {
                continue;
            }
            $this->pool->submitTaskToWorker(
                new RegisterCustomBlocksTask(array_slice($this->definitions, $registeredVersion)),
                $workerId,
            );
            $this->workerVersions[$workerId] = $newVersion;
        }
    }
}
