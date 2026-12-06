@extends('layouts.admin')
@section('content')
@php
    $content = \App\Support\HomeStartContent::fromSetting($setting);
    $fields = [
        'Section heading' => ['eyebrow' => 'Small heading', 'heading' => 'Heading', 'intro' => 'Introduction'],
        'Guidance card' => ['guidance_title' => 'Title', 'guidance_text' => 'Description', 'guidance_link_text' => 'Link text', 'guidance_link' => 'Link URL'],
        'Classes card' => ['classes_title' => 'Title', 'classes_bullets' => 'Bullet points (one per line)'],
        'Options card' => ['options_title' => 'Title', 'options_text' => 'Description', 'options_link_text' => 'Link text', 'options_link' => 'Link URL'],
    ];
@endphp
<div class="content-header"><div class="container-fluid"><h1>Start Section</h1><p>Edit the “A clear way to begin” section on the homepage.</p></div></div>
<section class="content"><div class="container-fluid">
    @include('admin.partials.flash')
    <form method="POST" action="{{ route('admin.front.start-section.update') }}">
        @csrf @method('PUT')
        @foreach($fields as $group => $items)
            <div class="card"><div class="card-header"><h3 class="card-title">{{ $group }}</h3></div><div class="card-body row">
            @foreach($items as $key => $label)
                <div class="form-group col-md-{{ in_array($key, ['intro', 'guidance_text', 'classes_bullets', 'options_text']) ? '12' : '6' }}">
                    <label for="{{ $key }}">{{ $label }}</label>
                    @if(in_array($key, ['intro', 'guidance_text', 'classes_bullets', 'options_text']))
                        <textarea class="form-control" id="{{ $key }}" name="{{ $key }}" rows="4" required>{{ old($key, $content[$key]) }}</textarea>
                    @else
                        <input class="form-control" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $content[$key]) }}" required>
                    @endif
                    @if(str_ends_with($key, '_link'))<small class="form-text text-muted">Use a path beginning with / or a full http(s) URL.</small>@endif
                </div>
            @endforeach
            </div></div>
        @endforeach
        <button class="btn btn-info mb-4" type="submit">Save section</button>
    </form>
</div></section>
@endsection
