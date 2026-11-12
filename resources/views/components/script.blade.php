@props(['src'])
<script src="{{ asset($src) }}?v={{ filemtime(public_path($src)) }}"></script>
