<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Create Account</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/auth/register.css') }}"> 
</head>
<body>
  <main class="page-wrap">
    <section class="register-card" aria-labelledby="register-title">
      <img src="{{ asset('images/crochetbyrealogo.png') }}" alt="Logo" class="logo" aria-hidden="true">
      <div class="card-head">
        <h2 id="register-title">Create Account</h2>
        <p class="muted">A few quick details to get started</p>
      </div>

      <form id="registerForm" method="POST" action="{{ url('/register') }}" novalidate>
        @csrf

        <div class="grid name-row" style="margin-bottom:12px;">
          <div class="form-group">
            <label class="label">First name</label>
            <input
              type="text"
              name="first_name"
              class="input"
              placeholder="First name"
              value="{{ old('first_name') }}"
              required
              pattern="[A-Za-z\s]+"
              oninput="this.value = this.value.replace(/[^A-Za-z\s]/g,'');"
            >
            @error('first_name') <div class="error">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="label">Middle name <span class="muted">(optional)</span></label>
            <input
              type="text"
              name="middle_name"
              class="input"
              placeholder="Middle name"
              value="{{ old('middle_name') }}"
              pattern="[A-Za-z\s]+"
              oninput="this.value = this.value.replace(/[^A-Za-z\s]/g,'');"
            >
            @error('middle_name') <div class="error">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="label">Last name</label>
            <input
              type="text"
              name="last_name"
              class="input"
              placeholder="Last name"
              value="{{ old('last_name') }}"
              required
              pattern="[A-Za-z\s]+"
              oninput="this.value = this.value.replace(/[^A-Za-z\s]/g,'');"
            >
            @error('last_name') <div class="error">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="form-group" style="margin-bottom:12px;">
          <label class="label">Email address</label>
          <input type="email" name="email" class="input" placeholder="you@email.com" value="{{ old('email') }}" required>
          @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="grid pw-row" style="margin-bottom:12px;">
          <div class="form-group">
            <label class="label">Password</label>
            <div class="input-with-action">
              <input type="password" name="password" class="input" id="password" placeholder="Password" required aria-describedby="pw-help">
              <button type="button" class="icon-btn" id="togglePassword" aria-label="Toggle password visibility">Show</button>
            </div>
            <div id="pw-help" class="muted small">Minimum 8 characters</div>
            @error('password') <div class="error">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="label">Confirm password</label>
            <input
              type="password"
              name="password_confirmation"
              class="input"
              id="confirm_password"
              placeholder="Confirm Password"
              required
            >
          </div>
        </div>

        <hr class="divider">

        <div class="form-group" style="margin-bottom:10px;">
          <label class="label">Province</label>
          <select id="province_select" class="input select" aria-label="Select Province">
            <option value="">Select Province</option>
            @foreach(\App\Models\Province::orderBy('name')->get() as $province)
              <option value="{{ $province->id }}" {{ old('province_id') == $province->id ? 'selected' : '' }}>
                {{ $province->name }}
              </option>
            @endforeach
          </select>
          @error('province_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group" style="margin-bottom:10px%;">
          <label class="label">City / Municipality</label>
          <select id="city_select" class="input select" aria-label="Select City or Municipality">
            <option value="">Select City / Municipality</option>
          </select>
          @error('city_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group" style="margin-bottom:10px;">
          <label class="label">Barangay</label>
          <select id="barangay_select" class="input select" aria-label="Select Barangay">
            <option value="">Select Barangay</option>
          </select>
          @error('barangay_id') <div class="error">{{ $message }}</div> @enderror
        </div>
        <input
          type="hidden"
          id="province_hidden"
          name="province_id"
          value="{{ old('province_id','') }}"
          required
        >
        <input
          type="hidden"
          id="city_hidden"
          name="city_id"
          value="{{ old('city_id','') }}"
          required
        >
        <input
          type="hidden"
          id="barangay_hidden"
          name="barangay_id"
          value="{{ old('barangay_id','') }}"
          required
        >

        <div class="grid address-row" style="margin-top:12px;">
          <div class="form-group">
            <label class="label">House number</label>
            <input
              type="text"
              name="house_number"
              class="input"
              placeholder="House number"
              value="{{ old('house_number') }}"
              inputmode="numeric"
              pattern="[0-9]*"
              oninput="this.value = this.value.replace(/[^0-9]/g,'');"
              required
            >
            @error('house_number') <div class="error">{{ $message }}</div> @enderror
          </div>
          <div class="form-group">
            <label class="label">Street</label>
            <input type="text" name="street" class="input" placeholder="Street" value="{{ old('street') }}">
            @error('street') <div class="error">{{ $message }}</div> @enderror
          </div>
          <div class="form-group">
            <label class="label">Postal code</label>
            <input 
            type="text" 
            name="postal_code" 
            class="input" 
            placeholder="Postal code" 
            value="{{ old('postal_code') }}"
            inputmode="numeric"
            pattern="[0-9]*"
            oninput="this.value = this.value.replace(/[^0-9]/g,'');"
            required>
            @error('postal_code') <div class="error">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="form-actions" style="margin-top:18px;">
          <button type="submit" class="btn primary" id="submitBtn">Create account</button>
          <a class="btn ghost" href="{{ url('/login') }}">Already have an account?</a>
        </div>
      </form>
    </section>
  </main>

  <script src="{{ asset('js/auth/register.js') }}"></script>
</body>
</html>
