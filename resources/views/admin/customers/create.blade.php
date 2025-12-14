<x-app-layout>
    <x-slot name="header">
        Add New Customer
    </x-slot>

    <div class="max-w-lg">
        <div class="card p-6 animate-fade-in">
            <form action="{{ route('admin.customers.store') }}" method="POST" class="space-y-5">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" 
                           id="name"
                           name="name" 
                           value="{{ old('name') }}"
                           class="input-modern" 
                           placeholder="Enter customer name"
                           required>
                    @error('name')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" 
                           id="email"
                           name="email" 
                           value="{{ old('email') }}"
                           class="input-modern" 
                           placeholder="Enter email address"
                           required>
                    @error('email')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" 
                           id="password"
                           name="password"
                           class="input-modern" 
                           placeholder="Enter password"
                           required>
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn-primary">
                        Create Customer
                    </button>
                    <a href="{{ route('admin.customers.index') }}" class="btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>