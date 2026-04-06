@extends('layouts.admin')

@section('title', 'Mail Settings')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Mail Configuration</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.mail.update') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="mail_driver" class="form-label">Mail Driver</label>
                            <select name="mail_driver" id="mail_driver" class="form-select @error('mail_driver') is-invalid @enderror">
                                <option value="smtp" {{ old('mail_driver', $mailSettings['mail_driver']->value ?? 'smtp') === 'smtp' ? 'selected' : '' }}>SMTP</option>
                                <option value="sendmail" {{ old('mail_driver', $mailSettings['mail_driver']->value ?? 'smtp') === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                <option value="mailgun" {{ old('mail_driver', $mailSettings['mail_driver']->value ?? 'smtp') === 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                <option value="ses" {{ old('mail_driver', $mailSettings['mail_driver']->value ?? 'smtp') === 'ses' ? 'selected' : '' }}>Amazon SES</option>
                                <option value="log" {{ old('mail_driver', $mailSettings['mail_driver']->value ?? 'smtp') === 'log' ? 'selected' : '' }}>Log (Testing)</option>
                            </select>
                            @error('mail_driver')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="mail_host" class="form-label">SMTP Host</label>
                            <input type="text" name="mail_host" id="mail_host" 
                                   class="form-control @error('mail_host') is-invalid @enderror" 
                                   value="{{ old('mail_host', $mailSettings['mail_host']->value ?? 'smtp.gmail.com') }}">
                            @error('mail_host')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="mail_port" class="form-label">SMTP Port</label>
                            <input type="number" name="mail_port" id="mail_port" 
                                   class="form-control @error('mail_port') is-invalid @enderror" 
                                   value="{{ old('mail_port', $mailSettings['mail_port']->value ?? '587') }}">
                            @error('mail_port')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="mail_encryption" class="form-label">Encryption</label>
                            <select name="mail_encryption" id="mail_encryption" class="form-select @error('mail_encryption') is-invalid @enderror">
                                <option value="null" {{ old('mail_encryption', $mailSettings['mail_encryption']->value ?? 'tls') === 'null' ? 'selected' : '' }}>None</option>
                                <option value="tls" {{ old('mail_encryption', $mailSettings['mail_encryption']->value ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS</option>
                                <option value="ssl" {{ old('mail_encryption', $mailSettings['mail_encryption']->value ?? 'tls') === 'ssl' ? 'selected' : '' }}>SSL</option>
                            </select>
                            @error('mail_encryption')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="mail_username" class="form-label">SMTP Username</label>
                            <input type="text" name="mail_username" id="mail_username" 
                                   class="form-control @error('mail_username') is-invalid @enderror" 
                                   value="{{ old('mail_username', $mailSettings['mail_username']->value ?? '') }}">
                            @error('mail_username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="mail_password" class="form-label">SMTP Password</label>
                            <input type="password" name="mail_password" id="mail_password" 
                                   class="form-control @error('mail_password') is-invalid @enderror" 
                                   value="{{ old('mail_password', $mailSettings['mail_password']->value ?? '') }}">
                            @error('mail_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="mail_from_address" class="form-label">From Email Address</label>
                            <input type="email" name="mail_from_address" id="mail_from_address" 
                                   class="form-control @error('mail_from_address') is-invalid @enderror" 
                                   value="{{ old('mail_from_address', $mailSettings['mail_from_address']->value ?? 'noreply@example.com') }}">
                            @error('mail_from_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="mail_from_name" class="form-label">From Name</label>
                            <input type="text" name="mail_from_name" id="mail_from_name" 
                                   class="form-control @error('mail_from_name') is-invalid @enderror" 
                                   value="{{ old('mail_from_name', $mailSettings['mail_from_name']->value ?? 'My Blog') }}">
                            @error('mail_from_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Settings
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Mail Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Common SMTP Settings</h5>
            </div>
            <div class="card-body">
                <h6>Gmail</h6>
                <ul class="list-unstyled">
                    <li><strong>Host:</strong> smtp.gmail.com</li>
                    <li><strong>Port:</strong> 587</li>
                    <li><strong>Encryption:</strong> TLS</li>
                </ul>
                
                <hr>
                
                <h6>Outlook/Hotmail</h6>
                <ul class="list-unstyled">
                    <li><strong>Host:</strong> smtp-mail.outlook.com</li>
                    <li><strong>Port:</strong> 587</li>
                    <li><strong>Encryption:</strong> TLS</li>
                </ul>
                
                <hr>
                
                <h6>Yahoo</h6>
                <ul class="list-unstyled">
                    <li><strong>Host:</strong> smtp.mail.yahoo.com</li>
                    <li><strong>Port:</strong> 587</li>
                    <li><strong>Encryption:</strong> TLS</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection