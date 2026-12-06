<?php

namespace App\Mail;

use App\Models\LkcleanOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LkcleanInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public LkcleanOrder $order;

    public function __construct(LkcleanOrder $order)
    {
        $this->order = $order;
    }

    public function envelope(): Envelope
    {
        $statusText = $this->order->payment_status === 'success'
            ? 'Invoice Lunas LKClean'
            : 'Tagihan Pembayaran LKClean (QRIS)';

        return new Envelope(
            from: new \Illuminate\Mail\Mailables\Address('sales@lktech.online', 'LKClean - LKTech'),
            cc: [new \Illuminate\Mail\Mailables\Address('sales@lktech.online')],
            subject: $statusText . ' - #' . $this->order->order_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.lkclean_invoice',
        );
    }

    public function attachments(): array
    {
        $pdf = Pdf::loadView('pages.lkclean-invoice', [
            'order' => $this->order,
        ]);
        $pdf->setPaper('A4', 'portrait');
        $filename = 'Invoice-LKClean-' . $this->order->order_code . '.pdf';

        return [
            Attachment::fromData(fn () => $pdf->output(), $filename)
                ->withMime('application/pdf'),
        ];
    }
}
