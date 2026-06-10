<?php

namespace App\Services;

use App\Models\Parametre;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService
{

    public function send(
        ?string $titre = null,
        ?string $message = null,
    ): array
    {
        try {

            $mail = new PHPMailer(true);

            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->isSMTP();

            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'notificationMail2000@gmail.com';
            $mail->Password = 'trav mpmj shqj nyhl';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('notificationMail2000@gmail.com', 'NERO SPORT MANAGEMENT');

            $recipients = [
                'davidkouachi01@gmail.com',
            ];

            foreach ($recipients as $recipient) {
                $mail->addAddress($recipient);
            }

            $mail->Subject = $titre;
            // $mail->Body = $message;
            $mail->Body = $this->buildTemplate($message);
            $mail->AltBody = strip_tags($message);

            $mail->send();

            return [
                'success' => true,
                'message' => 'Email envoyé avec succès'
            ];

        } catch (Exception $e) {

            Log::error('Erreur envoi mail', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Erreur lors de l’envoi'
            ];
        }
    }

    private function buildTemplate(string $content): string
    {
        $phones = '';
        $adresse = configSite('config')->adresse1;

        foreach (configSite('tels') as $tel) {

            $phones .= "
                    ({$tel->code}) {$tel->libelle}
            ";
        }

        return "
        <div style='font-family:Arial,sans-serif; background:#f5f5f5; padding:0px; border-radius:8px;'>

            <div style='max-width:600px; margin:auto; background:#ffffff; border-radius:8px; border:1px solid #b61e1b; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.08);'>
                
                <!-- HEADER -->
                <div style='background:#b61e1b; padding:18px; text-align:center;'>
                    <p style='margin:0; line-height:1.5; width:auto; color: white;'>
                        <strong>NERO SPORT MANAGEMENT</strong>
                    </p>
                </div>

                {$content}

                <!-- FOOTER -->
                <div style='background:#000; padding:18px; text-align:center; color:#fff; font-size:12px;'>

                    <p style='margin:0; opacity:0.8;'>
                        Ceci est un message automatique envoyé depuis votre site.
                    </p>

                    <p style='margin:12px 0; line-height:1.5;'>
                        <strong style='color:#b61e1b;'>Nero Sport Management</strong><br>
                        <span style='color:#ccc;'>
                            {$adresse}
                        </span>
                        <br>
                        <span style='color:#ccc;'>
                            {$phones}
                        </span>
                    </p>

                </div>

            </div>

        </div>
        ";
    }

}