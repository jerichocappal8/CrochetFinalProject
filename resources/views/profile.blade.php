@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="profile-page">
  <div class="profile-card">
    <h1 class="profile-title">Your Profile</h1>

    @if(session('success'))
      <div class="notice success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="profile-form" id="profileForm">
        @csrf
        @method('PUT')

        {{-- Basic Info --}}
        <div class="form-row">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-row">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="form-row">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
        </div>

        {{-- Address Section --}}
        <h2 class="section-title">Address</h2>

        <div class="address-grid">

            <div class="form-row">
                <label>House Number</label>
                <input type="text" name="house_number" value="{{ old('house_number', $user->house_number) }}">
            </div>

            <div class="form-row">
                <label>Street</label>
                <input type="text" name="street" value="{{ old('street', $user->street) }}">
            </div>

            {{-- PROVINCE --}}
            <div class="form-row">
                <label>Province</label>
                <select id="province_select" aria-hidden="true" style="display:none;">
                    <option value="">Select Province</option>
                    @foreach($provinces as $p)
                        <option value="{{ $p->id }}" {{ ($user->province_id == $p->id) ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>

                <div
                  class="fancy-select"
                  id="province_fancy"
                  data-target="province_select"
                  tabindex="0"
                  role="combobox"
                  aria-expanded="false"
                  aria-haspopup="listbox"
                  aria-controls="province_listbox"
                  aria-label="Province"
                >
                  <span class="fancy-label">Select Province</span>
                  <button class="fancy-clear" aria-label="Clear selection" title="Clear" hidden>&times;</button>
                </div>
            </div>

            {{-- CITY --}}
            <div class="form-row">
                <label>City / Municipality</label>
                <select id="city_select" aria-hidden="true" style="display:none;">
                    <option value="">Select City</option>
                    @if(isset($cities) && $cities->count())
                      @foreach($cities as $c)
                        <option value="{{ $c->id }}" {{ ($user->city_id == $c->id) ? 'selected' : '' }}>{{ $c->name }}</option>
                      @endforeach
                    @endif
                </select>
                <div
                  class="fancy-select"
                  id="city_fancy"
                  data-target="city_select"
                  tabindex="0"
                  role="combobox"
                  aria-expanded="false"
                  aria-haspopup="listbox"
                  aria-controls="city_listbox"
                  aria-label="City or Municipality"
                >
                  <span class="fancy-label">Select City</span>
                  <button class="fancy-clear" aria-label="Clear selection" title="Clear" hidden>&times;</button>
                </div>
            </div>

            {{-- BARANGAY --}}
            <div class="form-row">
                <label>Barangay</label>
                <select id="barangay_select" aria-hidden="true" style="display:none;">
                    <option value="">Select Barangay</option>
                    @if(isset($barangays) && $barangays->count())
                      @foreach($barangays as $b)
                        <option value="{{ $b->id }}" {{ ($user->barangay_id == $b->id) ? 'selected' : '' }}>{{ $b->name }}</option>
                      @endforeach
                    @endif
                </select>
                <div
                  class="fancy-select"
                  id="barangay_fancy"
                  data-target="barangay_select"
                  tabindex="0"
                  role="combobox"
                  aria-expanded="false"
                  aria-haspopup="listbox"
                  aria-controls="barangay_listbox"
                  aria-label="Barangay"
                >
                  <span class="fancy-label">Select Barangay</span>
                  <button class="fancy-clear" aria-label="Clear selection" title="Clear" hidden>&times;</button>
                </div>
            </div>

            <div class="form-row">
                <label>Postal Code</label>
                <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}">
            </div>
        </div>
        <input type="hidden" name="province_id" id="province_id" value="{{ $user->province_id }}">
        <input type="hidden" name="city_id" id="city_id" value="{{ $user->city_id }}">
        <input type="hidden" name="barangay_id" id="barangay_id" value="{{ $user->barangay_id }}">

        <input type="hidden" name="province" id="province" value="{{ $user->province }}">
        <input type="hidden" name="city" id="city" value="{{ $user->city }}">
        <input type="hidden" name="barangay" id="barangay" value="{{ $user->barangay }}">

        <h2 class="section-title">Security</h2>

        <div class="form-row">
            <label>New Password (optional)</label>
            <input type="password" name="password">
        </div>

        <div class="form-row">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn save-btn" id="profileSaveBtn">Save Changes</button>
        </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/profile.js') }}"></script>
@endpush
