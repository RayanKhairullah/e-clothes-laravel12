<?php

namespace App\Livewire\Admin\Roles;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CreateRole extends Component
{
    use LivewireAlert;

    #[Validate('required|string|max:255')]
    public string $name = '';

    /** @var array<mixed> */
    #[Validate('array|min:1')]
    public array $selectedPermissions = [];

    public function mount(): void
    {
        $this->authorize('create roles');
    }

    public function createRole(): void
    {
        $this->authorize('create roles');

        $this->validate();

        $role = Role::create([
            'name' => $this->name,
        ]);

        $permissions = collect($this->selectedPermissions)->map(fn ($permission): int =>
            // convert string to int
        (int) $permission)->toArray();

        $role->syncPermissions($permissions);

        $this->flash('success', __('roles.role_created'));

        $this->redirect(route('admin.roles.index'), true);

    }

    #[Layout('components.layouts.admin')]
    public function render(): View
    {
        /** @var Collection<int, Permission> $permissions */
        $permissions = Permission::query()->orderBy('name')->get();

        /** @var Collection<string, Collection<int, Permission>> $groupedPermissions */
        $groupedPermissions = $permissions
            ->groupBy(function (Permission $permission): string {
                $name = trim($permission->name);
                $parts = preg_split('/\s+/', $name, 2);

                if (! is_array($parts) || count($parts) < 2) {
                    return 'general';
                }

                return $parts[1];
            })
            ->sortKeys();

        return view('livewire.admin.roles.create-role', [
            'permissions' => $permissions,
            'groupedPermissions' => $groupedPermissions,
        ]);
    }
}
