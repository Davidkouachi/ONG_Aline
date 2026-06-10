<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Models\Parametre;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class PublicationService
{

    public function insertUp(
        array $data,
        ?UploadedFile $image = null,
        ?string $uid = null,
        ?string $uid_new = null
    ): array {

        DB::beginTransaction();

        try {

            $isUpdate = !is_null($uid);

            // 🔹 Nettoyage prix
            $prix = 0;

            if (!empty($data['prix'])) {

                $prix = (int) str_replace(
                    '.',
                    '',
                    $data['prix']
                );
            }

            $pubId = null;

            // 🔹 Payload activité
            $pubPayload = [

                'titre' => $data['titre'],

                'lieu' => $data['lieu'] ?? null,

                'type_id' => $data['type_id'],

                'date_debut' => $data['date1'] ?? null,
                'date_fin' => $data['date2'] ?? null,

                'inscrit_ligne' => $data['inscrit_ligne'],
                'formulaire' => $data['formulaire'],
                'gratuit' => $data['gratuit'],

                'url_inscription' => $data['url_inscription'] ?? null,

                'prix' => $prix,

                'afficher_public' => $data['afficher_public'],

                'updated_at' => now(),
            ];

            // 🔹 INSERT / UPDATE
            if ($isUpdate) {

                $activite = DB::table('publications')
                    ->where('uid', $uid)
                    ->first();

                if (!$activite) {

                    DB::rollBack();
                    return [
                        'success' => false,
                        'msg' => 'Mise à jour impossible, car la publication est introuvable dans la base de données'
                    ];
                }

                if ($image) {

                    if ($activite->image) {
                        Storage::disk('public')->delete($activite->image);
                    }

                    $resolvedUid = $uid ?? $uid_new;

                    // ✅ Dossier selon le type et l'uid
                    $folder = match ($data['type_id']) {
                        1 => 'images/publication/activites/'.$resolvedUid,
                        2 => 'images/publication/conseils/'.$resolvedUid,
                        default => 'images/publication/'.$resolvedUid
                    };

                    $extension = $image->getClientOriginalExtension();

                    $filename = time() . '_'
                        . md5($image->getClientOriginalName())
                        . '.'
                        . $extension;

                    $pubPayload['image'] = $image->storeAs(
                        $folder,
                        $filename,
                        'public'
                    );
                }

                DB::table('publications')
                    ->where('uid', $uid)
                    ->update($pubPayload);

                $pubId = $activite->id;

                // 🔥 Supprimer anciens blocs items
                $blockIds = DB::table('publication_blocks')
                    ->where('publication_id', $pubId)
                    ->pluck('id');

                DB::table('publication_block_items')
                    ->whereIn('block_id', $blockIds)
                    ->delete();

                // 🔥 Supprimer anciens blocs
                DB::table('publication_blocks')
                    ->where('publication_id', $pubId)
                    ->delete();

                // 🔥 Supprimer anciens blocs
                DB::table('publication_paiements')
                    ->where('publication_id', $pubId)
                    ->delete();

            } else {

                if (!$image) {

                    DB::rollBack();
                    return [
                        'success' => false,
                        'msg' => 'Image obligatoire'
                    ];
                }

                $extension = $image->getClientOriginalExtension();
                $filename = time() . '_' . md5($image->getClientOriginalName()) . '.' . $extension;

                $pubPayload['image'] = $image->storeAs('images/publication', $filename, 'public');

                $pubPayload['uid'] = $uid_new;
                $pubPayload['created_at'] = now();

                $pubId = DB::table('publications')
                    ->insertGetId($pubPayload);
            }

            if (!$pubId) {
                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => 'Un probléme est survenu lors de la vérification des données, veuillez réessayer'
                ];
            }

            // 🔹 INSERT BLOCKS
            foreach ($data['contenu'] as $index => $block) {

                $blockPayload = [
                    'publication_id' => $pubId,
                    'type' => $block['type'],
                    'contenu' => $block['content'] ?? null,
                    'ordre' => $index + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $blockId = DB::table('publication_blocks')
                    ->insertGetId($blockPayload);

                // 🔹 LIST ITEMS
                if ($block['type'] === 'list') {

                    foreach (($block['items'] ?? []) as $i => $item) {

                        DB::table('publication_block_items')
                            ->insert([
                                'block_id' => $blockId,
                                'contenu' => $item,
                                'ordre' => $i + 1,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                    }
                }
            }

            // 🔹 Paiements
            if (!$data['gratuit'] && !empty($data['paiement_id'])) {

                foreach ($data['paiement_id'] as $paiementId) {

                     Log::info('insert paiement', [
                        'pub' => $pubId,
                        'paiement' => $paiementId
                    ]);

                    DB::table('publication_paiements')
                        ->insert([

                            'publication_id' => $pubId,

                            'paiement_id' => (int) $paiementId,

                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                }
            }

            DB::commit();

            return [
                'success' => true,
                'action' => $isUpdate
                    ? 'update'
                    : 'insert',
                'id' => $pubId
            ];

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error($e->getMessage());

            throw $e;
        }
    }

    public function upStatut($uid = null, int $statut = null): array
    {
        DB::beginTransaction();

        try {

            // ✅ Vérification des paramètres
            if ($uid === null || $statut === null) {
                
                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => 'Paramètres invalides'
                ];
            }

            // 🔍 Vérification existence
            $rech = DB::table('publications')
                        ->where('uid', $uid)
                        ->select('id')
                        ->first();

            if (!$rech) {
                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => 'Publictaion introuvable'
                ];
            }

            // ---------------- Données communes
            $payload = [
                'afficher_public' => $statut,
                'updated_at' => now(),
            ];

            // ---------------- UPDATE
            DB::table('publications')
                ->where('uid', $uid)
                ->update($payload);

            DB::commit(); // ✅ Commit manuel ici

            return [
                'success' => true,
                'id'      => $rech->id
            ];

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw $e; // relance l'exception
        }
    }

    public function insertImg(array $images, ?string $uid = null): array
    {

        DB::beginTransaction();

        try {

            $activite = DB::table('publications')
                ->where('uid', $uid)
                ->first();

            if (!$activite) {

                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => 'la publication est introuvable dans la base de données'
                ];
            }

            if ($images) {

                foreach ($images as $image) {

                    // ✅ Dossier selon le type et l'uid
                    $folder = match ($activite->type_id) {
                        1 => 'images/publication/activites/'.$uid,
                        2 => 'images/publication/conseils/'.$uid,
                        default => 'images/publication/'.$uid
                    };

                    $extension = $image->getClientOriginalExtension();

                    $filename = time() . '_'
                        . md5($image->getClientOriginalName())
                        . '.'
                        . $extension;

                    $path = $image->storeAs(
                        $folder,
                        $filename,
                        'public'
                    );

                    DB::table('publication_imgs')
                    ->insert([
                        'publication_id' => $activite->id,
                        'image' => $path,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();

            return [
                'success' => true,
                'id' => $activite->id
            ];

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error($e->getMessage());

            throw $e;
        }
    }

    public function delete(?string $uid = null): array
    {
        DB::beginTransaction();

        try {

            // ✅ Vérification des paramètres
            if ($uid === null) {
                
                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => 'Paramètres invalides'
                ];
            }

            // 🔍 Vérification existence
            $rech = DB::table('publications')
                        ->where('uid', $uid)
                        ->select('id','titre')
                        ->first();

            if (!$rech) {
                DB::rollBack();
                return [
                    'success' => false,
                    'msg' => 'Publictaion introuvable'
                ];
            }

            $pubId = $rech->id;
            $pubTitre = $rech->titre;

            // 🔥 Supprimer anciens blocs items
            $blockIds = DB::table('publication_blocks')
                ->where('publication_id', $pubId)
                ->pluck('id');

            // ---------------- Données

            DB::table('publication_block_items')
                ->whereIn('block_id', $blockIds)
                ->delete();

            // 🔥 Supprimer anciens blocs
            DB::table('publication_blocks')
                ->where('publication_id', $pubId)
                ->delete();

            // 🔥 Supprimer anciens blocs
            DB::table('publication_paiements')
                ->where('publication_id', $pubId)
                ->delete();

            DB::table('publications')
                ->where('uid', $uid)
                ->delete();

            DB::commit(); // ✅ Commit manuel ici

            return [
                'success' => true,
                'id'      => $pubId,
                'titre'   => $pubTitre
            ];

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw $e; // relance l'exception
        }
    }

    public function deleteImg(array $data, ?string $uid = null): array
    {
        DB::beginTransaction();

        try {

            // ✅ Vérification des paramètres
            if (empty($data['ids'])) {
                DB::rollBack();

                return [
                    'success' => false,
                    'msg' => 'Paramètres invalides'
                ];
            }

            $activite = DB::table('publications')
                ->where('uid', $uid)
                ->first();

            if (!$activite) {
                DB::rollBack();
                
                return [
                    'success' => false,
                    'msg' => 'Publication introuvable'
                ];
            }

            $ids = $data['ids'];

            $images = DB::table('publication_imgs')
                ->whereIn('id', $ids)
                ->get();

            foreach ($images as $img) {
                Storage::disk('public')->delete($img->image);
            }

            DB::table('publication_imgs')
                ->whereIn('id', $ids)
                ->delete();

            DB::commit(); // ✅ Commit manuel ici

            return [
                'success' => true,
                'id' => $activite->id
            ];

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw $e; // relance l'exception
        }
    }

    public function deleteImages(Request $request)
    {
        $ids = $request->ids;

        $images = DB::table('publication_imgs')
            ->whereIn('id', $ids)
            ->get();

        foreach ($images as $img) {
            Storage::delete('public/' . $img->image);
        }

        DB::table('publication_imgs')
            ->whereIn('id', $ids)
            ->delete();

        return response()->json([
            'success' => true
        ]);
    }

}
