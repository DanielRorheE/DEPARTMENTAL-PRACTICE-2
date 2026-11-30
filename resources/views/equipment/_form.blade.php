@php
    $value = fn (string $field): string => (string) old($field, $equipment?->{$field} ?? '');
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="form-grid">
        <div class="field full">
            <label class="field-label" for="equipment_name">Equipment name <span class="required">*</span></label>
            <input
                class="input {{ $errors->has('equipment_name') ? 'is-invalid' : '' }}"
                id="equipment_name"
                name="equipment_name"
                type="text"
                value="{{ $value('equipment_name') }}"
                placeholder="e.g. Carbon Fiber Paddle"
                maxlength="255"
                required
            >
            <p class="field-hint">Use the product name, for example carbon fiber paddle or portable net.</p>
            @error('equipment_name')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label class="field-label" for="category">Category <span class="required">*</span></label>
            <select class="select {{ $errors->has('category') ? 'is-invalid' : '' }}" id="category" name="category" required>
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" {{ $value('category') === $category ? 'selected' : '' }}>
                        {{ ucfirst($category) }}
                    </option>
                @endforeach
            </select>
            @error('category')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label class="field-label" for="unit_price">Unit price <span class="required">*</span></label>
            <input
                class="input {{ $errors->has('unit_price') ? 'is-invalid' : '' }}"
                id="unit_price"
                name="unit_price"
                type="number"
                step="0.01"
                min="0"
                value="{{ $value('unit_price') }}"
                placeholder="0.00"
                required
            >
            <p class="field-hint">Numeric and nonnegative; up to two decimal places.</p>
            @error('unit_price')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field full">
            <label class="field-label" for="description">Description <span class="required">*</span></label>
            <textarea
                class="textarea {{ $errors->has('description') ? 'is-invalid' : '' }}"
                id="description"
                name="description"
                maxlength="2000"
                placeholder="Describe the equipment including relevant specifications (material, size, weight, etc.)."
                required
            >{{ $value('description') }}</textarea>
            @error('description')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field full">
            <label class="field-label" for="availability_status">Availability status <span class="required">*</span></label>
            <select class="select {{ $errors->has('availability_status') ? 'is-invalid' : '' }}" id="availability_status" name="availability_status" required>
                <option value="">Select availability</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" {{ $value('availability_status') === $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
            @error('availability_status')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <a class="btn btn-secondary" href="{{ $cancelRoute }}">Cancel</a>
    </div>
</form>
