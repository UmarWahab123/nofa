<?php

namespace App\Livewire;

use App\Models\Staff;
use App\Models\Role;
use App\Models\Area;
use App\Mail\StaffInvitationMail;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class StaffManager extends Component
{
    use WithPagination;

    // Modal and mode properties
    public $modal = false;
    public $mode = 'add';
    public $staffId = null;

    // Form properties
    public $name = '';
    public $email = '';
    public $roleId = '';
    public $areaId = '';

    // Filter and search properties
    public $search = '';
    public $filterByRole = '';
    public $filterByArea = '';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';

    // Data properties
    public $roles = [];
    public $areas = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'filterByRole' => ['except' => ''],
        'filterByArea' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255|min:2',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('staff', 'email')->ignore($this->staffId),
            ],
            'roleId' => 'required|exists:roles,id',
        ];

        // Only require area if the selected role is "Area Staff"
        if ($this->isAreaStaffRole()) {
            $rules['areaId'] = 'required|exists:areas,id';
        } else {
            $rules['areaId'] = 'nullable|exists:areas,id';
        }

        return $rules;
    }

    protected function messages()
    {
        return [
            'name.required' => trans('admin.staff_name_required'),
            'name.min' => trans('admin.staff_name_min_chars'),
            'email.required' => trans('admin.email_address_required'),
            'email.email' => trans('admin.enter_valid_email'),
            'email.unique' => trans('admin.email_already_registered'),
            'roleId.required' => trans('admin.please_select_role'),
            'roleId.exists' => trans('admin.selected_role_invalid'),
            'areaId.required' => trans('admin.please_select_area'),
            'areaId.exists' => trans('admin.selected_area_invalid'),
        ];
    }

    public function mount()
    {
        $this->loadSelectOptions();
    }

    public function render()
    {
        $query = Staff::with(['role', 'area']);

        // Apply search
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhereHas('role', function($roleQuery) {
                      $roleQuery->where('role', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('area', function($areaQuery) {
                      $areaQuery->where('official_name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        // Apply filters
        if ($this->filterByRole) {
            $query->where('role_id', $this->filterByRole);
        }

        if ($this->filterByArea) {
            $query->where('area_id', $this->filterByArea);
        }

        // Apply sorting - Fixed sorting logic
        $validSortColumns = ['name', 'email', 'created_at', 'role_id', 'area_id'];
        if (in_array($this->sortBy, $validSortColumns)) {
            $query->orderBy($this->sortBy, $this->sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $staff = $query->paginate(5);

        return view('livewire.staff-manager', compact('staff'))
            ->layout('components.layouts.admin');
    }

    public function openAddModal()
    {
        $this->resetForm();
        $this->mode = 'add';
        $this->modal = true;
        $this->dispatch('modalOpened');
    }

    public function openEditModal($staffId)
    {
        $this->resetForm();
        $this->mode = 'edit';
        $this->staffId = $staffId;
        
        $staff = Staff::findOrFail($staffId);
        
        $this->name = $staff->name;
        $this->email = $staff->email;
        $this->roleId = $staff->role_id;
        $this->areaId = $staff->area_id;
        
        $this->modal = true;
        $this->dispatch('modalOpened');
    }

    public function openViewModal($staffId)
    {
        $this->resetForm();
        $this->mode = 'view';
        $this->staffId = $staffId;
        
        $staff = Staff::with(['role', 'area'])->findOrFail($staffId);
        
        $this->name = $staff->name;
        $this->email = $staff->email;
        $this->roleId = $staff->role_id;
        $this->areaId = $staff->area_id;
        
        $this->modal = true;
        $this->dispatch('modalOpened');
    }

    public function closeModal()
    {
        $this->modal = false;
        $this->resetForm();
    }

    public function saveStaff()
    {
        $this->validate();

        $payload = [
            'name' => trim($this->name),
            'email' => strtolower(trim($this->email)),
            'role_id' => $this->roleId,
            'status' => 'pending',
        ];

        // Only set area_id if the role is Area Staff
        if ($this->isAreaStaffRole()) {
            $payload['area_id'] = $this->areaId;
        } else {
            $payload['area_id'] = null; // Explicitly set to null for non-area staff
        }

        try {
            if ($this->mode === 'add') {
                // Create new staff member
                $staff = Staff::create($payload);
                
                // Send invitation email
                Mail::to($staff->email)->send(new StaffInvitationMail($staff));
                
                // Update invitation sent timestamp
                $staff->update(['invitation_sent_at' => now()]);
                
                $this->dispatch('toast', [
                    'title' => trans('admin.success'),
                    'text'  => trans('admin.staff_created_invitation_sent', ['email' => $staff->email]),
                    'icon'  => 'success',
                    'timer' => 4000,
                ]);
                
            } else {
                Staff::findOrFail($this->staffId)->update($payload);
                
                $this->dispatch('toast', [
                    'title' => trans('admin.updated'),
                    'text'  => trans('admin.staff_updated_successfully'),
                    'icon'  => 'success',
                    'timer' => 3000,
                ]);
            }

            $this->closeModal();
            $this->resetPage();

        } catch (\Exception $e) {
            Log::error('Staff save error: ' . $e->getMessage());
            
            $this->dispatch('toast', [
                'title' => trans('admin.error'),
                'text'  => trans('admin.error_saving_staff'),
                'icon'  => 'error',
                'timer' => 4000,
            ]);
        }
    }

    public function confirmDelete($staffId)
    {
        $staff = Staff::find($staffId);
        if (!$staff) {
            $this->dispatch('toast', [
                'title' => trans('admin.error'),
                'text'  => trans('admin.staff_member_not_found'),
                'icon'  => 'error',
                'timer' => 3000,
            ]);
            return;
        }

        $this->dispatch('confirm-delete', [
            'staffId' => $staffId,
            'staffName' => $staff->name,
            'staffEmail' => $staff->email
        ]);
    }

    public function deleteStaff($staffId)
    {
        try {
            $staff = Staff::findOrFail($staffId);
            $staffName = $staff->name;
            
            $staff->delete();
            
            $this->dispatch('toast', [
                'title' => trans('admin.deleted'),
                'text'  => trans('admin.staff_deleted_successfully', ['name' => $staffName]),
                'icon'  => 'success',
                'timer' => 3000,
            ]);
            
            $this->resetPage();
        } catch (\Exception $e) {
            $this->dispatch('toast', [
                'title' => trans('admin.error'),
                'text'  => trans('admin.error_deleting_staff'),
                'icon'  => 'error',
                'timer' => 4000,
            ]);
        }
    }

    public function resendInvitation($staffId)
    {
        try {
            $staff = Staff::findOrFail($staffId);
            
            // Only allow resending if invitation hasn't been accepted
            if ($staff->invitation_accepted_at) {
                $this->dispatch('toast', [
                    'title' => trans('admin.cannot_resend'),
                    'text'  => trans('admin.staff_already_accepted_invitation'),
                    'icon'  => 'warning',
                    'timer' => 3000,
                ]);
                return;
            }
            
            // Send invitation email
            Mail::to($staff->email)->send(new StaffInvitationMail($staff));
            
            // Update invitation sent timestamp
            $staff->update(['invitation_sent_at' => now()]);
            
            $this->dispatch('toast', [
                'title' => trans('admin.invitation_sent'),
                'text'  => trans('admin.invitation_resent_to', ['email' => $staff->email]),
                'icon'  => 'success',
                'timer' => 4000,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Resend invitation error: ' . $e->getMessage());
            
            $this->dispatch('toast', [
                'title' => trans('admin.error'),
                'text'  => trans('admin.error_resending_invitation'),
                'icon'  => 'error',
                'timer' => 4000,
            ]);
        }
    }

    // Fixed sorting method
    public function sortBy($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset(['search', 'filterByRole', 'filterByArea']);
        $this->resetPage();
        
        $this->dispatch('toast', [
            'title' => trans('admin.filters_cleared'),
            'text'  => trans('admin.all_filters_reset'),
            'icon'  => 'info',
            'timer' => 2000,
        ]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

   public function updatingFilterByRole()
    {
        // Clear area filter when switching to non-area staff roles
        if (!$this->isAreaStaffFilterRole() && $this->filterByRole) {
            $this->filterByArea = '';
        }
        $this->resetPage();
    }

    public function updatingFilterByArea()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->staffId = null;
        $this->name = '';
        $this->email = '';
        $this->roleId = '';
        $this->areaId = '';
        $this->resetErrorBag();
    }

    private function loadSelectOptions()
    {
        // Load roles with active status, using 'role' field and id
        $this->roles = Role::select('id', 'role')
            ->where('status', 'active')
            ->whereIn('role', ['Area Staff', 'Media Marketing'])
            ->orderBy('role')
            ->get()
            ->map(function ($role) {
                return (object) [
                    'id' => $role->id,
                    'name' => $role->role
                ];
            });

        // Load areas using 'official_name' field
        $this->areas = Area::select('id', 'official_name')
            ->orderBy('official_name')
            ->get()
            ->map(function ($area) {
                return (object) [
                    'id' => $area->id,
                    'name' => $area->official_name
                ];
            });
    }

    public function refreshData()
    {
        $this->loadSelectOptions();
        $this->render();
    }

    // Helper method to get staff status display
    public function getStatusDisplay($member)
    {
        if ($member->invitation_accepted_at) {
            return ['status' => trans('admin.status_active'), 'class' => 'bg-green-100 text-green-800 border-green-200'];
        } elseif ($member->status === 'pending' && $member->invitation_sent_at) {
            return ['status' => trans('admin.status_pending'), 'class' => 'bg-yellow-100 text-yellow-800 border-yellow-200'];
        } elseif ($member->status === 'pending') {
            return ['status' => trans('admin.status_pending'), 'class' => 'bg-orange-100 text-orange-800 border-orange-200'];
        } else {
            return ['status' => trans('admin.status_draft'), 'class' => 'bg-gray-100 text-gray-800 border-gray-200'];
        }
    }
    // Add this method to your StaffManager.php class
    public function isAreaStaffRole()
    {
        if (!$this->roleId) return false;
        
        $role = Role::find($this->roleId);
        return $role && $role->role === 'Area Staff';
    }
    public function updatedRoleId()
    {
        if (!$this->isAreaStaffRole()) {
            $this->areaId = '';
        }
    }
    // Add this method to check if the selected filter role is Area Staff
    public function isAreaStaffFilterRole()
    {
        if (!$this->filterByRole) return true; // Show area filter when no role is selected
        
        $role = Role::find($this->filterByRole);
        return $role && $role->role === 'Area Staff';
    }
    // Clear area filter when switching away from Area Staff
    public function updatedFilterByRole()
    {
        if (!$this->isAreaStaffFilterRole() && $this->filterByRole) {
            $this->filterByArea = ''; // Clear area filter for non-area staff roles
        }
        $this->resetPage();
    }
}