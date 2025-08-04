@extends('layout.teacher_interface')

@section('pageTitle')
    Profile Information
@endsection

@section('rightTitle')
    {{-- You can add something here if needed --}}
@endsection

@section('toolbar')
    <h3>This Profile information</h3>
@endsection

@section('header')
    {{-- You can add header content here if needed --}}
@endsection

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/teacher.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="dashboard">

    <div class="card profile">
      <div class="title-badge">Personal Information</div>
      <img src="{{ asset('images/usernopro.png') }}" alt="Profile" style="width:180px; border-radius: 0%; margin:5px;" />

      <h2>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h2>

      <div class="info">
          <p><i class="fa-solid fa-mars"></i> {{ Auth::user()->gender ?? 'Not specified' }}</p>
          <p><i class="fa-solid fa-calendar-days"></i> {{ Auth::user()->dob ? \Carbon\Carbon::parse(Auth::user()->dob)->format('d.m.Y') : '01.01.2000' }}</p>
          <p><i class="fa-solid fa-briefcase"></i> {{ Auth::user()->role ?? 'Teacher' }}</p>
          <p><i class="fa-solid fa-envelope"></i> 
            <a href="mailto:{{ Auth::user()->email }}" style="color: white;">
                {{ Auth::user()->email }}
            </a>
          </p>
          <p><i class="fa-solid fa-phone"></i> {{ Auth::user()->phone ?? '000 000 000' }}</p>
          <p><i class="fa-solid fa-location-dot"></i> {{ optional(optional(Auth::user()->address)->province)->name ?? 'Unknown' }}</p>
      </div>
    </div>

    <div class="card charts">
        <div class="chart-box">
            <canvas id="presentChart"></canvas>
            <p class="chart-label"><a href="#">Present Chart</a></p>
        </div>

        <div class="chart-box">
            <canvas id="absentChart"></canvas>
            <p class="chart-label"><a href="#">Absent Chart</a></p>
        </div>
    </div>
</div>

<!-- Bottom Charts -->
<div class="bottom-charts">
    <div class="card">
      <canvas id="barChart"></canvas>
    </div>
    <div class="card">
      <canvas id="lineChart"></canvas>
    </div>
</div>

<script>
    // Doughnut - Present
    new Chart(document.getElementById('presentChart'), {
      type: 'doughnut',
      data: {
        labels: ['Present', ''],
        datasets: [{
          data: [45, 55],
          backgroundColor: ['#254c7d', '#f5b642']
        }]
      },
      options: {
        plugins: {
          legend: { display: false },
          tooltip: { enabled: false }
        }
      }
    });

    // Doughnut - Absent
    new Chart(document.getElementById('absentChart'), {
      type: 'doughnut',
      data: {
        labels: ['Absent', ''],
        datasets: [{
          data: [55, 45],
          backgroundColor: ['#254c7d', '#f5b642']
        }]
      },
      options: {
        plugins: {
          legend: { display: false },
          tooltip: { enabled: false }
        }
      }
    });

    // Bar Chart
    new Chart(document.getElementById('barChart'), {
      type: 'bar',
      data: {
        labels: Array.from({length: 10}, (_, i) => i),
        datasets: [
          {
            label: 'Blue',
            data: [60, 80, 30, 40, 70, 90, 30, 20, 10, 25],
            backgroundColor: '#254c7d'
          },
          {
            label: 'Yellow',
            data: [90, 85, 80, 100, 80, 60, 50, 10, 5, 60],
            backgroundColor: '#f5b642'
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false }
        }
      }
    });

    // Line Chart
    new Chart(document.getElementById('lineChart'), {
      type: 'line',
      data: {
        labels: Array.from({length: 10}, (_, i) => i),
        datasets: [
          {
            label: 'Data',
            data: [80, 70, 90, 60, 50, 40, 100, 80, 60, 20],
            borderColor: '#254c7d',
            backgroundColor: '#254c7d',
            fill: true,
            tension: 0.3,
            pointBackgroundColor: '#f5b642'
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false }
        }
      }
    });
</script>

@endsection
