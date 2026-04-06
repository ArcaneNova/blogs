@extends('layouts.admin')

@section('title', 'Contact Message Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Contact Message Details</h2>
    <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Messages
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Message Content</h5>
            </div>
            <div class="card-body">
                <div class="message-content">
                    <p>{{ $contact->message }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Contact Information</h5>
            </div>
            <div class="card-body">
                <div class="contact-info">
                    <p><strong>Name:</strong><br>{{ $contact->name }}</p>
                    <p><strong>Email:</strong><br>
                        <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                    </p>
                    @if($contact->reason)
                        <p><strong>Reason:</strong><br>
                            <span class="badge bg-secondary">{{ $contact->reason }}</span>
                        </p>
                    @endif
                    <p><strong>Date:</strong><br>{{ $contact->created_at->format('F d, Y \a\t H:i') }}</p>
                    <p><strong>Days Ago:</strong><br>{{ $contact->created_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5>Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->reason ?: 'Your message' }}" 
                       class="btn btn-primary">
                        <i class="fas fa-reply"></i> Reply via Email
                    </a>
                    
                    <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this message?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash"></i> Delete Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection