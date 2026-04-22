<?php
// app/Mail/ResourceContactMail.php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\IpResource;

class ResourceContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $content;
 
    public function __construct($content)
    {
        $this->content =  $content;
      
    }

    public function build()
    {
        return $this->subject('Internet Resource Inquiry')
                    ->markdown('mail.resource-contact-mail')
                      ->with([
                        'content' => $this->content,
                    ]);
    }
}