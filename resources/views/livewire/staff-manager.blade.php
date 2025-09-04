<div class="p-6 bg-gray-50 min-h-screen" x-data="{ modal: @entangle('modal') }">
 <style>
.swal2-confirm {
    background-color: #dc2626 !important;
    border-color: #dc2626 !important;
}

.swal2-cancel {
    background-color: #6b7280 !important;
    border-color: #6b7280 !important;
}
</style>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="bg-white rounded-xl px-6 py-4 shadow-sm border border-gray-200">
                <h1 class="text-3xl font-bold text-gray-900">
                    {{ trans('admin.staff_management') }}
                </h1>
                <p class="text-gray-600 mt-1">{{ trans('admin.manage_team_members') }}</p>
            </div>
            <button wire:click="openAddModal" 
                    class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                {{ trans('admin.add_staff_member') }}
            </button>
        </div>
    </div>

   <!-- Filters and Search -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <!-- Search -->
            <div class="relative">
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ trans('admin.search') }}</label>
                <div class="relative">
                    <input wire:model.live.debounce.300ms="search" 
                        type="text" 
                        placeholder="{{ trans('admin.search_staff_placeholder') }}" 
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Role Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ trans('admin.filter_by_role') }}</label>
                <select wire:model.live="filterByRole" 
                        class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    <option value="">{{ trans('admin.all_roles') }}</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Area Filter - Conditional Display -->
            <div wire:key="area-filter">
                @if($this->isAreaStaffFilterRole())
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ trans('admin.filter_by_area') }}</label>
                        <select wire:model.live="filterByArea" 
                                class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <option value="">{{ trans('admin.all_areas') }}</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}">{{ $area->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <!-- Empty div to maintain grid layout -->
                    <div></div>
                @endif
            </div>

            <!-- Clear Filters -->
            <div>
                <button wire:click="clearFilters" 
                        class="w-full px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors border border-gray-300 hover:border-gray-400">
                    {{ trans('admin.clear_filters') }}
                </button>
            </div>
        </div>
    </div>
    <!-- Staff Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th wire:click="sortBy('name')" 
                            class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none transition-colors">
                            <div class="flex items-center space-x-1">
                                <span>{{ trans('admin.name') }}</span>
                                @if($sortBy === 'name')
                                    <svg class="w-4 h-4 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }} transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ trans('admin.email') }}</th>
                        <th wire:click="sortBy('role_id')" 
                            class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none transition-colors">
                            <div class="flex items-center space-x-1">
                                <span>{{ trans('admin.role') }}</span>
                                @if($sortBy === 'role_id')
                                    <svg class="w-4 h-4 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }} transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </div>
                        </th>
                        <th wire:click="sortBy('area_id')" 
                            class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none transition-colors">
                            <div class="flex items-center space-x-1">
                                <span>{{ trans('admin.area') }}</span>
                                @if($sortBy === 'area_id')
                                    <svg class="w-4 h-4 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }} transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </div>
                        </th>
                        
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th wire:click="sortBy('created_at')" 
                            class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none transition-colors">
                            <div class="flex items-center space-x-1">
                                <span>{{ trans('admin.created') }}</span>
                                @if($sortBy === 'created_at')
                                    <svg class="w-4 h-4 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }} transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </div>
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ trans('admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($staff as $member)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                                            <span class="text-sm font-medium text-sky-500">
                                                {{ strtoupper(substr($member->name, 0, 2)) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $member->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $member->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $member->role->role ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($member->area)
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ $member->area->official_name }}
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">
                                        N/A
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($member->invitation_accepted_at)
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Active
                                    </span>
                                @elseif($member->invitation_sent_at)
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Pending
                                        </span>
                                        <button wire:click="resendInvitation({{ $member->id }})" 
                                                class="text-xs text-blue-600 hover:text-blue-800 font-medium hover:underline"
                                                title="Resend invitation">
                                            Resend
                                        </button>
                                    </div>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $member->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end space-x-2">
                                    <button wire:click="openViewModal({{ $member->id }})" 
                                            class="text-indigo-600 hover:text-indigo-900 transition-colors"
                                            title="{{ trans('admin.view_details') }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                    <button wire:click="openEditModal({{ $member->id }})" 
                                            class="text-yellow-600 hover:text-yellow-900 transition-colors"
                                            title="{{ trans('admin.edit') }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                   <button wire:click="confirmDelete({{ $member->id }})" 
                                            class="text-red-600 hover:text-red-900 transition-colors"
                                            title="{{ trans('admin.delete') }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0L9 18v-5a3 3 0 016 0v5l2 2"/>
                                    </svg>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ trans('admin.no_staff_members_found') }}</h3>
                                    <p class="text-gray-500 mb-4">
                                        @if($search || $filterByRole || $filterByArea)
                                            {{ trans('admin.no_staff_match_filters') }}
                                        @else
                                            {{ trans('admin.get_started_adding_staff') }}
                                        @endif
                                    </p>
                                    @if(!$search && !$filterByRole && !$filterByArea)
                                        <button wire:click="openAddModal" 
                                                class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                            {{ trans('admin.add_first_staff_member') }}
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($staff->hasPages())
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $staff->links() }}
            </div>
        @endif
    </div>

    <!-- Modal - Clean Design -->
    <div x-show="modal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" 
         role="dialog" 
         aria-modal="true">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center">
            
            <!-- Modal panel -->
            <div x-show="modal" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 @click.away="$wire.closeModal()"
                 class="inline-block w-full max-w-lg my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-lg border border-gray-200">
                
                <!-- Modal Header -->
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900" id="modal-title">
                            @if($mode === 'add')
                                {{ trans('admin.add_new_staff_member') }}
                            @elseif($mode === 'edit')
                                {{ trans('admin.edit_staff_member') }}
                            @else
                                {{ trans('admin.staff_member_details') }}
                            @endif
                        </h3>
                        <button @click="$wire.closeModal()" 
                                class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="bg-white px-6 py-6">
                    @if($mode === 'view')
                        <!-- View Mode -->
                      <div class="space-y-4">
                        <div class="flex justify-center mb-6">
                            <div class="h-20 w-20 rounded-full bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center">
                                <span class="text-2xl font-bold text-white">
                                    {{ $name ? strtoupper(substr($name, 0, 2)) : 'N/A' }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ trans('admin.name') }}</label>
                                <p class="text-sm text-gray-900 bg-gray-50 p-2 rounded">{{ $name ?: 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ trans('admin.email') }}</label>
                                <p class="text-sm text-gray-900 bg-gray-50 p-2 rounded">{{ $email ?: 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ trans('admin.role') }}</label>
                                <p class="text-sm text-gray-900 bg-gray-50 p-2 rounded">
                                    {{ $roles->firstWhere('id', $roleId)->name ?? 'N/A' }}
                                </p>
                            </div>
                            @if($this->isAreaStaffRole())
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ trans('admin.area') }}</label>
                                <p class="text-sm text-gray-900 bg-gray-50 p-2 rounded">
                                    {{ $areas->firstWhere('id', $areaId)->name ?? 'N/A' }}
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @else
                        <!-- Add/Edit Form -->
                        <form wire:submit.prevent="saveStaff" class="space-y-6">
                            <!-- Name Field -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ trans('admin.full_name') }} <span class="text-red-500">*</span>
                                </label>
                                <input wire:model.blur="name" 
                                       type="text" 
                                       id="name" 
                                       placeholder="{{ trans('admin.full_name') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('name') border-red-300 @enderror">
                                @error('name') 
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                                @enderror
                            </div>

                            <!-- Email Field -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ trans('admin.email_address') }} <span class="text-red-500">*</span>
                                </label>
                                <input wire:model.blur="email" 
                                       type="email" 
                                       id="email" 
                                       placeholder="{{ trans('admin.email_address') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('email') border-red-300 @enderror">
                                @error('email') 
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                                @enderror
                            </div>

                            <!-- Role Field -->
                           <div>
                                <label for="roleId" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ trans('admin.role') }} <span class="text-red-500">*</span>
                                </label>
                                <select wire:model.live="roleId" 
                                        id="roleId"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('roleId') border-red-300 @enderror">
                                    <option value="">{{ trans('admin.select_role') }}</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                @error('roleId') 
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                                @enderror
                            </div>

                            <!-- Area Field -->
                           <div wire:key="area-field">
                            @if($this->isAreaStaffRole())
                                <div>
                                    <label for="areaId" class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ trans('admin.area') }} <span class="text-red-500">*</span>
                                    </label>
                                    <select wire:model.blur="areaId" 
                                            id="areaId"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('areaId') border-red-300 @enderror">
                                        <option value="">{{ trans('admin.select_area') }}</option>
                                        @foreach($areas as $area)
                                            <option value="{{ $area->id }}">{{ $area->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('areaId') 
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                                    @enderror
                                </div>
                            @endif
                         </div>
                        </form>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="bg-gray-50 px-6 py-3 flex justify-end space-x-3 border-t border-gray-200">
                    <button @click="$wire.closeModal()" 
                            type="button"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                        {{ trans('admin.cancel') }}
                    </button>
                    
                    @if($mode !== 'view')
                        <button wire:click="saveStaff" 
                                type="button"
                                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 transition-colors flex items-center">
                            <span wire:loading.remove wire:target="saveStaff">
                                {{ $mode === 'add' ? trans('admin.add_staff_member') : trans('admin.update_staff_member') }}
                            </span>
                            <span wire:loading wire:target="saveStaff" class="flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                {{ trans('admin.processing') }}
                            </span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div wire:loading wire:target="deleteStaff" class="fixed inset-0 z-50 bg-gray-500 bg-opacity-75 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
            <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-gray-900 font-medium">{{ trans('admin.deleting_staff_member') }}</span>
        </div>
    </div>
</div>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@script
<script>
    // Your existing script stays exactly the same
    // Toast notification function
    function showToast(values) {
        const { title = '', text = '', icon = 'success', timer = 3000 } = values?.[0] || {};
        
        Swal.fire({
            title,
            text,
            icon,
            toast: true,
            position: 'bottom-end',
            showConfirmButton: false,
            timer,
            timerProgressBar: true,
        });
    }

    // Initialize event listeners
    function initializeListeners() {
        // Toast events
        Livewire.on('toast', showToast);

        // Delete confirmation
        Livewire.on('confirm-delete', (data) => {
            const { staffId, staffName } = data[0];
            
            Swal.fire({
                title: 'Are you sure?',
                text: `This will permanently delete ${staffName}. This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Delete!',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.deleteStaff(staffId);
                }
            });
        });

        // Modal auto-focus
        Livewire.on('modalOpened', () => {
            setTimeout(() => {
                document.querySelector('input:first-of-type')?.focus();
            }, 100);
        });

        // Escape key handler
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                @this.closeModal();
            }
        });
    }

    // Initialize when Livewire is ready
    if (typeof Livewire !== 'undefined') {
        initializeListeners();
    } else {
        document.addEventListener('livewire:init', initializeListeners);
    }
</script>
@endscript