@extends('layouts.admin')

@section('title', 'Page Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Page: {{ $page->title }}</h4>
                    <div>
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit Page
                        </a>
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Pages
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h3>{{ $page->title }}</h3>
                            <div class="content mt-3">
                                {!! nl2br(e($page->content)) !!}
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h6>Page Details</h6>
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                <span class="badge badge-{{ $page->status === 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($page->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Slug:</th>
                                            <td><code>{{ $page->slug }}</code></td>
                                        </tr>
                                        <tr>
                                            <th>Created:</th>
                                            <td>{{ $page->created_at->format('F d, Y \a\t g:i A') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Last Updated:</th>
                                            <td>{{ $page->updated_at->format('F d, Y \a\t g:i A') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            @if($page->meta_title || $page->meta_description)
                            <div class="card mt-3">
                                <div class="card-body">
                                    <h6>SEO Information</h6>
                                    @if($page->meta_title)
                                        <p><strong>SEO Title:</strong><br>{{ $page->meta_title }}</p>
                                    @endif
                                    @if($page->meta_description)
                                        <p><strong>SEO Description:</strong><br>{{ $page->meta_description }}</p>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection