{{-- resources/views/admin/roles/form.blade.php --}}
<div class="card">
    <div class="card-body">
        <form action="{{ $mode == 'create' ? route('admin.roles.store') : route('admin.roles.update', $role ?? '') }}" 
              method="POST">
            @csrf
            @if($mode == 'edit') @method('PUT') @endif

            <div class="form-group">
                <label for="name"><strong>Role Name</strong></label>
                <input type="text" id="name" name="name" value="{{ old('name', $role?->name ?? '') }}" 
                       class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Permissions Section -->
            <div class="form-group">
                <label><strong>Permissions</strong></label>
                <div class="border p-3 rounded">
                    @forelse($permissions ?? [] as $permission)
                        <div class="form-check">
                            <input type="checkbox" id="permission_{{ $permission->id }}" 
                                   name="permissions[]" 
                                   value="{{ $permission->name }}"
                                   class="form-check-input"
                                   @if($mode == 'edit' && $role?->hasPermissionTo($permission->name)) checked @endif>
                            <label class="form-check-label" for="permission_{{ $permission->id }}">
                                {{ $permission->name }}
                            </label>
                        </div>
                    @empty
                        <p class="text-muted">Hakuna permissions zilizopo.</p>
                    @endforelse
                </div>
            </div>

            <button type="submit" class="btn btn-success">
                {{ $mode == 'create' ? 'Ongeza Role' : 'Sasisha Role' }}
            </button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Kancelisha</a>
        </form>
    </div>
</div>