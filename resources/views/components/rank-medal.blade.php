@props(['rank'])

@if ($rank <= 3)
    <i class="bi bi-trophy-fill rank-medal rank-{{ $rank }}" title="Hạng {{ $rank }}"></i>
@else
    <span class="rank-num">{{ $rank }}</span>
@endif