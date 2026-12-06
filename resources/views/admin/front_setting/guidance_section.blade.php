@extends('layouts.admin')
@section('content')
@php
    $content = \App\Support\HomeGuidanceContent::fromSetting($setting);
    $fields = [
        'Section heading' => ['eyebrow' => 'Small heading', 'heading' => 'Heading', 'highlight' => 'Highlighted heading text', 'intro' => 'Introduction'],
        'Guidance' => ['focus' => 'List heading', 'bullets' => 'Focus points (one per line)', 'footer' => 'Closing message'],
        'Editorial information' => ['reviewed_date' => 'Last reviewed date', 'note' => 'Wellness note', 'link_text' => 'Button text', 'link' => 'Button URL'],
    ];
    $multiline = ['intro', 'bullets', 'footer', 'note'];
@endphp
<div class="content-header"><div class="container-fluid"><h1>Guidance Section</h1><p>Edit the “Guidance for Your Practice” section on the homepage.</p></div></div>
<section class="content"><div class="container-fluid">
    @include('admin.partials.flash')
    <form method="POST" action="{{ route('admin.front.guidance-section.update') }}">
        @csrf @method('PUT')
        @foreach($fields as $group => $items)
            <div class="card"><div class="card-header"><h3 class="card-title">{{ $group }}</h3></div><div class="card-body row">
            @foreach($items as $key => $label)
                <div class="form-group col-md-{{ in_array($key, $multiline) ? '12' : '6' }}">
                    <label for="{{ $key }}">{{ $label }}</label>
                    @if(in_array($key, $multiline))
                        <textarea class="form-control" id="{{ $key }}" name="{{ $key }}" rows="4" required>{{ old($key, $content[$key]) }}</textarea>
                    @else
                        <input class="form-control" id="{{ $key }}" name="{{ $key }}" type="{{ $key === 'reviewed_date' ? 'date' : 'text' }}" value="{{ old($key, $content[$key]) }}" required>
                    @endif
                    @if($key === 'link')<small class="form-text text-muted">Use a path beginning with / or a full http(s) URL.</small>@endif
                </div>
            @endforeach
            </div></div>
        @endforeach
        <button class="btn btn-info mb-4" type="submit">Save section</button>
    </form>
</div></section>
@endsection
