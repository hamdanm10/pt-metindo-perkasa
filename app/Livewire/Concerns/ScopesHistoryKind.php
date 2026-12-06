<?php

declare(strict_types=1);

namespace App\Livewire\Concerns;

use App\Enums\Role;
use Livewire\Attributes\Locked;

/**
 * The staff area has one set of history pages per kind of account (customers, distributors), taken from the route.
 * In the customer and distributor areas there is no kind: an account only ever sees its own records.
 */
trait ScopesHistoryKind
{
    use ResolvesActor;

    #[Locked]
    public string $kind = '';

    protected function setKind(string $kind): void
    {
        if (! $this->actor()->role->usesStaffArea()) {
            $this->kind = '';

            return;
        }

        $role = Role::tryFrom($kind);

        abort_unless($role !== null && in_array($role, Role::portalArea(), true), 404);

        $this->kind = $kind;
    }

    protected function ownerRole(): ?Role
    {
        return $this->kind === '' ? null : Role::from($this->kind);
    }

    /**
     * Route name prefix of the history pages this component belongs to.
     */
    protected function routePrefix(): string
    {
        return $this->kind === '' ? $this->actor()->role->area().'.histories' : "app.{$this->kind}-histories";
    }
}
