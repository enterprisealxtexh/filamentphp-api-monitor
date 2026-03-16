@extends('filament-panels::page')

@section('content')
<div class="space-y-6">
    {{ $this->getHeaderWidgetsHTML() }}

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{ $this->getFooterWidgetsHTML() }}
    </div>
</div>
@endsection
