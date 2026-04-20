<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SiteController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function servicos()
    {
        return view('servicos');
    }

    public function contato()
    {
        return view('contato');
    }

    public function enviarContato(Request $request)
    {
        // Honeypot: bots preenchem campos ocultos, humanos não
        if ($request->filled('website')) {
            return redirect()->route('contato')->with('sucesso', 'Mensagem enviada com sucesso!');
        }

        $request->validate([
            'nome'     => 'required|string|min:3|max:255',
            'email'    => 'required|email:rfc,dns|max:255',
            'telefone' => 'nullable|string|max:20|regex:/^[\d\s\(\)\-\+]+$/',
            'mensagem' => 'required|string|min:10|max:2000',
        ]);

        // TODO: configurar e enviar email via Mail::to(...)
        // Mail::to(config('mail.to.address'))->send(new ContatoMail($request->validated()));

        return redirect()->route('contato')->with('sucesso', 'Mensagem enviada com sucesso! Entraremos em contato em breve.');
    }

    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('home'),     'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('servicos'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('contato'),  'priority' => '0.7', 'changefreq' => 'yearly'],
        ];

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $content = "User-agent: *\n"
            . "Allow: /\n"
            . "Disallow: /storage/\n"
            . "Disallow: /vendor/\n"
            . "\n"
            . "Sitemap: " . route('sitemap') . "\n";

        return response($content)->header('Content-Type', 'text/plain');
    }
}
