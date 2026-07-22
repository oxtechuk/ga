<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $car->name }} - Specs Report</title>
    <style>
        @page {
            margin: 0px;
        }
        body {
            font-family: 'DejaVu Sans', 'Helvetica Neue', 'Arial', sans-serif;
            color: #333333;
            line-height: 1.5;
            margin: 0px;
            padding: 0px;
            background-color: #ffffff;
        }
        .page {
            position: relative;
            width: 100%;
            height: 297mm; /* A4 Height */
            page-break-after: always;
            box-sizing: border-box;
        }
        .page:last-child {
            page-break-after: avoid;
        }
        
        /* Header Banner */
        .header-banner {
            background-color: #0b1a30;
            color: #ffffff;
            padding: 18px 30px;
            height: 30px;
            border-bottom: 4px solid #ED1C24;
        }
        .header-logo {
            float: left;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            color: #ffffff;
        }
        .header-logo span {
            color: #ED1C24;
        }
        .header-car-name {
            float: right;
            font-size: 14px;
            font-weight: bold;
            margin-top: 4px;
            color: #e0e0e0;
        }
        
        /* Content Container */
        .content {
            padding: 30px 40px;
        }

        /* Title Box */
        .title-box {
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-bottom: 25px;
        }
        .title-box h1 {
            font-size: 22px;
            margin: 0;
            color: #0f172a;
            font-weight: 800;
        }

        /* Main Image */
        .main-image-container {
            text-align: center;
            margin-bottom: 25px;
        }
        .main-image {
            width: 100%;
            max-width: 520px;
            height: 280px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        /* Specs Table */
        .specs-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .specs-table tr {
            border-bottom: 1px solid #e2e8f0;
        }
        .specs-table tr:last-child {
            border-bottom: none;
        }
        .specs-table td {
            padding: 10px 12px;
            font-size: 13px;
        }
        .specs-label {
            font-weight: bold;
            color: #475569;
            width: 35%;
        }
        .specs-value {
            color: #0f172a;
            text-align: right;
            font-weight: 500;
        }
        .specs-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Section Title */
        .section-title {
            background-color: #0b1a30;
            color: #ffffff;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #ED1C24;
        }

        /* Features Table */
        .features-table {
            width: 100%;
            border-collapse: collapse;
        }
        .features-table td {
            padding: 10px 8px;
            font-size: 12px;
            color: #334155;
            width: 25%;
            vertical-align: middle;
        }
        .feature-bullet {
            color: #ED1C24;
            font-weight: bold;
            margin-right: 5px;
        }

        /* Gallery Table */
        .gallery-table {
            width: 100%;
            border-collapse: collapse;
        }
        .gallery-table td {
            padding: 8px;
            width: 50%;
            vertical-align: top;
        }
        .gallery-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }
        
        .clear {
            clear: both;
        }
    </style>
</head>
<body>

    <!-- PAGE 1: Intro & Specs -->
    <div class="page">
        <div class="header-banner">
            <div class="header-logo">GR <span>MOTORS</span></div>
            <div class="header-car-name">{{ $car->name }} {{ $car->year }}</div>
            <div class="clear"></div>
        </div>
        
        <div class="content">
            <div class="title-box">
                <h1>{{ $car->name }} {{ $car->year }}</h1>
            </div>
            
            @php
                $thumbnailAbsolute = $pdfService->getCleanImagePath((string)$car->thumbnail);
            @endphp
            @if($thumbnailAbsolute)
                <div class="main-image-container">
                    <img src="{{ $thumbnailAbsolute }}" class="main-image" alt="Car Thumbnail" />
                </div>
            @endif

            <table class="specs-table">
                <tr>
                    <td class="specs-label">Make</td>
                    <td class="specs-value">{{ $car->brand ? $car->brand->name : 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="specs-label">Model</td>
                    <td class="specs-value">{{ $car->model }}</td>
                </tr>
                <tr>
                    <td class="specs-label">Year</td>
                    <td class="specs-value">{{ $car->year }}</td>
                </tr>
                <tr>
                    <td class="specs-label">Body Type</td>
                    <td class="specs-value">{{ $car->category ? $car->category->name : 'N/A' }}</td>
                </tr>
                @if(isset($car->specs['fuel']))
                <tr>
                    <td class="specs-label">Fuel Type</td>
                    <td class="specs-value">{{ $car->specs['fuel'] }}</td>
                </tr>
                @endif
                @if(isset($car->specs['gearbox']))
                <tr>
                    <td class="specs-label">Transmission</td>
                    <td class="specs-value">{{ $car->specs['gearbox'] }}</td>
                </tr>
                @endif
                @if(isset($car->specs['hp']))
                <tr>
                    <td class="specs-label">Engine Power</td>
                    <td class="specs-value">{{ $car->specs['hp'] }} HP</td>
                </tr>
                @endif
                @if(isset($car->specs['seats']))
                <tr>
                    <td class="specs-label">Seats</td>
                    <td class="specs-value">{{ $car->specs['seats'] }} Seats</td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    <!-- PAGE 2: Features -->
    @if($car->features_list->count() > 0 || $car->specifications->count() > 0)
    <div class="page">
        <div class="header-banner">
            <div class="header-logo">GR <span>MOTORS</span></div>
            <div class="header-car-name">{{ $car->name }} {{ $car->year }}</div>
            <div class="clear"></div>
        </div>
        
        <div class="content">
            <div class="section-title">Features & Specifications</div>
            
            <table class="features-table">
                {{-- Merge Specifications and Features List into one list --}}
                @php
                    $allFeatures = collect();
                    foreach($car->specifications as $spec) {
                        $allFeatures->push($spec->name);
                    }
                    foreach($car->features_list as $feat) {
                        $allFeatures->push($feat->name);
                    }
                    $chunks = $allFeatures->chunk(4);
                @endphp
                
                @foreach($chunks as $chunk)
                    <tr>
                        @foreach($chunk as $item)
                            <td><span class="feature-bullet">&#10003;</span> {{ $item }}</td>
                        @endforeach
                        @for($i = $chunk->count(); $i < 4; $i++)
                            <td></td>
                        @endfor
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
    @endif

    <!-- PAGE 3: Gallery -->
    @if($car->images->count() > 0)
    <div class="page">
        <div class="header-banner">
            <div class="header-logo">GR <span>MOTORS</span></div>
            <div class="header-car-name">{{ $car->name }} {{ $car->year }}</div>
            <div class="clear"></div>
        </div>
        
        <div class="content">
            <div class="section-title">Photo Gallery</div>
            
            <table class="gallery-table">
                @foreach($car->images->chunk(2) as $chunk)
                    <tr>
                        @foreach($chunk as $img)
                            @php
                                $imgAbsolute = $pdfService->getCleanImagePath((string)$img->image_path);
                            @endphp
                            @if($imgAbsolute)
                                <td>
                                    <img src="{{ $imgAbsolute }}" class="gallery-image" alt="Gallery Image" />
                                </td>
                            @else
                                <td></td>
                            @endif
                        @endforeach
                        @for($i = $chunk->count(); $i < 2; $i++)
                            <td></td>
                        @endfor
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
    @endif

</body>
</html>
