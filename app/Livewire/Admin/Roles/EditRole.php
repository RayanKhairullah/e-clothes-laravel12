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

class EditRole extends Component
{
    use LivewireAlert;

    public Role $role;

    #[Validate('required|string|max:255')]
    public string $name = '';

    /** @var array<mixed> */
    #[Validate('array|min:1')]
    public array $selectedPermissions = [];

    public function mount(Role $role): void
    {
        $this->authorize('update roles');

        $this->role = $role;

        $this->name = $role->name;

        $this->selectedPermissions = $role->permissions->pluck('id')->toArray();

    }

    public function editRole(): void
    {
        $this->authorize('update roles');

        $this->validate();

        $this->role->update([
            'name' => $this->name,
        ]);

        // convert string to int
        $permissions = collect($this->selectedPermissions)->map(fn ($permission): int => (int) $permission)->toArray();

        $this->role->syncPermissions($permissions);

        $this->flash('success', __('roles.role_updated'));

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

        return view('livewire.admin.roles.edit-role', [
            'permissions' => $permissions,
            'groupedPermissions' => $groupedPermissions,
        ]);
    }
}
