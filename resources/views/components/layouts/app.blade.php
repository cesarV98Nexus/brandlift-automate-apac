@props(['title', 'header', 'active' => null, 'description' => null])
<x-layouts.base :title="$title" :description="$description">
    <x-slot:head>{{ $head ?? '' }}</x-slot:head>

    <div class="app-layout">
        @include('partials.sidebar', ['active' => $active])

        <main class="main-content">
            @include('partials.top-header', ['title' => $header])

            <div class="content-area">
                {{ $slot }}
            </div>
        </main>
    </div>

    {{ $scripts ?? '' }}
</x-layouts.base>
