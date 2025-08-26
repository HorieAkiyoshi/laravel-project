<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Rede;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RedeSocialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //$redes = Rede::all();
        $hoje = Carbon::now()->addYear()->format('d/m/Y H:i:s');
        //$ontem = Carbon::now()->subDay()->format('d/m/Y H:i:s');
        //$hoje = date('Y/m/d H:i:s');
        $busca = $request->input('busca');
        $redes = Rede::when($busca, function($query, $busca){
            return $query->where('nome','like','%'.$busca.'%');
        })
        ->orderBy('created_at','desc')
        ->paginate(5);
        return view('rede-social/index', compact(
            'redes',
            'busca',
            'hoje'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rede-social.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome'=>['required', 'max:100'],
            'link'=>['required', 'max:255'],
            'capa'=>['required', 'image','max:3000'],
        ]);

        $rede = new Rede();

        if($request->hasFile('capa')){
            $arquivo = $request->file('capa');
            $nomeArquivo = uniqid().'-msflix-.'.$arquivo->getClientOriginalExtension();
            $arquivo->move(public_path('uploads'),$nomeArquivo);

            $rede->capa = 'uploads/'.$nomeArquivo;
        }

        $rede->nome = $request->nome;
        $rede->link = $request->link;
        $rede->video = $request->video;

        $rede->save();

        return redirect()->route('redes-sociais.index')->with('success','Cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $rede = Rede::find($id);
        return view('rede-social.edit', compact('rede'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nome'=>['required','max:100'],
            'link'=>['required','max:255'],
        ]);

        $rede = Rede::find($id);

        if($request->hasFile('capa')){

            if($rede->capa && file_exists(public_path($rede->capa))){
                unlink(public_path($rede->capa));
            }

            $arquivo = $request->file('capa');
            $nomeArquivo = uniqid().'-msflix-.'.$arquivo->getClientOriginalExtension();
            $arquivo->move(public_path('uploads'),$nomeArquivo);

            $rede->capa = 'uploads/'.$nomeArquivo;
        }

        $rede->nome = $request->nome;
        $rede->link = $request->link;
        $rede->video = $request->video;
        $rede->save();

        return redirect()->route('redes-sociais.index')->with('success','Atualizado com sucesso"');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $rede = Rede::findOrFail($id);
        if($rede->capa && file_exists(public_path($rede->capa))){
            unlink(public_path($rede->capa));
        }
        $rede->delete();

        return redirect()->route('redes-sociais.index')->with('success','Excluido com sucesso!');
    }
}
