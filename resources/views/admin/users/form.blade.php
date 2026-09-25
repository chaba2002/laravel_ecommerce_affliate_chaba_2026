{{-- resources/views/admin/users/form.blade.php --}}
<div class="card">
    <div class="card-body">
        <form action="{{ $mode == 'create' ? route('admin.users.store') : route('admin.users.update', $user) }}" 
              method="POST">

    @csrf

    @if($mode == 'edit')
        @method('PUT')
    @endif

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Jina Kamili <span class="text-danger">*</span></label>
                        <input type="text" name="name" 
                               value="{{ old('name', $user->name ?? '') }}" 
                               class="form-control" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" 
                               value="{{ old('email', $user->email ?? '') }}" 
                               class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Simu <span class="text-danger">*</span></label>
                        <input type="text" name="phone" 
                               value="{{ old('phone', $user->phone ?? '') }}" 
                               class="form-control" required>
                    </div>
                </div>

              <div class="col-md-6">
                <div class="form-group">
                    <label>
                        Nenosiri 
                        @if($mode == 'create')
                            <span class="text-danger">*</span>
                        @else
                            <small class="text-muted">(Acha wazi kama hutaki kubadilisha)</small>
                        @endif
                    </label>
                    <input type="password" name="password" class="form-control" {{ $mode == 'create' ? 'required' : '' }}>
                </div>
            </div>

            <!-- Roles -->
            <div class="form-group">
                <label>Roles <span class="text-danger">*</span></label>
                <select name="roles[]" class="form-control select2" multiple>
                    @foreach($roles ?? [] as $role)
                        <option value="{{ $role->name }}" 
                            {{ in_array($role->name, old('roles', $user?->roles?->pluck('name')->toArray() ?? [])) ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="active" {{ old('status', $user?->status ?? 'active') == 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="suspended" {{ old('status', $user?->status ?? '') == 'suspended' ? 'selected' : '' }}>
                        Suspended
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> 
                {{ $mode == 'create' ? 'Ongeza User' : 'Sasisha User' }}
            </button>
        </form>
    </div>
</div>