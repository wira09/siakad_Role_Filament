@extends('layouts.app')

@section('content')
<style>
    .grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }

    .card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: var(--card-shadow);
        margin-bottom: 2rem;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--text-main);
    }

    /* Stats Table */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
    }

    td {
        padding: 1.2rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 500;
    }

    .badge-nilai {
        background: #eef2ff;
        color: var(--primary);
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 700;
    }

    /* Profile Form */
    .form-group {
        margin-bottom: 1.2rem;
    }

    label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--text-muted);
    }

    input {
        width: 100%;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        font-family: inherit;
        font-size: 1rem;
        transition: border 0.3s ease;
    }

    input:focus {
        outline: none;
        border-color: var(--primary);
    }

    .btn-submit {
        background: var(--primary);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }

    .btn-submit:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }

    @media (max-width: 1280px) {
        .grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="grid">
    <!-- Left Column: Data & Chart -->
    <div class="left-col">
        <!-- Chart Card -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-chart-line" style="color: var(--secondary);"></i>
                Grafik Kemajuan Nilai
            </div>
            <div style="height: 300px; position: relative;">
                <canvas id="nilaiChart"></canvas>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-list-check" style="color: #10b981;"></i>
                Daftar Nilai Akademik
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Nilai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilais as $nilai)
                    <tr>
                        <td>{{ $nilai->mataPelajaran->nama }}</td>
                        <td><span class="badge-nilai">{{ $nilai->nilai }}</span></td>
                        <td>
                            @if($nilai->nilai >= 75)
                            <span style="color: #10b981;"><i class="fas fa-circle-check"></i> Lulus</span>
                            @else
                            <span style="color: #ef4444;"><i class="fas fa-circle-xmark"></i> Remedial</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 3rem;">
                            Belum ada data nilai tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Column: Profile -->
    <div class="right-col">
        <div class="card">
            <div class="card-title">
                <i class="fas fa-user-pen" style="color: var(--primary);"></i>
                Update Profil
            </div>
            <form action="{{ route('siswa.update') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" value="{{ auth()->user()->email }}" disabled style="background: #f8fafc; color: #94a3b8;">
                    <p style="font-size: 0.75rem; color: #94a3b8; margin-top: 5px;">*Email tidak dapat diubah oleh siswa.</p>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Perbarui Profil
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('nilaiChart').getContext('2d');

        // Data dari PHP
        const labels = {
            !!json_encode($labels) !!
        };
        const dataValues = {
            !!json_encode($data) !!
        };

        if (labels.length > 0) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Nilai Siswa',
                        data: dataValues,
                        backgroundColor: 'rgba(99, 102, 241, 0.2)',
                        borderColor: 'rgba(99, 102, 241, 1)',
                        borderWidth: 2,
                        borderRadius: 8,
                        barThickness: 40,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                stepSize: 20
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endsection