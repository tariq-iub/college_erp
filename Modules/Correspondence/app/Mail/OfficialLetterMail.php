<?php
namespace Modules\Correspondence\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Storage;
use Modules\Correspondence\Models\OfficialLetter;

class OfficialLetterMail extends Mailable
{
    public function __construct(public OfficialLetter $letter, public string $coverMessage, public string $mailSubject, public ?string $pdfBytes, public bool $includeEnclosures) {}

    public function build(): self
    {
        $mail = $this->subject($this->mailSubject)->view('correspondence::mail', ['messageText' => $this->coverMessage]);
        if ($this->letter->source_type === 'attached' && $this->letter->attachedLetter) {
            $attachment = $this->letter->attachedLetter;
            $mail->attachData(Storage::disk('local')->get($attachment->path), $attachment->original_name, ['mime' => $attachment->mime_type]);
        } elseif ($this->pdfBytes !== null) $mail->attachData($this->pdfBytes, 'Official-Letter.pdf', ['mime' => 'application/pdf']);
        if ($this->includeEnclosures) foreach ($this->letter->enclosures as $attachment) {
            $mail->attachData(Storage::disk('local')->get($attachment->path), $attachment->original_name, ['mime' => $attachment->mime_type]);
        }
        return $mail;
    }
}
