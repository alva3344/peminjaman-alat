<?php

namespace App\Mail;

use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class BuktiPelunasanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $peminjaman;

    public function __construct(Peminjaman $peminjaman)
    {
        $this->peminjaman = $peminjaman->load(['user', 'pengembalian.items.buku']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bukti Pelunasan Denda - ' . $this->peminjaman->kode_peminjaman,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.bukti_pelunasan',
            with: [
                'peminjaman' => $this->peminjaman,
            ],
        );
    }

    public function attachments(): array
    {
        $pdf = Pdf::loadView('emails.bukti_pelunasan', [
            'peminjaman' => $this->peminjaman
        ]);

        return [
            Attachment::fromData(fn () => $pdf->output(), 'bukti-pelunasan-' . $this->peminjaman->kode_peminjaman . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}