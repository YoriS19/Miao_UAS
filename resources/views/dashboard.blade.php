@extends('layouts.app')
@section('content')
@php
$pc = $total ? round($done / $total * 100) : 0;
$h = now()->hour;
$open = $total - $done;
$due = function ($t) {
    $n = (int) today()->diffInDays($t->task_deadline, false);
    return $n < 0 ? 'Overdue' : ($n === 0 ? 'Due today' : ($n === 1 ? 'Due tomorrow' : "In $n days"));
};
$ico = [
    'list' => '<path d="M9 6h11M9 12h11M9 18h11"/><path d="M4 6h.01M4 12h.01M4 18h.01"/>',
    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'check' => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.5 2.5L16 9.5"/>',
    'alarm' => '<circle cx="12" cy="13" r="7"/><path d="M12 10v3l2 1M5 4L3 6M19 4l2 2"/>',
];
$stats = [
    ['list', $total, 'Total tasks'],
    ['clock', $inProgress, 'In progress'],
    ['check', $done, 'Completed'],
    ['alarm', $dueSoon, 'Due soon'],
];
@endphp

<section class="d-hello">
  <div>
    <p class="d-eyebrow">{{ now()->format('l, j F Y') }}</p>
    <h1>Good {{ $h < 12 ? 'Morning' : ($h < 18 ? 'Afternoon' : 'Evening') }}, <span>{{ auth()->user()->username }}</span>!</h1>
    <p class="d-sub">{{ $open ? "You have $open open " . ($open === 1 ? 'task' : 'tasks') . '. One step at a time.' : 'Everything is done. Time to rest!' }}</p>
  </div>
  <img class="d-pet" src="{{ asset('img/mascot.png') }}" alt="">
</section>

<div class="d-stats">
  @foreach($stats as [$i, $n, $label])
  <div class="d-stat">
    <span class="d-ic {{ $i === 'check' ? 'ok' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $ico[$i] !!}</svg></span>
    <div><b>{{ $n }}</b><span>{{ $label }}</span></div>
  </div>
  @endforeach
</div>

<div class="d-grid">
  <article class="card d-card">
    <header class="d-head"><div><h2>Today's Focus</h2><span class="muted">Your top priorities for today</span></div><a class="link" href="{{ route('focus') }}">Manage →</a></header>
    @if($focus->isEmpty())
      <div class="d-empty"><img src="{{ asset('img/mascot.png') }}" alt=""><p>No focus yet. Pick up to 3 tasks to start your day.</p><a class="btn sm" href="{{ route('focus') }}">Pick tasks</a></div>
    @else
      <ul class="d-list">
      @foreach($focus->values() as $k => $t)
        <li><a class="d-row" href="{{ route('tasks.show', $t) }}">
          <span class="d-no">{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</span>
          <div class="d-grow"><b>{{ $t->task_title }}</b>
            <span class="d-meta"><span class="chip pr-{{ strtolower($t->task_priority) }}">{{ $t->task_priority }}</span><span class="chip">{{ $due($t) }}</span></span></div>
          <span class="d-pct">{{ $t->progress }}%</span>
        </a></li>
      @endforeach
      </ul>
    @endif
  </article>

  <article class="card d-card d-progress">
    <h2>Overall Progress</h2>
    <div class="d-ring" style="--p:{{ $pc }}"><span><b>{{ $pc }}%</b><small>done</small></span></div>
    <p class="muted">{{ $done }} of {{ $total }} tasks completed</p>
  </article>
</div>

<div class="d-grid d-grid-b">
  <article class="card d-card">
    <header class="d-head"><div><h2>Upcoming Deadlines</h2><span class="muted">Nearest first</span></div></header>
    @if($upcoming->isEmpty())
      <p class="muted d-none">No upcoming deadlines.</p>
    @else
      <ul class="d-list d-scroll">
      @foreach($upcoming as $t)
        <li><a class="d-row" href="{{ route('tasks.show', $t) }}">
          <span class="d-date"><b>{{ $t->task_deadline->format('j') }}</b><small>{{ $t->task_deadline->format('M') }}</small></span>
          <div class="d-grow"><b>{{ $t->task_title }}</b><span class="d-meta"><span class="chip {{ $due($t) === 'Overdue' ? 'chip-warn' : '' }}">{{ $due($t) }}</span><span class="muted">{{ $t->task_category }}</span></span></div>
        </a></li>
      @endforeach
      </ul>
    @endif
  </article>

  <article class="card d-card">
    <header class="d-head"><div><h2>Active Tasks</h2><span class="muted">Latest unfinished tasks</span></div><a class="link" href="{{ route('tasks.index') }}">See all →</a></header>
    @if($active->isEmpty())
      <div class="d-empty"><p>No active tasks.</p><a class="btn sm" href="{{ route('tasks.create') }}">Create your first task</a></div>
    @else
      <ul class="d-list d-scroll">
      @foreach($active as $t)
        @php $sc = $t->subtasks->count(); $sd = $t->subtasks->where('subtask_is_completed', true)->count(); @endphp
        <li><a class="d-task" href="{{ route('tasks.show', $t) }}">
          <div class="d-top"><b>{{ $t->task_title }}</b><span class="d-pct">{{ $t->progress }}%</span></div>
          <div class="bar"><i data-w="{{ $t->progress }}"></i></div>
          <span class="d-meta"><span class="chip pr-{{ strtolower($t->task_priority) }}">{{ $t->task_priority }}</span><span class="muted">{{ $sc ? "$sd of $sc steps" : 'No subtasks' }}</span></span>
        </a></li>
      @endforeach
      </ul>
    @endif
  </article>
</div>
@endsection
