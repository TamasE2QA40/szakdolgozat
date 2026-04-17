<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
     public function createOrDownload(Request $request, Job $job)
    {

        abort_unless($job->customer_id === auth()->id(), 403);


        if (!in_array($job->status, ['ready', 'closed'], true)) {
            return back()->with('error', 'Invoice is avaliable when job is ready or closed.');
        }

        if (!$job->total_amount || !$job->work_description || !$job->mileage) {
            return back()->with('error', 'Invoice is avaliable when work description, mileage and total amount are filled.');
        }

        $job->load(['vehicle', 'customer', 'mechanic']);

        
        $invoice = Invoice::firstOrCreate(
            ['job_id' => $job->id],
            [    
                'job_id' => $job->id,
                'invoice_number' => $this->nextInvoiceNumber(),
                'issued_at' => now(),
                'total_amount' => $job->total_amount,
                
                'customer_name' => $job->customer->name,
                'customer_email' => $job->customer->email,
                'customer_phone' => $job->customer->phone,
                'vehicle_number_plate' => $job->vehicle?->number_plate,
                'work_description_snapshot' => $job->work_description,
                'mileage_snapshot' => $job->mileage,

            ] 
        );

        $data = [
            'job' => $job,
            'invoice' => $invoice,
            'seller' => [
                'name' => config('company.name', 'Autoszerviz Kft.'),
                'address' => config('company.address', '9700 Szombathely, Szakdoga utca 1.'),
                'tax_number' => config('company.tax_number', '24646424666'),
                'phone_number' => config('company.phone_number', '+36902454455'),
            ],
        ];

        $pdf = Pdf::loadView('pdf.invoice', $data);

        $filename = "invoice_{$invoice->invoice_number}.pdf";
        return $pdf->download($filename);
    }

    private function nextInvoiceNumber(): string
    {
        $year = now()->year;

        $count = Invoice::whereYear('issued_at', $year)->count() + 1;

        return $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
