@if ($registering)
    <label for="name">Name</label>
    <input id="name" name="name" value="{{ is_string(old('name')) ? old('name') : '' }}" autocomplete="name" required maxlength="255">
    @error('name')
        <span class="field-error">{{ $message }}</span>
    @enderror
@endif

<label for="email">Email</label>
<input type="email" id="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" autocomplete="username" required maxlength="255">
@error('email')
    <span class="field-error">{{ $message }}</span>
@enderror

<label for="password">Password</label>
<input type="password" id="password" name="password" autocomplete="{{ $registering ? 'new-password' : 'current-password' }}" required>
@error('password')
    <span class="field-error">{{ $message }}</span>
@enderror

@if ($registering)
    <label for="password_confirmation">Confirm Password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
@endif
