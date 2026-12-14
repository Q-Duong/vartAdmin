<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <style>
        @font-face {
            font-family: 'CertSans';
            font-weight: 400;
            src: url('{{ resource_path('fonts/arial.ttf') }}') format('truetype');
        }

        @font-face {
            font-family: 'CertSans';
            font-weight: 700;
            src: url('{{ resource_path('fonts/arial-bold.ttf') }}') format('truetype');
        }

        @font-face {
            font-family: 'CertSerif';
            font-weight: 400;
            src: url('{{ resource_path('fonts/times.ttf') }}') format('truetype');
        }
        @page {
            margin: 0;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'CertSans', sans-serif;
        }

        .bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 595.44pt;
            height: 841.92pt;
        }

        .field {
            position: absolute;
            white-space: nowrap;
            color: #231f20;
        }

        .no {
            top: 86.6pt;
            left: 88pt;
            width: 22.5pt;
            text-align: center;
            font-family: 'CertSerif', serif;
            font-size: 10pt;
            line-height: 11.7pt;
        }

        .name {
            top: 311pt;
            left: 193pt;
            font-size: 12pt;
            font-weight: 700;
            line-height: 14.7pt;
        }

        .birthday {
            top: 339.8pt;
            left: 129pt;
            font-size: 12pt;
            line-height: 14.7pt;
        }

        .unit {
            top: 367.9pt;
            left: 161pt;
            width: 375pt;
            font-size: 12pt;
            line-height: 14.7pt;
        }

        /* Đơn vị dài: thu nhỏ chữ; rất dài thì cho xuống 2 dòng */
        .unit.medium {
            font-size: 10.5pt;
        }

        .unit.long {
            white-space: normal;
            font-size: 9.5pt;
            line-height: 11.5pt;
            top: 366.5pt;
        }
    </style>
</head>

<body>
    <img class="bg" src="{{ $imgBackground }}">
    <div class="field no">{{ $no }}</div>
    <div class="field name">{{ $name }}</div>
    <div class="field birthday">{{ $birthday }}</div>
    <div class="field unit {{ mb_strlen($unit) > 75 ? 'long' : (mb_strlen($unit) > 55 ? 'medium' : '') }}">{{ $unit }}</div>
</body>

</html>
