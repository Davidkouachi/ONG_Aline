<?php

namespace App\Services;

use App\Models\Parametre;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class LotissementService
{

    public function insertUpdate(
        array $data, 
        ?string $uid = null, 
        ?string $uid_new = null, 
        ?int $entreprise_id = null
    ): array
    {
        DB::beginTransaction();

        try {
            $isUpdate = !is_null($uid);

            // 1️⃣ Payload du lotissement
            $payload = [
                'nom'                   => $data['nom'],
                'localisation'          => $data['localisation'],
                'superficie'            => $data['superficie'],
                'description'           => $data['desc'],
                'statut_lotissement_id' => $data['statut_id'],
                'entreprise_id'         => $entreprise_id,
                'updated_at'            => now(),
            ];

            // 2️⃣ Recherche du lotissement si update
            $lotissementId = null;

            if ($isUpdate) {

                $lotissement = DB::table('lotissements')
                    ->where('uid', $uid)
                    ->select('id')
                    ->first();

                if (!$lotissement) {
                    DB::rollBack();
                    return [
                        'success' => false,
                        'msg' => "Lotissement introuvable"
                    ];
                }
                
                $lotissementId = $lotissement->id;

                // 3️⃣ Vérifier superficie totale des ilots
                $superficieParcelles = DB::table('ilots')
                    ->where('lotissement_id', $lotissementId)
                    ->sum('superficie');

                if ($superficieParcelles > $data['superficie']) {

                    DB::rollBack();
                    return [
                        'success' => false,
                        'msg' => "La superficie totale des ilots ({$superficieParcelles} m²) dépasse celle du lotissement ({$data['superficie']} m²)"
                    ];
                }

                Log::info('ok');

                // 4️⃣ Update lotissement
                DB::table('lotissements')
                    ->where('uid', $uid)
                    ->update($payload);

            } else {
                // Insertion
                $payload['uid'] = $uid_new;
                $payload['created_at'] = now();
                $lotissementId = DB::table('lotissements')->insertGetId($payload);
            }

            DB::commit();

            return [
                'success' => true,
                'action'  => $isUpdate ? 'update' : 'insert',
                'id'      => $lotissementId
            ];

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw $e;
        }
    }

    // ------------------------------------------------------------

    public function insertUpdateilot(
        array $data, 
        ?string $uid = null, 
        ?string $uid_new = null,
        ?int $lotissement_id = null,
    ): array
    {
        DB::beginTransaction();

        try {

            $isUpdate = !is_null($uid);

            // 🔎 Vérification doublon
            $duplicate = DB::table('ilots')
                ->where('numero', $data['numero'])
                ->where('lotissement_id', $lotissement_id)
                ->when($isUpdate, fn ($q) => $q->where('uid', '!=', $uid))
                ->first();

            if ($duplicate) {
                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => 'Ce numéro appartient déjà à un ilot'
                ];
            }

            // 🔎 Validation coordonnées
            if (!isset($data['coordonnees']) || count($data['coordonnees']) != 4) {
                
                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => "l'ilot doit avoir 4 points"
                ];
            }

            // 🔎 Validation superficie
            if (!isset($data['superficie']) || $data['superficie'] <= 0) {

                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => "Superficie invalide"
                ];
            }

            $newSuperficie = (float) $data['superficie'];

            // 🔎 Récupérer le lotissement
            $lotissement = DB::table('lotissements')
                ->where('id', $lotissement_id)
                ->select('superficie')
                ->first();

            if (!$lotissement) {

                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => "Lotissement introuvable"
                ];
            }

            $superficieLotissement = (float) $lotissement->superficie;

            // 🔎 Somme actuelle des ilots
            $totalIlots = DB::table('ilots')
                ->where('lotissement_id', $lotissement_id)
                ->when($isUpdate, fn ($q) => $q->where('uid', '!=', $uid))
                ->sum('superficie');

            // 🔎 Total après opération
            $totalApres = $totalIlots + $newSuperficie;

            // 🔎 Sécurité arrondi
            $totalApres = round($totalApres, 2);
            $superficieLotissement = round($superficieLotissement, 2);

            if ($totalApres > $superficieLotissement) {
                DB::rollBack();

                return [
                    'success' => false,
                    'msg' => "La superficie totale des ilots ($totalApres m²) dépasse celle du lotissement ($superficieLotissement m²)",
                    'data' => [
                        'total_ilots' => $totalApres,
                        'superficie_lotissement' => $superficieLotissement,
                        'reste' => $superficieLotissement - $totalApres
                    ]
                ];
            }

            // 🔎 Format coordonnées
            $coordonnees = collect($data['coordonnees'])
                ->map(fn($p) => [
                    'lat' => (float) $p['lat'],
                    'lng' => (float) $p['lng'],
                ])
                ->toArray();

            // 🔎 Payload
            $payload = [
                'numero'          => $data['numero'],
                'superficie'      => $newSuperficie,
                'lotissement_id'  => $lotissement_id,
                'coordonnees'     => json_encode($coordonnees),
                'updated_at'      => now(),
            ];

            // 🔎 Insert / Update
            if ($isUpdate) {

                $rechUpdate = DB::table('ilots')
                    ->where('uid', $uid)
                    ->select('id')
                    ->first();

                if (!$rechUpdate) {

                    DB::rollBack();
                    return [
                        'success' => false,
                        'msg' => "ilot introuvable"
                    ];
                }

                $tableId = $rechUpdate->id;

                DB::table('ilots')
                    ->where('uid', $uid)
                    ->update($payload);

            } else {

                $payload['uid'] = $uid_new;
                $payload['created_at'] = now();

                $tableId = DB::table('ilots')
                    ->insertGetId($payload);
            }

            DB::commit();

            return [
                'success' => true,
                'action'  => $isUpdate ? 'update' : 'insert',
                'id'      => $tableId,
                'data' => [
                    'total_ilots' => $totalApres,
                    'superficie_lotissement' => $superficieLotissement,
                    'reste' => $superficieLotissement - $totalApres
                ]
            ];

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw $e;
        }
    }

    // ------------------------------------------------------------

    public function insertUpdatelot(
        array $data, 
        ?string $uid = null, 
        ?string $uid_new = null,
        ?int $ilot_id = null,
    ): array
    {
        DB::beginTransaction();

        try {

            $isUpdate = !is_null($uid);

            // 🔎 Vérification doublon
            $duplicate = DB::table('lots')
                ->where('numero', $data['numero'])
                ->where('ilot_id', $ilot_id)
                ->when($isUpdate, fn ($q) => $q->where('uid', '!=', $uid))
                ->first();

            if ($duplicate) {
                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => 'Ce numéro appartient déjà à un lot'
                ];
            }

            // 🔎 Validation coordonnées
            if (!isset($data['coordonnees']) || count($data['coordonnees']) != 4) {
                
                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => "le lot doit avoir 4 points"
                ];
            }

            // 🔎 Validation superficie
            if (!isset($data['superficie']) || $data['superficie'] <= 0) {

                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => "Superficie invalide"
                ];
            }

            $newSuperficie = (float) $data['superficie'];

            // 🔎 Récupérer le lotissement
            $ilotData = DB::table('ilots')
                ->where('id', $ilot_id)
                ->select('superficie')
                ->first();

            if (!$ilotData) {

                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => "ilot introuvable"
                ];
            }

            $superficieiLot = (float) $ilotData->superficie;

            // 🔎 Somme actuelle des lots
            $totallots = DB::table('lots')
                ->where('ilot_id', $ilot_id)
                ->when($isUpdate, fn ($q) => $q->where('uid', '!=', $uid))
                ->sum('superficie');

            // 🔎 Total après opération
            $totalApres = $totallots + $newSuperficie;

            // 🔎 Sécurité arrondi
            $totalApres = round($totalApres, 2);
            $superficieiLot = round($superficieiLot, 2);

            if ($totalApres > $superficieiLot) {
                DB::rollBack();

                return [
                    'success' => false,
                    'msg' => "La superficie totale des lots ($totalApres m²) dépasse celle de sont ilot ($superficieiLot m²)",
                    'data' => [
                        'total_lots' => $totalApres,
                        'superficie_ilot' => $superficieiLot,
                        'reste' => $superficieiLot - $totalApres
                    ]
                ];
            }

            // 🔎 Format coordonnées
            $coordonnees = collect($data['coordonnees'])
                ->map(fn($p) => [
                    'lat' => (float) $p['lat'],
                    'lng' => (float) $p['lng'],
                ])
                ->toArray();

            // 🔎 Payload
            $payload = [
                'numero'          => $data['numero'],
                'statut'          => $data['statut'],
                'superficie'      => $newSuperficie,
                'ilot_id'         => $ilot_id,
                'coordonnees'     => json_encode($coordonnees),
                'updated_at'      => now(),
            ];

            // 🔎 Insert / Update
            if ($isUpdate) {

                $rechUpdate = DB::table('lots')
                    ->where('uid', $uid)
                    ->select('id')
                    ->first();

                if (!$rechUpdate) {

                    DB::rollBack();
                    return [
                        'success' => false,
                        'msg' => "lot introuvable"
                    ];
                }

                $tableId = $rechUpdate->id;

                DB::table('lots')
                    ->where('uid', $uid)
                    ->update($payload);

            } else {

                $payload['uid'] = $uid_new;
                $payload['created_at'] = now();

                $tableId = DB::table('lots')
                    ->insertGetId($payload);
            }

            DB::commit();

            return [
                'success' => true,
                'action'  => $isUpdate ? 'update' : 'insert',
                'id'      => $tableId,
                'data' => [
                    'total_lots' => $totalApres,
                    'superficie_ilot' => $superficieiLot,
                    'reste' => $superficieiLot - $totalApres
                ]
            ];

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw $e;
        }
    }

}
