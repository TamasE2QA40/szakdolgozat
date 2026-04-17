<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        @page {
            margin: 40px 40px 120px 40px; 
        }

        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            margin: 0;
            padding: 0;
        }

        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }


        footer {
            position: fixed; 
            bottom: -100px;
            left: 0px; 
            right: 0px;
            height: 100px; 
        }


        .col-left { float: left; width: 50%; }
        .col-right { float: right; width: 50%; text-align: right; }

        .box { border: 1px solid #ddd; padding: 10px; margin-top: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .right { text-align: right; }

        .signature-block { width: 50%; float: left; text-align: center; margin-bottom: 25px; }
        .date-left { width: 50%; float: left; color: #666; }
        .date-right { width: 50%; float: right; color: #666; text-align: right; }
    </style>
</head>
<body>


    <main>
        <div class="clearfix">
            <div class="col-left">
                <h2>Számla</h2>
                <div>Számlaszám: <strong>{{ $invoice->invoice_number }}</strong></div>
            </div>
            <div class="col-right">
                <br> <strong>{{ $seller['name'] }}</strong><br>
                {{ $seller['address'] }}<br>
                Adószám: {{ $seller['tax_number'] }}
            </div>
        </div>

        <div class="box">
            <strong>Ügyfél</strong><br>
            Név: {{ $job->customer->name }}<br>
            Email: {{ $job->customer->email }}<br>
            Telefon: {{ $job->customer->phone }}<br>
        </div>

        <div class="box">
            <strong>Jármű</strong><br>
            Rendszám: {{ $job->vehicle->number_plate ?? '-' }}<br>
            {{ $job->vehicle->make ?? '' }} {{ $job->vehicle->model ?? '' }}<br>
            Futásteljesítmény: {{ $job->mileage }} Km           
        </div>

        <table>
            <tbody>
                <tr>
                    <th>Leírás</th>
                    <td>{{ $job->work_description }}</td>
                </tr>
                <tr>
                    <th class="right">Összeg (Ft)</th>
                    <td class="right">{{ number_format($job->total_amount, 0, ',', ' ') }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th class="right">Végösszeg</th>
                    <th class="right">{{ number_format($job->total_amount, 0, ',', ' ') }} Ft</th>
                </tr>
            </tfoot>
        </table>
    </main>
    
    <footer>
        <div class="clearfix">
            <div class="signature-block">
                _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ <br>
                Ügyfél
            </div>
            <div class="signature-block">
                _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ <br>
                Partner
            </div>
        </div>

        <div class="clearfix">
            <div class="date-left">
                Munkavégzés dátuma: {{ optional($job->closed_at)->format('Y-m-d') ?? '-' }}
            </div>
            <div class="date-right">
                Kiállítva: {{ $invoice->issued_at->format('Y-m-d H:i') }}
            </div>
        </div>
    </footer>

</body>
</html>