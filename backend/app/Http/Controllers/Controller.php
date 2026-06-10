<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class Controller
{
    // ACCUEIL --------------------------------------------

    public function home()
    {
        return view('pages.home');
    }

    // DONS --------------------------------------------

    public function fairedons()
    {
        return view('pages.dons');
    }

    // PUBLICATION --------------------------------------------

    public function activites()
    {
        return view('pages.publication.activites');
    }

    public function noel_or()
    {
        return view('pages.activites.noel');
    }

    public function detailActivite($uid)
    {
        $data = $this->getPublicationDetail($uid, true);

        return view('pages.publication.detailActivite', $data);
    }

    public function viewdetail($uid)
    {
        $data = $this->getPublicationDetail($uid, false);

        $data['showHeader'] = false;
        $data['showFooter'] = false;
        $data['showShare']  = false;

        return view('pages.publication.viewDetail', $data);
    }

    public function conseils()
    {
        return view('pages.publication.conseils');
    }

    // AGENCE --------------------------------------------

    public function presentation()
    {
       return view('pages.presentation'); 
    }

    public function faq()
    {
        return view('pages.agence.faq');
    }

    // CONTACT --------------------------------------------

    public function contact()
    {
        return view('pages.contact');
    }

    // FORMULAIRE --------------------------------------------

    public function form_jsfa()
    {
        return view('pages.formulaire.jsfa');
    }



    // -----------------------------------------------------------------


    /*
    |--------------------------------------------------------------------------
    | Données publication
    |--------------------------------------------------------------------------
    */
    private function getPublicationDetail($uid, $viewMode = true)
    {
        /*
        |--------------------------------------------------------------------------
        | Publication principale
        |--------------------------------------------------------------------------
        */
        $query = DB::table('publications')
        ->where('uid', $uid);

        // ✅ Si affichage public requis
        if ($viewMode) {

            $query->where(
                'afficher_public',
                1
            );
        }

        $publication = $query->first();

        if (!$publication) {
            abort(404);
        }

        $blocks = DB::table('publication_blocks')
            ->where('publication_id', $publication->id)
            ->orderBy('ordre', 'asc')
            ->get();

        foreach ($blocks as $block) {

            $block->items = [];

            /*
            |--------------------------------------------------------------------------
            | Si block type = list
            |--------------------------------------------------------------------------
            */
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
            ->select('mode_paiements.libelle')
            ->get();

        $publication->image = asset('storage/' . $publication->image);

        $galleries = DB::table('publication_imgs')
            ->where('publication_id', $publication->id)
            ->select('image')
            ->get()
            ->map(function ($img) {
                return [
                    'image' => asset('storage/' . $img->image),
                ];
            });

        return [
            'publication' => $publication,
            'blocks' => $blocks,
            'paiements' => $paiements,
            'galleries' => $galleries,
        ];
    }
}
