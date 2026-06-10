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
use App\Services\PublicationService;

class PublicationController extends Controller
{
    protected $historiqueService;
    protected $codeService;
    protected $publicationService;

    public function __construct(
        HistoriqueService $historiqueService,
        CodeService $codeService,
        PublicationService $publicationService,
    )
    {
        $this->historiqueService = $historiqueService;
        $this->codeService = $codeService;
        $this->publicationService = $publicationService;
    }

    // Admin ----------------------------------------------------------

    public function insertUpPub(Request $request, $uid = null)
    {

        Log::info($request->all());
        Log::info($uid);

        $request->merge([

            'contenu' => json_decode(
                $request->contenu,
                true
            ),

            'inscrit_ligne' => (bool) $request->inscrit_ligne,
            'formulaire' => (bool) $request->formulaire,
            'gratuit' => (bool) $request->gratuit,
            'afficher_public' => (bool) $request->afficher_public,

            // 'type_id' => (int) $request->type_id,

            'prix' => !empty($request->prix)
                ? (float) str_replace('.', '', $request->prix)
                : 0,

            'date1' => $request->date1 === 'null'
                || $request->date1 === ''
                ? null
                : $request->date1,

            'date2' => $request->date2 === 'null'
                || $request->date2 === ''
                ? null
                : $request->date2,

        ]);

        $rules = [

            'titre' => 'required|string|max:255',

            'lieu' => 'nullable|string|max:255',

            'type_id' => 'required|integer',

            'date1' => 'nullable|date',
            'date2' => 'nullable|date',

            'inscrit_ligne' => 'required|boolean',
            'formulaire' => 'required|boolean',
            'gratuit' => 'required|boolean',

            'url_inscription' => 'nullable|string|max:255',

            'prix' => 'nullable|numeric|min:0',

            'afficher_public' => 'required|boolean',

            'contenu' => 'required|array|min:1',

            'contenu.*.id' => 'required',
            'contenu.*.type' => 'required|string',
            'contenu.*.content' => 'nullable|string',
            'contenu.*.items' => 'nullable|array',
            'contenu.*.items.*' => 'nullable|string',

            'paiement_id' => 'nullable|array',
            'paiement_id.*' => 'integer',

            'image' => [
                $uid ? 'nullable' : 'required_if:type_id,1',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:1024'
            ],

        ];

        $validator = Validator::make(
            $request->all(),
            $rules
        );

        if ($validator->fails()) {
            Log::info($validator->errors()->toArray());
            return response()->json([
                'info' => true,
                'msg' => 'Formulaire non valide',
                'errors' => $validator->errors()->toArray()
            ], 201);
        }

        $uid_new = null;

        if ($uid === null || $uid === '') {

            $uid_new = $this->codeService->generateUid(
                table: 'publications',
            );
        }

        try {

            Log::info('envoie au service');

            $result = $this->publicationService
                ->insertUp(
                    $validator->validated(),
                    $request->file('image'),
                    $uid,
                    $uid_new,
                );

            Log::info('retour du service');

            if (!$result['success']) {
                return response()->json([
                    'info' => true,
                    'msg' => $result['msg']
                ], 202);
            }

            // 🧾 Historique
            $this->historiqueService->log(
                $result['action'],
                'publications',
                $result['id'],
                $result['action'] === 'insert'
                    ? "Création d'une publication ({$request->titre})"
                    : "Mise à jour d'une publication ({$request->titre})"
            );

            $data = $this->getPubData($result['id']);

            return response()->json([
                'success' => true,
                'msg' => $result['action'] === 'insert'
                    ? 'Publication créé avec succès'
                    : 'Publication mis à jour avec succès',
                'data' => $data
            ], 200);

        } catch (ModelNotFoundException $e) {
            // 🔹 Ici on récupère le message exact
            return response()->json([
                'info' => true,
                'msg' => $e->getMessage()
            ], 202);

        } catch (\Throwable $e) {

            return response()->json([
                'error' => true,
                'msg' => $e->getMessage() // renvoie le message exact
            ], 500);
        }
    }

    public function insertImgPub(Request $request, $uid = null)
    {

        Log::info($request->all());
        Log::info($request->file('images'));
        Log::info($uid);

        $rules = [
            'images' => ['required', 'array'],
            'images.*' => [
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:2048'
            ]
        ];

        $validator = Validator::make(
            $request->all(),
            $rules
        );

        if ($validator->fails()) {
            Log::info($validator->errors()->toArray());
            return response()->json([
                'info' => true,
                'msg' => 'Formulaire non valide',
                'errors' => $validator->errors()->toArray()
            ], 201);
        }

        if (empty($uid)) {
            return response()->json([
                'info' => true,
                'msg' => 'Paramètre invalide',
            ], 201);
        }

        if (!DB::table('publications')->where('uid', $uid)->exists()) {
            return response()->json([
                'info' => true,
                'msg' => 'Publication introuvable',
            ], 201);
        }

        try {

            Log::info('envoie au service');

            $result = $this->publicationService
                ->insertImg(
                    $request->file('images'),
                    $uid,
                );

            Log::info('retour du service');

            if (!$result['success']) {
                return response()->json([
                    'info' => true,
                    'msg' => $result['msg']
                ], 202);
            }

            // 🧾 Historique
            $this->historiqueService->log(
                'insert',
                'publication_imgs',
                $result['id'],
                "ajout d'image (uid : {$uid})"
            );

            $data = $this->getPubImg($result['id']);

            return response()->json([
                'success' => true,
                'msg' => 'image(s) ajouter',
                'data' => $data
            ], 200);

        } catch (ModelNotFoundException $e) {
            // 🔹 Ici on récupère le message exact
            return response()->json([
                'info' => true,
                'msg' => $e->getMessage()
            ], 202);

        } catch (\Throwable $e) {

            return response()->json([
                'error' => true,
                'msg' => $e->getMessage() // renvoie le message exact
            ], 500);
        }
    }

    public function getPubAll(Request $request)
    {
        $limit = $request->get('limit', 10);
        $page = $request->get('page', 1);

        $query = DB::table('publications')
            ->join('type_publications', 'type_publications.id', '=', 'publications.type_id')
            ->select(
                'publications.*',
                'type_publications.libelle as type'
            )
            ->orderBy('publications.created_at', 'desc');

        if ($request->filled('search')) {

            $terms = explode(' ', trim($request->search));

            $query->where(function ($q) use ($terms) {
                foreach ($terms as $term) {

                    $q->where(function ($sub) use ($term) {

                        $sub->where('publications.titre', 'like', "%{$term}%")
                            ->orWhere('publications.lieu', 'like', "%{$term}%")
                            ->orWhere('type_publications.libelle', 'like', "%{$term}%");
                    });
                }
            });
        }

        $data = $query->paginate($limit, ['*'], 'page', $page);

        $publications = collect($data->items())->map(function ($publication) {

            $galleries = DB::table('publication_imgs')
                ->where('publication_id', $publication->id)
                ->select('id','image')
                ->get()
                ->map(function ($img) {
                    return [
                        'id' => $img->id,
                        'image' => asset('storage/' . $img->image),
                    ];
                });

            $blocks = DB::table('publication_blocks')
                ->where('publication_id', $publication->id)
                ->orderBy('ordre', 'asc')
                ->get();

            foreach ($blocks as $block) {

                $block->items = [];

                if ($block->type === 'list') {

                    $block->items = DB::table('publication_block_items')
                        ->where('block_id', $block->id)
                        ->orderBy('ordre', 'asc')
                        ->get();
                }
            }

            $paiements = DB::table('publication_paiements')
                ->join(
                    'mode_paiements',
                    'publication_paiements.paiement_id',
                    '=',
                    'mode_paiements.id'
                )
                ->where('publication_paiements.publication_id', $publication->id)
                ->select(
                    'mode_paiements.id',
                    'mode_paiements.libelle'
                )
                ->get();

            $publication->imageLien = asset('storage/' . $publication->image);

            $publication->galleries = $galleries;
            $publication->blocks = $blocks;
            $publication->paiements = $paiements;

            return $publication;
        });

        return response()->json([
            'success' => true,
            'data' => $publications,
            'pagination' => [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total()
            ]
        ]);
    }

    public function up_pubStatut($uid = null, int $statut = null )
    {

        try {

            $result = $this->publicationService->upStatut(
                $uid,
                $statut
            );

            if (!$result['success']) {
                return response()->json([
                    'info' => true,
                    'msg' => $result['msg']
                ], 202);
            }

            // 🧾 Historique (non bloquant)
            $this->historiqueService->log(
                'update',
                'publications',
                $result['id'],
                $statut === 1
                    ? "Activation de la visibilité"
                    : "Desactivation de la visibilité"
            );

            return response()->json([
                'success' => true,
                'msg' => 'Opération éffectuée'
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'info' => true,
                'msg' => $e->getMessage(),
            ], 202);

        } catch (\Exception $e) {

            return response()->json([
                'error' => true,
                'msg' => 'Erreur serveur',
            ], 500);
        }
    }

    public function delete_pub($uid = null)
    {

        try {

            $result = $this->publicationService->delete(
                $uid
            );

            if (!$result['success']) {
                return response()->json([
                    'info' => true,
                    'msg' => $result['msg']
                ], 202);
            }

            // 🧾 Historique (non bloquant)
            $this->historiqueService->log(
                'delete',
                'publications',
                $result['id'],
                'suppression de la publictaion ('.$result['titre'].')'
            );

            return response()->json([
                'success' => true,
                'msg' => 'Opération éffectuée'
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'info' => true,
                'msg' => $e->getMessage(),
            ], 202);

        } catch (\Exception $e) {

            return response()->json([
                'error' => true,
                'msg' => 'Erreur serveur',
            ], 500);
        }
    }

    public function delete_pubImg(Request $request, $uid = null)
    {

        Log::info($request->all());
        Log::info($uid);

        $rules = [

            'ids' => 'required|array|min:1',
        ];

        $validator = Validator::make(
            $request->all(),
            $rules
        );

        if ($validator->fails()) {
            Log::info('erreur');
            Log::info($validator->errors()->toArray());
            return response()->json([
                'info' => true,
                'msg' => 'Paramètre non valides',
                'errors' => $validator->errors()->toArray()
            ], 201);
        }

        try {

            $result = $this->publicationService->deleteImg(
                $validator->validated(),
                $uid,
            );

            if (!$result['success']) {
                return response()->json([
                    'info' => true,
                    'msg' => $result['msg']
                ], 202);
            }

            // 🧾 Historique (non bloquant)
            foreach ($request->ids as $key => $value) {
                
                $this->historiqueService->log(
                    'delete',
                    'publication_imgs',
                    $value,
                    'suppression d\'image'
                );
            }

            $data = $this->getPubImg($result['id']);
            
            return response()->json([
                'success' => true,
                'msg' => 'Opération éffectuée',
                'data' => $data
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'info' => true,
                'msg' => $e->getMessage(),
            ], 202);

        } catch (\Exception $e) {

            return response()->json([
                'error' => true,
                'msg' => 'Erreur serveur',
            ], 500);
        }
    }

    // Site Web ------------------------------------------------------

    public function getActivites(Request $request)
    {
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('perPage', 8);

        $query = DB::table('publications')
            ->select(
                'uid',
                'image',
                'titre',
                'date_debut',
                'date_fin',
                'gratuit'
            )
            ->where('type_id', 1)
            ->where('afficher_public', 1)
            ->orderByRaw('date_debut DESC, date_fin DESC');

        $total = $query->count();

        $items = $query
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get()
            ->map(function ($item) {
                return [
                    'uid' => $item->uid,
                    'image' => asset('storage/' . $item->image),
                    'titre' => $item->titre,
                    'date_debut' => $item->date_debut,
                    'date_fin' => $item->date_fin,
                    'gratuit' => $item->gratuit,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'data' => $items,
                'current_page' => $page,
                'last_page' => ceil($total / $perPage),
                'total' => $total,
            ]
        ]);
    }

    public function getConseils(Request $request)
    {
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('perPage', 8);

        $query = DB::table('publications')
            ->select('uid','image','titre','created_at')
            ->where('type_id', 2)
            ->where('afficher_public', 1)
            ->orderByRaw('created_at DESC');

        $total = $query->count();

        $items = $query
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get()
            ->map(function ($item) {
                return [
                    'uid' => $item->uid,
                    'image' => asset('storage/' . $item->image),
                    'titre' => $item->titre,
                    'created_at' => $item->created_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'data' => $items,
                'current_page' => $page,
                'last_page' => ceil($total / $perPage),
                'total' => $total,
            ]
        ]);
    }

    // Private ------------------------------------------------------

    private function getPubData($id)
    {
        $publication = DB::table('publications')
            ->join(
                'type_publications',
                'type_publications.id',
                '=',
                'publications.type_id'
            )
            ->select(
                'publications.*',
                'type_publications.libelle as type'
            )
            ->where('publications.id', $id)
            // ->where('publications.uid', $id)
            ->first();

        if (!$publication) {
            return null;
        }

        // ✅ Blocks
        $galleries = DB::table('publication_imgs')
                ->where('publication_id', $publication->id)
                ->select('id','image')
                ->get()
                ->map(function ($img) {
                    return [
                        'id' => $img->id,
                        'image' => asset('storage/' . $img->image),
                    ];
                });

        // ✅ Blocks
        $blocks = DB::table('publication_blocks')
            ->where('publication_id', $publication->id)
            ->orderBy('ordre', 'asc')
            ->get();

        foreach ($blocks as $block) {

            $block->items = [];

            if ($block->type === 'list') {

                $block->items = DB::table('publication_block_items')
                    ->where('block_id', $block->id)
                    ->orderBy('ordre', 'asc')
                    ->get();
            }
        }

        // ✅ Paiements
        $paiements = DB::table('publication_paiements')
            ->join(
                'mode_paiements',
                'publication_paiements.paiement_id',
                '=',
                'mode_paiements.id'
            )
            ->where(
                'publication_paiements.publication_id',
                $publication->id
            )
            ->select(
                'mode_paiements.id',
                'mode_paiements.libelle'
            )
            ->get();

        // ✅ Image
        $publication->imageLien = $publication->image
            ? asset('storage/' . $publication->image)
            : null;

        // ✅ Ajouts
        $publication->galleries = $galleries;
        $publication->blocks = $blocks;
        $publication->paiements = $paiements;

        return $publication;
    }

    private function getPubImg($id)
    {

        $galleries = DB::table('publication_imgs')
            ->where('publication_id', $id)
            ->select('id','image')
            ->get()
            ->map(function ($img) {
                return [
                    'id' => $img->id,
                    'image' => asset('storage/' . $img->image),
                ];
            });

        return $galleries;
    }

}
