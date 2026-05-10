<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>

        @page {
            size: 210mm 173mm;
            /* margin: 3mm; */
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #ffffff;
            font-family: Arial, sans-serif;
        }

    </style>
</head>
<body>
    <div style="text-align: center; margin-top: 40mm;">
        <img 
            src="data:image/png;base64,{{ $image }}" 
            style="width: 120mm; height: auto;"
        >

        <div style="margin-top: 10mm; font-size: 20px; letter-spacing: 2px;">
            {{ $barcode }}
        </div>
    </div>
</body>
</html>