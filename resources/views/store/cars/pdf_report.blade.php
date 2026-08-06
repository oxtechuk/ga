@php
    $locale = app()->getLocale();
    $isAr = ($locale === 'ar');
    $dir = $isAr ? 'rtl' : 'ltr';
    $textAlign = $isAr ? 'right' : 'left';
    $floatLogo = $isAr ? 'right' : 'left';
    $floatName = $isAr ? 'left' : 'right';

    // Helper closure to format & reshape text if Arabic
    $fmt = function(?string $text) use ($isAr) {
        if (empty($text)) return '';
        return $isAr ? \App\Helpers\PdfHelper::ar($text) : $text;
    };

    // Translations helper
    $tr = function(string $ar, string $en) use ($isAr, $fmt) {
        return $isAr ? $fmt($ar) : $en;
    };

    $carNameTrans = method_exists($car, 'getTranslation') ? ($car->getTranslation('name', $locale, false) ?: $car->name) : $car->name;
    $brandNameTrans = $car->brand ? (method_exists($car->brand, 'getTranslation') ? ($car->brand->getTranslation('name', $locale, false) ?: $car->brand->name) : $car->brand->name) : '';
    $catNameTrans = $car->category ? (method_exists($car->category, 'getTranslation') ? ($car->category->getTranslation('name', $locale, false) ?: $car->category->name) : $car->category->name) : '';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $carNameTrans }} - Specs Report</title>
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
            direction: {{ $dir }};
            text-align: {{ $textAlign }};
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

        /* Logo Header */
        .logo-header {
            padding: 20px 30px 10px;
            text-align: center;
        }
        .header-logo-img {
            height: 42px;
            width: auto;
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
            font-weight: bold;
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
            text-align: {{ $textAlign }};
        }
        .specs-value {
            color: #0f172a;
            text-align: {{ $isAr ? 'left' : 'right' }};
            font-weight: normal;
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
            border-{{ $isAr ? 'right' : 'left' }}: 4px solid #ED1C24;
            text-align: {{ $textAlign }};
        }

        /* Specifications & Features: kept as two independent sections with breathing room between them */
        .feature-section {
            margin-bottom: 35px;
            page-break-inside: avoid;
        }
        .feature-section:last-child {
            margin-bottom: 0;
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
            text-align: {{ $textAlign }};
        }
        .feature-bullet {
            color: #ED1C24;
            font-weight: bold;
            margin-{{ $isAr ? 'left' : 'right' }}: 5px;
        }

        /* Premium Gallery Layout: 2 Stacked Images Per Page */
        .pdf-gallery-vertical {
            width: 100%;
            margin-top: 10px;
        }
        .gallery-vertical-item {
            text-align: center;
            margin-bottom: 20px;
            height: 380px;
            overflow: hidden;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .gallery-vertical-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .clear {
            clear: both;
        }
    </style>
</head>
<body>

    <!-- PAGE 1: Intro & Specs -->
    <div class="page">
        <div class="logo-header">
            <img src="{{ public_path('assets/images/logo.png') }}" class="header-logo-img" alt="GR Motors">
        </div>

        <div class="content">
            <div class="title-box">
                <h1>{{ $fmt($carNameTrans) }} {{ $car->year }}</h1>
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
                    <td class="specs-label">{{ $tr('الماركة', 'Make') }}</td>
                    <td class="specs-value">{{ $brandNameTrans ? $fmt($brandNameTrans) : $fmt($isAr ? 'غير محدد' : 'N/A') }}</td>
                </tr>
                <tr>
                    <td class="specs-label">{{ $tr('الموديل', 'Model') }}</td>
                    <td class="specs-value">{{ $fmt($car->model) }}</td>
                </tr>
                <tr>
                    <td class="specs-label">{{ $tr('سنة الصنع', 'Year') }}</td>
                    <td class="specs-value">{{ $car->year }}</td>
                </tr>
                <tr>
                    <td class="specs-label">{{ $tr('نوع الهيكل', 'Body Type') }}</td>
                    <td class="specs-value">{{ $catNameTrans ? $fmt($catNameTrans) : $fmt($isAr ? 'غير محدد' : 'N/A') }}</td>
                </tr>
                @if(isset($car->specs['fuel']) && !empty($car->specs['fuel']))
                <tr>
                    <td class="specs-label">{{ $tr('نوع الوقود', 'Fuel Type') }}</td>
                    <td class="specs-value">{{ $fmt($car->specs['fuel']) }}</td>
                </tr>
                @endif
                @if(isset($car->specs['gearbox']) && !empty($car->specs['gearbox']))
                <tr>
                    <td class="specs-label">{{ $tr('ناقل الحركة', 'Transmission') }}</td>
                    <td class="specs-value">{{ $fmt($car->specs['gearbox']) }}</td>
                </tr>
                @endif
                @if(isset($car->specs['hp']) && !empty($car->specs['hp']))
                <tr>
                    <td class="specs-label">{{ $tr('قوة المحرك', 'Engine Power') }}</td>
                    <td class="specs-value">{{ $fmt($car->specs['hp'] . ($isAr ? ' حصان' : ' HP')) }}</td>
                </tr>
                @endif
                @if(isset($car->specs['seats']) && !empty($car->specs['seats']))
                <tr>
                    <td class="specs-label">{{ $tr('عدد المقاعد', 'Seats') }}</td>
                    <td class="specs-value">{{ $fmt($car->specs['seats'] . ($isAr ? ' مقاعد' : ' Seats')) }}</td>
                </tr>
                @endif
            </table>

            <div class="feature-section">
                <div class="section-title">{{ $tr('المواصفات الفنية', 'Technical Specifications') }}</div>
                <table class="specs-table">
                    @if(isset($car->specs['hp']) && !empty($car->specs['hp']))
                    <tr>
                        <td class="specs-label">{{ $tr('قوة المحرك', 'Engine Power') }}</td>
                        <td class="specs-value">{{ $fmt($car->specs['hp'] . ($isAr ? ' حصان' : ' HP')) }}</td>
                    </tr>
                    @endif
                    @if(isset($car->specs['fuel']) && !empty($car->specs['fuel']))
                    <tr>
                        <td class="specs-label">{{ $tr('نوع الوقود', 'Fuel Type') }}</td>
                        <td class="specs-value">{{ $fmt($car->specs['fuel']) }}</td>
                    </tr>
                    @endif
                    @if(isset($car->specs['gearbox']) && !empty($car->specs['gearbox']))
                    <tr>
                        <td class="specs-label">{{ $tr('ناقل الحركة', 'Gearbox') }}</td>
                        <td class="specs-value">{{ $fmt($car->specs['gearbox']) }}</td>
                    </tr>
                    @endif
                    @if(isset($car->specs['wheels']) && !empty($car->specs['wheels']))
                    <tr>
                        <td class="specs-label">{{ $tr('العجلات', 'Wheels') }}</td>
                        <td class="specs-value">{{ $fmt($car->specs['wheels']) }}</td>
                    </tr>
                    @endif
                    @if(isset($car->specs['seats']) && !empty($car->specs['seats']))
                    <tr>
                        <td class="specs-label">{{ $tr('عدد المقاعد', 'Seats') }}</td>
                        <td class="specs-value">{{ $fmt($car->specs['seats'] . ($isAr ? ' مقاعد' : ' Seats')) }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="specs-label">{{ $tr('سنة الصنع', 'Year') }}</td>
                        <td class="specs-value">{{ $car->year }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- PAGE 2: Features -->
    @if($car->features_list->count() > 0 || $car->specifications->count() > 0)
    <div class="page">
        <div class="logo-header">
            <img src="{{ public_path('assets/images/logo.png') }}" class="header-logo-img" alt="GR Motors">
        </div>

        <div class="content">
            @php
                $specNames = $car->specifications->map(function($spec) use ($locale, $fmt) {
                    $name = method_exists($spec, 'getTranslation') ? ($spec->getTranslation('name', $locale, false) ?: $spec->name) : $spec->name;
                    return $fmt($name);
                });
                $featureNames = $car->features_list->map(function($feat) use ($locale, $fmt) {
                    $name = method_exists($feat, 'getTranslation') ? ($feat->getTranslation('name', $locale, false) ?: $feat->name) : $feat->name;
                    return $fmt($name);
                });
            @endphp

            @if($specNames->count() > 0)
                <div class="feature-section">
                    <div class="section-title">{{ $tr('المواصفات', 'Specifications') }}</div>
                    <table class="features-table">
                        @foreach($specNames->chunk(4) as $chunk)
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
            @endif

            @if($featureNames->count() > 0)
                {{-- Force a fresh page for the features section when the specifications list is long,
                     so the two lists never end up crammed together on the same page. --}}
                <div class="feature-section" @if($specNames->count() > 8) style="page-break-before: always;" @endif>
                    <div class="section-title">{{ $tr('المميزات', 'Features') }}</div>
                    <table class="features-table">
                        @foreach($featureNames->chunk(4) as $chunk)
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
            @endif
        </div>
    </div>
    @endif

    <!-- GALLERY PAGES -->
    @php
        $exteriorImages = $car->images->filter(function($img) {
            return $img->type !== 'interior';
        });
        $interiorImages = $car->images->where('type', 'interior');
    @endphp

    {{-- 1. Exterior Images (2 per page) --}}
    @if($exteriorImages->count() > 0)
        @foreach($exteriorImages->chunk(2) as $index => $chunk)
            <div class="page">
                <div class="logo-header">
                    <img src="{{ public_path('assets/images/logo.png') }}" class="header-logo-img" alt="GR Motors">
                </div>

                <div class="content" style="padding: 20px 40px 10px;">
                    <div class="pdf-gallery-vertical">
                        @foreach($chunk as $img)
                            @php
                                $imgAbsolute = $pdfService->getCleanImagePath((string)$img->image_path);
                            @endphp
                            @if($imgAbsolute)
                                <div class="gallery-vertical-item">
                                    <img src="{{ $imgAbsolute }}" class="gallery-vertical-img" alt="Exterior Image" />
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    {{-- 2. Interior Images (2 per page) --}}
    @if($interiorImages->count() > 0)
        @foreach($interiorImages->chunk(2) as $index => $chunk)
            <div class="page">
                <div class="logo-header">
                    <img src="{{ public_path('assets/images/logo.png') }}" class="header-logo-img" alt="GR Motors">
                </div>

                <div class="content" style="padding: 20px 40px 10px;">
                    <div class="pdf-gallery-vertical">
                        @foreach($chunk as $img)
                            @php
                                $imgAbsolute = $pdfService->getCleanImagePath((string)$img->image_path);
                            @endphp
                            @if($imgAbsolute)
                                <div class="gallery-vertical-item">
                                    <img src="{{ $imgAbsolute }}" class="gallery-vertical-img" alt="Interior Image" />
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    @endif

</body>
</html>
