@extends('layouts.admin')

@section('title', 'General Settings')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>General Settings</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="site_title" class="form-label">Site Title</label>
                        <input type="text" name="settings[site_title]" id="site_title" 
                               class="form-control @error('settings.site_title') is-invalid @enderror" 
                               value="{{ old('settings.site_title', $settings['site_title']->value ?? '') }}">
                        @error('settings.site_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="site_description" class="form-label">Site Description</label>
                        <textarea name="settings[site_description]" id="site_description" 
                                  class="form-control @error('settings.site_description') is-invalid @enderror" 
                                  rows="3">{{ old('settings.site_description', $settings['site_description']->value ?? '') }}</textarea>
                        @error('settings.site_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="contact_email" class="form-label">Contact Email</label>
                        <input type="email" name="settings[contact_email]" id="contact_email" 
                               class="form-control @error('settings.contact_email') is-invalid @enderror" 
                               value="{{ old('settings.contact_email', $settings['contact_email']->value ?? '') }}">
                        @error('settings.contact_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Other Settings</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.settings.mail') }}" class="btn btn-outline-primary">
                        <i class="fas fa-envelope"></i> Mail Configuration
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection