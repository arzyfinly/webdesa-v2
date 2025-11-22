@extends('layouts_frontend.app_frontend')

@php
    $levels = ['level_1', 'level_2', 'level_3', 'level_4', 'level_5'];

    $dataPerLevel = [];

    foreach ($levels as $level) {
        $dataPerLevel[$level] = App\Models\Module::with('type')
            ->whereHas('type', fn($q) => $q->where('name', 'organizational_structure'))
            ->where('random', $level)
            ->get();
    }
@endphp

@section('content')
    <style>
            .page-header {
            text-align: center;
            padding: 40px 0;
            background-color: #f8f9fa;
            margin-bottom: 40px;
        }

        .page-header h1 {
            font-size: 36px;
            font-weight: 700;
            color: #333;
        }
        .tree-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            margin-top: 40px;
            padding: 50px 20px;
            background: linear-gradient(to bottom, #f8f9fa, #ffffff);
        }

        .tree-line-vertical {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 2px;
            background: #ccc;
            z-index: 0;
        }

        /* Struktur level */
        .tree-level {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 50px 0;
            position: relative;
            z-index: 1;
            flex-wrap: wrap;
            gap: 30px;
        }

        /* Garis horizontal */
        .tree-level::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 8%;
            right: 8%;
            height: 2px;
            background-color: #dcdcdc;
            z-index: 0;
            transition: background-color 0.3s ease;
        }

        /* Khusus gabungan level 3 & 4 */
        .tree-level.tree-combined::before {
            background-color: #bbb;
        }

        /* Node orang */
        .tree-node {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 10px;
            width: 155px;
            text-align: center;
            position: relative;
            z-index: 2;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .tree-node:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .tree-node img {
            border-radius: 50%;
            border: 3px solid #3498db;
            width: 80px;
            height: 80px;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .tree-node .name {
            font-weight: 600;
            font-size: 14px;
            color: #2c3e50;
        }

        .tree-node .position {
            font-size: 12px;
            color: #7f8c8d;
        }

        /* Responsif dasar */
        @media (max-width: 768px) {
            .tree-level {
                flex-direction: column;
                gap: 20px;
            }

            .tree-node {
                width: 150px;
            }

            .tree-level::before {
                display: none;
            }

            .tree-line-vertical {
                display: none;
            }
        }
    </style>
    <div class="container">
        <div class="page-header">
           <h1>Struktur Organisasi Desa Panglipuran</h1>
           <p>Selamat datang di halaman Struktur Organisasi Desa Panglipuran.</p>
       </div>
       <div class="tree-container">
           <div class="tree-line-vertical"></div>

           {{-- Level 1 --}}
           <div class="tree-level">
               @foreach ($dataPerLevel['level_1'] as $module)
                   <div class="tree-node">
                       <img src="{{ asset($module->image) }}">
                       <div class="name">{{ $module->content }}</div>
                       <div class="position">{{ $module->title }}</div>
                   </div>
               @endforeach
           </div>

           {{-- Level 2 --}}
           <div class="tree-level">
               @foreach ($dataPerLevel['level_2'] as $module)
                   <div class="tree-node">
                       <img src="{{ asset($module->image) }}">
                       <div class="name">{{ $module->content }}</div>
                       <div class="position">{{ $module->title }}</div>
                   </div>
               @endforeach
           </div>

           {{-- Gabungan Level 3 & 4 --}}
           {{-- Level 3 dan 4 disatukan dalam satu baris --}}
           <div class="tree-level tree-combined">
               @foreach ($dataPerLevel['level_3'] as $module)
                   <div class="tree-node">
                       <img src="{{ asset($module->image) }}">
                       <div class="name">{{ $module->content }}</div>
                       <div class="position">{{ $module->title }}</div>
                   </div>
               @endforeach
               @foreach ($dataPerLevel['level_4'] as $module)
                   <div class="tree-node">
                       <img src="{{ asset($module->image) }}">
                       <div class="name">{{ $module->content }}</div>
                       <div class="position">{{ $module->title }}</div>
                   </div>
               @endforeach
           </div>


           {{-- Level 5 --}}
           <div class="tree-level">
               @foreach ($dataPerLevel['level_5'] as $module)
                   <div class="tree-node">
                       <img src="{{ asset($module->image) }}">
                       <div class="name">{{ $module->content }}</div>
                       <div class="position">{{ $module->title }}</div>
                   </div>
               @endforeach
           </div>
       </div>
    </div>
@endsection
