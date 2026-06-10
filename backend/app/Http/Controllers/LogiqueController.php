<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\URL;

use Carbon\Carbon;

use App\Services\HistoriqueService;
use App\Services\CodeService;

use App\Services\MailService;

class LogiqueController extends Controller
{

    protected $historiqueService;
    protected $codeService;
    protected $mailService;

    public function __construct(
        HistoriqueService $historiqueService,
        CodeService $codeService,
        MailService $mailService,
    )
    {
        $this->historiqueService = $historiqueService;
        $this->codeService = $codeService;
        $this->mailService = $mailService;
    }

    private function formatRdvDateTime($date, $heure = null)
    {
        // 🔥 Si on reçoit une seule valeur (date + heure)
        if ($heure === null) {
            $dateTime = Carbon::parse($date);
        } else {
            $dateTime = Carbon::parse($date . ' ' . $heure);
        }

        // 📅 format date FR
        $formattedDate = $dateTime
            ->locale('fr')
            ->translatedFormat('l d F Y');

        // ⏰ format heure
        $formattedHeure = $dateTime->format('H\hi');

        return [
            'date'  => ucfirst($formattedDate),
            'heure' => $formattedHeure,
        ];
    }

    // ------------------------------------------------------------

    public function contactNous(Request $request)
    {
        Log::info($request->all());

        $rules = [
            'name'    => 'required|string|max:100',
            'phone'   => 'required|string|max:20',
            'email'   => 'nullable|email|max:100',
            'message' => 'required|string|max:1000',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'warning',
                'title' => 'Attention',
                'msg' => 'Formulaire non valide'
            ], 422);
        }

        $uid = $this->codeService->generateUid(
            table: 'message_clients',
        );

        DB::beginTransaction();

        try {

            $payload = [
                'uid'        => $uid,
                'nom'        => $request->name,
                'contact'    => $request->phone,
                'email'      => $request->email,
                'message'    => $request->message,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $insertID = DB::table('message_clients')->insertGetId($payload);

            if (!$insertID) {
                DB::rollBack();

                return response()->json([
                    'status' => 'warning',
                    'title' => 'Attention',
                    'msg' => 'Erreur lors de l’enregistrement'
                ], 202);
            }

            DB::commit();

            // historique
            $this->historiqueService->log(
                'insert',
                'message_clients',
                $insertID,
                'nouveau message recu'
            );

            if ($request->email) {
            
                $body = $this->buildContactMailBody($request);

                $mailResult = $this->mailService->send(
                    "Confirmation",
                    $body
                );

                if ($mailResult['success']) {

                    return response()->json([
                        'status' => 'success',
                        'title' => 'Succès',
                        'msg' => 'Message envoyé avec succès'
                    ]);

                } 
                // else {

                //     return response()->json([
                //         'status' => 'info',
                //         'title' => 'Information',
                //         'msg' => 'Message enregistré mais email non envoyé'
                //     ]);
                // }
            } 

            return response()->json([
                'status' => 'success',
                'title' => 'Succès',
                'msg' => 'Message envoyé avec succès'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'title' => 'Erreur',
                'msg' => $e->getMessage()
            ], 500);
        }
    }

    private function buildContactMailBody($request)
    {
        return "
        <!-- CONTENT -->
        <div style='padding:25px; text-align:center;'>

            <div style='margin-bottom:20px;'>
                <div style='font-size:30px;'>
                    🎉
                </div>
            </div>

            <h2 style='color:#16a34a; margin-bottom:10px;'>
                Message envoyé avec succès
            </h2>

            <p style='color:#555; font-size:14px; line-height:1.6; max-width:400px; margin:auto;'>
                Bonjour <strong>" . e($request->name) . "</strong>,<br><br>
                Nous avons bien reçu votre message.
                Notre équipe vous répondra dans les plus brefs délais.
            </p>

            <hr style='margin:25px 0; border:none; border-top:1px solid #eee;'>

            <p style='font-size:12px; color:#999;'>
                Merci pour votre confiance 🙏
            </p>

        </div>
        ";
    }

    // ------------------------------------------------------------

    public function prendreRDV(Request $request)
    {
        Log::info($request->all());

        $rules = [
            'name'    => 'required|string|max:100',
            'phone'   => 'required|string|max:20',
            'email'   => 'nullable|email|max:100',
            'date_rdv'  => 'required|date|after_or_equal:today',
            'heure_rdv' => 'required|date_format:H:i',
            'motif'   => 'required|string|max:1000',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'warning',
                'title' => 'Attention',
                'msg' => 'Formulaire non valide'
            ], 422);
        }

        $uid = $this->codeService->generateUid(
            table: 'rdv_clients',
        );

        DB::beginTransaction();

        try {

            $payload = [
                'uid'        => $uid,
                'nom'        => $request->name,
                'contact'    => $request->phone,
                'email'      => $request->email,
                'motif'      => $request->motif,
                'date_rdv'   => $request->date_rdv,
                'heure_rdv'  => $request->heure_rdv,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $insertID = DB::table('rdv_clients')->insertGetId($payload);

            if (!$insertID) {
                DB::rollBack();

                return response()->json([
                    'status' => 'warning',
                    'title' => 'Attention',
                    'msg' => 'Erreur lors de l’enregistrement'
                ], 202);
            }

            DB::commit();

            // historique
            $this->historiqueService->log(
                'insert',
                'rdv_clients',
                $insertID,
                'nouvelle demande de Rendez-vous'
            );

            if ($request->email) {
            
                $body = $this->buildRDVMailBody($request);

                $mailResult = $this->mailService->send(
                    "Confirmation",
                    $body
                );

                if ($mailResult['success']) {

                    return response()->json([
                        'status' => 'success',
                        'title' => 'Succès',
                        'msg' => 'Message envoyé avec succès'
                    ]);

                }
            } 

            return response()->json([
                'status' => 'success',
                'title' => 'Succès',
                'msg' => 'Message envoyé avec succès'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'title' => 'Erreur',
                'msg' => $e->getMessage()
            ], 500);
        }
    }

    private function buildRDVMailBody($request)
    {
        $rdv = $this->formatRdvDateTime(
            $request->date_rdv,
            $request->heure_rdv
        );

        return "
        <!-- CONTENT -->
        <div style='padding:25px; text-align:center;'>

            <div style='margin-bottom:20px;'>
                <div style='font-size:30px;'>
                    📅
                </div>
            </div>

            <h2 style='color:#b61e1b; margin-bottom:10px;'>
                Demande de rendez-vous reçue
            </h2>

            <p style='color:#000; font-size:14px; margin-bottom:15px;'>
                <strong>Date :</strong> {$rdv['date']}<br>
                <strong>Heure :</strong> {$rdv['heure']}
            </p>

            <p style='color:#555; font-size:14px; line-height:1.6; max-width:420px; margin:auto;'>
                Bonjour <strong>" . e($request->name) . "</strong>,<br><br>

                Nous avons bien reçu votre demande de rendez-vous.<br>

                Notre équipe est en train d'étudier
                <strong>notre disponibilité</strong>
                et vous serez informé
                <strong>dans les plus brefs délais</strong>
                de la confirmation ou non de votre rendez-vous.

                <br><br>

                Nous vous remercions pour votre confiance.
            </p>

            <hr style='margin:25px 0; border:none; border-top:1px solid #eee;'>

            <p style='font-size:12px; color:#999;'>
                ⏳ Merci de patienter, nous revenons vers vous très rapidement.
            </p>

        </div>
        ";
    }
}
