<?php

declare(strict_types=1);

namespace Akira\Hetzner\Data;

use Akira\Hetzner\Enums\ActionStatus;
use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

final readonly class Action
{
    /**
     * @param  Collection<int, ActionSubject>  $resources
     */
    public function __construct(
        public int $id,
        public string $command,
        public ActionStatus $status,
        public int $progress,
        public CarbonImmutable $started,
        public ?CarbonImmutable $finished,
        public Collection $resources,
        public ?ActionError $error,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $action = new Fluent($data);

        return new self(
            $action->integer('id'),
            $action->string('command')->toString(),
            $action->enum('status', ActionStatus::class) ?? ActionStatus::Running,
            $action->integer('progress'),
            CarbonImmutable::parse($action->string('started')->toString()),
            $action->filled('finished') ? CarbonImmutable::parse($action->string('finished')->toString()) : null,
            $action->collect('resources')
                ->map(fn (mixed $subject): ActionSubject => ActionSubject::fromArray(Arr::wrap($subject)))
                ->values(),
            $action->filled('error') ? ActionError::fromArray($action->array('error')) : null,
        );
    }
}
